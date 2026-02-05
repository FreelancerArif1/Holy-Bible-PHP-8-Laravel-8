<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Auth;
use Helper;
use App\Models\ClassList;
use App\Models\buttonTheme;
use App\Models\Tags;
use Illuminate\Support\Str;
use Session;
use DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;

class ClassListController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {

            $this->user = Auth::user();

            if (!$this->user || Helper::hasRight('class.view') == false) {
                session()->flash('error', 'You can not access! Login first.');
                return redirect()->route('admin');
            }
            return $next($request);
        });
    }
    public function index()
    {
        $classlist = ClassList::all();
        $themse = buttonTheme::all();
        return view('backend.pages.class.index', compact('classlist', 'themse'));
    }

    public function getList(Request $request)
    {
        $data = ClassList::query();
        return Datatables::of($data)

            ->editColumn('font_color', function ($row) {
                return '<input disabled type="color" value="' . $row->font_color . '" />';
            })

            ->editColumn('theme', function ($row) {
                $theme = buttonTheme::where('id', $row->theme_id)->select('title')->first();
                if ($theme) {
                    return $theme->title;
                } else {
                    return null;
                }
            })
            ->editColumn('status', function ($row) {
                if ($row->status == 1) {
                    return '<span class="badge bg-primary">Active</span>';
                } else {
                    return '<span class="badge bg-danger">Inactive</span>';
                }
            })

            ->addColumn('action', function ($row) {
                $btn = '';
                if (Helper::hasRight('class.edit')) {
                    $btn = $btn . '<a href="" data-id="' . $row->id . '" class="edit_btn btn btn-sm btn-primary "><i class="fa-solid fa-pencil"></i></a>';
                }
                if (Helper::hasRight('class.delete')) {
                    $btn = $btn . '<a class="delete_btn btn btn-sm btn-danger mx-1" data-id="' . $row->id . '" href=""><i class="fa fa-trash" aria-hidden="true"></i></a>';
                }
                return $btn;
            })
            ->rawColumns(['font_color', 'theme', 'status', 'action'])->make(true);
    }

    public function store(Request $request)
    {
        $validator = $request->validate([
            // 'class_name' => 'required',
            'class_name' => ['required', 'regex:/^\S*$/'],

            'theme_id' => 'required',
        ], [
            'theme_id.required' => 'Theme is required.',
            'class_name.regex' => 'Remove space from class name. It will be single word.',

        ]);
        $already = ClassList::where('class_name', $request->class_name)->where('theme_id', $request->theme_id)->first();
        if ($already) {
            return response()->json([
                'type' => 'error',
                'message' => 'This class already used for this theme.',
            ], 409);
        }
        $classlist = new ClassList();
        $classlist->class_name = $request->class_name;
        $classlist->theme_id = $request->theme_id;
        $classlist->font_family = $request->font_family;
        $classlist->font_color = $request->font_color;
        $classlist->font_style = $request->font_style;
        $classlist->font_weight = $request->font_weight;
        $classlist->before_bracket = $request->before_bracket;
        $classlist->after_bracket = $request->after_bracket;
        $classlist->status = $request->status ?? 1;
        $data = [
            'font_family'     => $request->font_family,
            'font_color'      => $request->font_color,
            'font_style'      => $request->font_style,
            'font_weight'      => $request->font_weight,
            'before_bracket'  => $request->before_bracket,
            'after_bracket'   => $request->after_bracket,
        ];
        $path = public_path('assets/css/backend/class.css');
        $className = '.' . $request->class_name;
        if (File::exists($path)) {
            $css = File::get($path);
            $css = preg_replace("/" . preg_quote($className, '/') . "\s*{[^}]*}/", "", $css);
            $css = preg_replace("/" . preg_quote($className . '::before', '/') . "\s*{[^}]*}/", "", $css);
            $css = preg_replace("/" . preg_quote($className . '::after', '/') . "\s*{[^}]*}/", "", $css);
            $css = trim(preg_replace('/[\r\n]{2,}/', "\n", $css));
            $mainStyle = $className . ' { ' .
                'color: ' . $request->font_color . '; ' .
                'text-decoration: ' . $request->font_style . '; ' .
                'font-style: ' . $request->font_style . '; ' .
                'font-weight: ' . $request->font_weight . '; ' .
                'font-family: ' . $request->font_family . '; ' .
                '}';
            $beforeText = addslashes($request->before_bracket ?? '');
            $afterText = addslashes($request->after_bracket ?? '');
            $beforeStyle = $className . '::before { content: "' . $beforeText . '"; }';
            $afterStyle = $className . '::after { content: "' . $afterText . '"; }';
            $css .= "\n\n$mainStyle\n$beforeStyle\n$afterStyle\n";
            $css = preg_replace('/^\s*["\']?\s*;\s*}\s*$/m', '', $css);
            $css = preg_replace('/\)\s*";\s*}\s*";\s*}/', ')"; }', $css);
            File::put($path, $css);
        }
        if ($classlist->save()) {
            Artisan::call('optimize:clear');
            return response()->json([
                'type' => 'success',
                'message' => 'Class created successfully.',
            ], 200);
        }
    }
    public function edit($id)
    {
        $classlist = ClassList::find($id);
        $themse = buttonTheme::all();
        return view('backend.pages.class.edit', compact('classlist', 'themse'));
    }

    public function update(Request $request, $id)
    {
        $classlist = ClassList::find($id);
        if (!$classlist) {
            return response()->json([
                'type' => 'error',
                'message' => 'Class not found!',
            ], 404);
        }

        // Update DB values
        $classlist->class_name = $request->class_name;
        $classlist->font_family = $request->font_family;
        $classlist->font_color = $request->font_color;
        $classlist->font_style = $request->font_style;
        $classlist->font_weight = $request->font_weight;
        $classlist->before_bracket = $request->before_bracket;
        $classlist->after_bracket = $request->after_bracket;
        $classlist->status = $request->status ?? 1;
        $path = public_path('assets/css/backend/class.css');
        $className = '.' . $request->class_name;
        if (File::exists($path)) {
            $css = File::get($path);
            // Remove old definitions (class, ::before, ::after)
            $css = preg_replace("/" . preg_quote($className, '/') . "\s*{[^}]*}/", "", $css);
            $css = preg_replace("/" . preg_quote($className . '::before', '/') . "\s*{[^}]*}/", "", $css);
            $css = preg_replace("/" . preg_quote($className . '::after', '/') . "\s*{[^}]*}/", "", $css);
            // Clean up extra newlines/extra chars
            $css = trim(preg_replace('/[\r\n]{2,}/', "\n", $css));
            // Now re-append the correct styles
            $mainStyle = $className . ' { ' .
                'color: ' . $request->font_color . ' !important; ' .
                'text-decoration: ' . $request->font_style . ' !important; ' .
                'font-style: ' . $request->font_style . ' !important; ' .
                'font-weight: ' . $request->font_weight . ' !important;' .
                'font-family: ' . $request->font_family . ' !important; ' .
                '}';
            $beforeText = addslashes($request->before_bracket ?? '');
            $afterText = addslashes($request->after_bracket ?? '');
            $beforeStyle = $className . '::before { content: "' . $beforeText . '"; }';
            $afterStyle = $className . '::after { content: "' . $afterText . '"; }';
            // Final clean CSS append
            $css .= "\n\n$mainStyle\n$beforeStyle\n$afterStyle\n";
            $css = preg_replace('/^\s*["\']?\s*;\s*}\s*$/m', '', $css);
            $css = preg_replace('/\)\s*";\s*}\s*";\s*}/', ')"; }', $css);
            File::put($path, $css);
        }

        if ($classlist->save()) {
            Artisan::call('optimize:clear');
            return response()->json([
                'type' => 'success',
                'message' => 'Class updated successfully.',
            ], 200);
        }
    }
    public function delete($id)
    {
        $classlist = ClassList::find($id);
        $path = public_path('assets/css/backend/class.css');
        if (File::exists($path)) {
            File::put($path, '');
        }
        if ($classlist) {
            if ($classlist->delete()) {
                Artisan::call('optimize:clear');
                $classes = ClassList::all();
                foreach ($classes as $class) {
                    $className = '.' . $class->class_name;
                    if (File::exists($path)) {
                        $css = File::get($path);
                        // Remove old definitions (class, ::before, ::after)
                        $css = preg_replace("/" . preg_quote($className, '/') . "\s*{[^}]*}/", "", $css);
                        $css = preg_replace("/" . preg_quote($className . '::before', '/') . "\s*{[^}]*}/", "", $css);
                        $css = preg_replace("/" . preg_quote($className . '::after', '/') . "\s*{[^}]*}/", "", $css);
                        // Clean up extra newlines/extra chars
                        $css = trim(preg_replace('/[\r\n]{2,}/', "\n", $css));
                        // Now re-append the correct styles
                        $mainStyle = $className . ' { ' .
                            'color: ' . $class->font_color . ' !important; ' .
                            'text-decoration: ' . $class->font_style . ' !important; ' .
                            'font-style: ' . $class->font_style . ' !important; ' .
                            'font-family: ' . $class->font_family . ' !important; ' .
                            '}';
                        $beforeText = addslashes($class->before_bracket ?? '');
                        $afterText = addslashes($class->after_bracket ?? '');
                        $beforeStyle = $className . '::before { content: "' . $beforeText . '"; }';
                        $afterStyle = $className . '::after { content: "' . $afterText . '"; }';
                        // Final clean CSS append
                        $css .= "\n\n$mainStyle\n$beforeStyle\n$afterStyle\n";
                        $css = preg_replace('/^\s*["\']?\s*;\s*}\s*$/m', '', $css);
                        $css = preg_replace('/\)\s*";\s*}\s*";\s*}/', ')"; }', $css);
                        File::put($path, $css);
                    }
                }
            }

            return json_encode(['success' => 'Class deleted successfully.']);
        } else {
            return json_encode(['error' => 'Class not found.']);
        }
    }
}
