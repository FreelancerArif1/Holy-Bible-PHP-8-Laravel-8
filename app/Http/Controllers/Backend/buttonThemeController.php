<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Auth;
use Helper;
use App\Models\buttonTheme;
use App\Models\ClassList;
use App\Models\Tags;
use Illuminate\Support\Str;
use Session;
use Illuminate\Support\Facades\File;

class buttonThemeController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {

            $this->user = Auth::user();

            if (!$this->user || Helper::hasRight('theme.view') == false) {
                session()->flash('error', 'You can not access! Login first.');
                return redirect()->route('admin');
            }
            return $next($request);
        });
    }



    public function index()
    {
        $buttontheme = buttonTheme::all();
        return view('backend.pages.buttontheme.index', compact('buttontheme'));
    }

    public function getList(Request $request)
    {
        $data = buttonTheme::query();
        return Datatables::of($data)

            ->editColumn('primary_color', function ($row) {
                if ($row->primary_color) {
                    return '<input  disabled type="color" value="' . $row->primary_color . '"/> <br>' . $row->primary_color;
                } else {
                    return Null;
                }
            })
            ->editColumn('box_background_color', function ($row) {
                if ($row->box_background_color) {
                    return '<input  disabled type="color" value="' . $row->box_background_color . '"/> <br>' . $row->box_background_color;
                } else {
                    return Null;
                }
            })

            ->editColumn('box_text_color', function ($row) {
                if ($row->box_text_color) {
                    return '<input  disabled type="color" value="' . $row->box_text_color . '"/> <br>' . $row->box_text_color;
                } else {
                    return Null;
                }
            })
            ->editColumn('button_text_color', function ($row) {
                if ($row->button_text_color) {
                    return '<input  disabled type="color" value="' . $row->button_text_color . '"/> <br>' . $row->button_text_color;
                } else {
                    return Null;
                }
            })

            ->addColumn('default', function ($row) {
                if ($row->description == 1) {
                    return '<input type="checkbox" checked class="make_default" value="' . $row->id . '"/>';
                } else {
                    return '<input type="checkbox" class="make_default" value="' . $row->id . '"/>';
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
                if (Helper::hasRight('theme.edit')) {
                    $btn = $btn . '<a href="" data-id="' . $row->id . '" class="edit_btn btn btn-sm btn-primary "><i class="fa-solid fa-pencil"></i></a>';
                }
                if (Helper::hasRight('theme.delete')) {
                    $btn = $btn . '<a class="delete_btn btn btn-sm btn-danger mx-1" data-id="' . $row->id . '" href=""><i class="fa fa-trash" aria-hidden="true"></i></a>';
                }
                return $btn;
            })
            ->rawColumns(['primary_color', 'default', 'box_background_color', 'box_text_color', 'button_text_color',  'status', 'action'])->make(true);
    }

    public function store(Request $request)
    {
        $rules = [
            'title' => 'required',
            'bible_background_color' => 'required',
            'bible_text_color' => 'required',
            'box_background_color' => 'required',
            'primary_color' => 'required',
            'box_text_color' => 'required',
            'button_text_color' => 'required',
            'font_family' => 'required',
            'status' => 'required',
        ];
        if ($request->is_dark && $request->is_dark == 'on') {
            $rules['book_background_color'] = 'required';
            $rules['book_text_color'] = 'required';
        }

        // Create a validator instance
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }



        $buttontheme = new buttonTheme();
        $buttontheme->title = $request->title;
        $buttontheme->is_dark = $request->is_dark ? true : false;
        $buttontheme->book_background_color = $request->book_background_color ?? null;
        $buttontheme->book_text_color = $request->book_text_color ?? null;
        $buttontheme->background = $request->bible_background_color;
        $buttontheme->button_background = $request->bible_text_color;

        $buttontheme->box_background_color = $request->box_background_color;
        // $buttontheme->background = $request->background;
        $buttontheme->primary_color = $request->primary_color;
        $buttontheme->box_text_color = $request->box_text_color;
        $buttontheme->button_text_color = $request->button_text_color;
        $buttontheme->border_color = $request->border_color;
        $buttontheme->font_family = $request->font_family;
        // $buttontheme->font_size = $request->font_size;

        $buttontheme->book_colors = serialize($request->book_colors);
        $buttontheme->status = $request->status;

        if ($buttontheme->save()) {
            return response()->json([
                'type' => 'success',
                'message' => 'Theme created successfully.',
            ], 200);
        }
    }

    public function edit($id)
    {
        $buttontheme = buttonTheme::find($id);
        return view('backend.pages.buttontheme.edit', compact('buttontheme'));
    }
    public function changeDefault($id)
    {
        buttonTheme::query()->update([
            'description' => 0,
        ]);

        $buttontheme = buttonTheme::find($id);
        if ($buttontheme) {
            $buttontheme->description = 1;
            $buttontheme->save();
            //Upate css file Start
            $path = public_path('assets/css/backend/custom.css');
            $css = '';
            $tags = Tags::all();
            $theme = buttonTheme::where('description', 1)->first();
            foreach ($tags as $tag) {
                if ($theme->id == $tag->theme_id) {
                    $selector = trim($tag->tag);
                    $fontFamily = $tag->font_family
                        ? (preg_match('/\s/', $tag->font_family) ? '"' . trim($tag->font_family) . '"' : trim($tag->font_family))
                        : 'inherit';
                    $mainStyle = $selector . ' { ' .
                        'color: ' . ($tag->font_color ?? '#000') . ' !important; ' .
                        'text-decoration: ' . ($tag->font_style ?? 'none') . ' !important; ' .
                        'font-style: ' . ($tag->font_style ?? 'normal') . ' !important; ' .
                        'font-family: ' . $fontFamily . ' !important; ' .
                        '}';
                    $beforeStyle = !empty($tag->before_bracket)
                        ? $selector . '::before { content: "' . addslashes($tag->before_bracket) . '"; }'
                        : '';

                    $afterStyle = !empty($tag->after_bracket)
                        ? $selector . '::after { content: "' . addslashes($tag->after_bracket) . '"; }'
                        : '';
                    $css .= $mainStyle . "\n";
                    if ($beforeStyle) $css .= $beforeStyle . "\n";
                    if ($afterStyle) $css .= $afterStyle . "\n";
                    $css .= "\n";
                } else {
                    $selector = trim($tag->tag);
                    $fontFamily = $tag->font_family
                        ? (preg_match('/\s/', $tag->font_family) ? '"' . trim($tag->font_family) . '"' : trim($tag->font_family))
                        : 'inherit';
                    $mainStyle = $selector . ' { ' .
                        'color: ' . ($tag->font_color ?? '#000') . '; ' .
                        'text-decoration: ' . ($tag->font_style ?? 'none') . '; ' .
                        'font-style: ' . ($tag->font_style ?? 'normal') . '; ' .
                        'font-family: ' . $fontFamily . '; ' .
                        '}';
                    $beforeStyle = !empty($tag->before_bracket)
                        ? $selector . '::before { content: "' . addslashes($tag->before_bracket) . '"; }'
                        : '';

                    $afterStyle = !empty($tag->after_bracket)
                        ? $selector . '::after { content: "' . addslashes($tag->after_bracket) . '"; }'
                        : '';
                    $css .= $mainStyle . "\n";
                    if ($beforeStyle) $css .= $beforeStyle . "\n";
                    if ($afterStyle) $css .= $afterStyle . "\n";
                    $css .= "\n";
                }
            }
            File::put($path, $css);
            //Upate css file End
















            $path2 = public_path('assets/css/backend/class.css');
            $css2 = '';

            // Get all class entries
            $classes = ClassList::get();
            foreach ($classes as $class) {
                $selector = '.' . trim($class->class_name);

                // Handle font-family with spaces
                $fontFamily = $class->font_family
                    ? (preg_match('/\s/', $class->font_family) ? '"' . trim($class->font_family) . '"' : trim($class->font_family))
                    : 'inherit';

                // Check if theme matches
                $isImportant = ($theme && $theme->id == $class->theme_id);
                $imp = $isImportant ? ' !important' : '';

                // Build main CSS block
                $mainStyle = "{$selector} { "
                    . "color: " . ($class->font_color ?? '#000000') . "{$imp}; "
                    . "text-decoration: " . ($class->font_style ?? 'none') . "{$imp}; "
                    . "font-style: " . ($class->font_style ?? 'normal') . "{$imp}; "
                    . "font-weight: " . ($class->font_weight ?? '400') . "{$imp}; "
                    . "font-family: {$fontFamily}{$imp}; "
                    . "}";

                // Build ::before and ::after pseudo-elements
                $beforeStyle = "{$selector}::before { content: \"" . addslashes($class->before_bracket ?? '') . "\"; }";
                $afterStyle  = "{$selector}::after { content: \"" . addslashes($class->after_bracket ?? '') . "\"; }";

                // Combine styles
                $css2 .= $mainStyle . "\n" . $beforeStyle . "\n" . $afterStyle . "\n\n";
            }

            // Write CSS to class.css file
            File::put($path2, $css2);

















            return 1;
        } else {
            return 0;
        }
    }



    public function update(Request $request, $id)
    {
        $rules = [
            'title' => 'required',
            'bible_background_color' => 'required',
            'bible_text_color' => 'required',
            'box_background_color' => 'required',
            'primary_color' => 'required',
            'box_text_color' => 'required',
            'button_text_color' => 'required',
            'font_family' => 'required',
            'status' => 'required',
        ];
        if ($request->is_dark && $request->is_dark == 'on') {
            $rules['book_background_color'] = 'required';
            $rules['book_text_color'] = 'required';
        }

        // Create a validator instance
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }


        $buttontheme =  buttonTheme::find($id);
        if (!$buttontheme) {
            return response()->json([
                'type' => 'error',
                'message' => 'Theme not found !',
            ], 404);
        }
        $buttontheme->title = $request->title;
        $buttontheme->is_dark = $request->is_dark ? true : false;
        $buttontheme->book_background_color = $request->book_background_color ?? null;
        $buttontheme->book_text_color = $request->book_text_color ?? null;
        $buttontheme->background = $request->bible_background_color;
        $buttontheme->button_background = $request->bible_text_color;
        $buttontheme->box_background_color = $request->box_background_color;
        // $buttontheme->background = $request->background;
        $buttontheme->primary_color = $request->primary_color;
        $buttontheme->box_text_color = $request->box_text_color;
        $buttontheme->button_text_color = $request->button_text_color;
        $buttontheme->border_color = $request->border_color;
        $buttontheme->font_family = $request->font_family;
        // $buttontheme->font_size = $request->font_size;
        $buttontheme->book_colors = serialize($request->book_colors);
        $buttontheme->status = $request->status;

        if ($buttontheme->save()) {
            return response()->json([
                'type' => 'success',
                'message' => 'Theme updated successfully.',
            ], 200);
        }
    }

    public function delete($id)
    {
        $buttontheme = buttonTheme::find($id);
        if ($buttontheme) {
            $buttontheme->delete();
            return json_encode(['success' => 'Theme deleted successfully.']);
        } else {
            return json_encode(['error' => 'Theme not found.']);
        }
    }
}
