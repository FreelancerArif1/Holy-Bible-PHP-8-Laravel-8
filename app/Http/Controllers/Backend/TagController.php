<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessUpdate;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Auth;
use Helper;
use App\Models\Tags;
use App\Models\buttonTheme;
use App\Models\Verses;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Session;
use DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;

class TagController extends Controller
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
        $tag = Tags::where('status', 1)->get();
        $themse = buttonTheme::all();
        return view('backend.pages.tag.index', compact('tag', 'themse'));
    }


    public function getList(Request $request)
    {
        $data = Tags::where('status', 1)->get();
        return Datatables::of($data)

            ->editColumn('font_color', function ($row) {
                return '<input  disabled type="color" value="' . $row->font_color . '"/> <br>' . $row->font_color;
            })
            ->editColumn('tag', function ($row) {
                return '<' . $row->tag . '>';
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
                if (Helper::hasRight('tag.edit')) {
                    $btn = $btn . '<a href="" data-id="' . $row->id . '" class="edit_btn btn btn-sm btn-primary "><i class="fa-solid fa-pencil"></i></a>';
                }
                if (Helper::hasRight('tag.delete')) {
                    $btn = $btn . '<a class="delete_btn btn btn-sm btn-danger mx-1" data-id="' . $row->id . '" href=""><i class="fa fa-trash" aria-hidden="true"></i></a>';
                }
                return $btn;
            })
            ->rawColumns(['font_color', 'status', 'action'])->make(true);
    }

    public function edit($id)
    {

        //ALSO NEED=verses TABLE
        $verses = Verses::where(function ($q) {
            $q->where('text', 'like', '%<n>%')
                ->orWhere('text', 'like', '%<i>%');
        })
            ->select('id', 'text')
            ->get();

        foreach ($verses as $verse) {
            $updatedText = preg_replace_callback(
                '/<n[^>]*>(.*?)<(\/?n|n)>/si',
                function ($matches) {
                    $inner = trim($matches[1]);

                    if ($inner === '') {
                        return ''; // remove empty tags
                    }

                    if (preg_match('/[()]/', $inner)) {
                        $cleanInner = preg_replace('/[()]/', '', $inner);
                        $cleanInner = str_replace(['(', ')'], '', $cleanInner);
                        if (preg_match('/\d/', $inner)) {
                            return '<p class="Referinta">' . $cleanInner . '</p>';
                        } else {
                            return '<p class="Sinonim">' . $cleanInner . '</p>';
                        }
                    } else {
                        return '<p class="Cuvant_adaugat">' . $inner . '</p>';
                    }
                },
                $verse->text
            );

            $updatedText = preg_replace('/<n[^>]*>(.*?)<\/n>/si', '$1', $updatedText);
            $updatedText = preg_replace('/<i[^>]*>(.*?)<\/i>/si', '$1', $updatedText);
            $updatedText = preg_replace('/<n[^>]*>/i', '', $updatedText);
            $updatedText = preg_replace('/<n[^>]*>(.*?)<\/>/si', '$1', $updatedText);
            $updatedText = str_replace('<n></>', '', $updatedText);
            $updatedText = str_replace('<n></n>', '', $updatedText);
            if ($updatedText !== $verse->text) {
                Verses::where('id', $verse->id)->update(['text' => $updatedText]);
            }
        }

        $tag = Tags::find($id);
        $themse = buttonTheme::all();
        return view('backend.pages.tag.edit', compact('tag', 'themse'));
    }
    public function store(Request $request)
    {
        $validator = $request->validate([
            'tag' => 'required',
            'theme_id' => 'required',
        ]);
        $already_has =  Tags::where('tag',  $request->tag)->where('theme_id', $request->theme_id)->first();
        if ($already_has) {
            return response()->json([
                'type' => 'error',
                'message' => 'This theme already used for this tag.',
            ], 409);
        }
        $object = new Tags();
        $object->tag = $request->tag;
        $object->theme_id = $request->theme_id;
        $object->font_family = $request->font_family;
        $object->font_color = $request->font_color;
        $object->font_style = $request->font_style;
        $object->before_bracket = $request->before_bracket;
        $object->after_bracket = $request->after_bracket;
        $object->status = $request->status ?? 1;
        $object->save();
        if ($object->save()) {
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

            Artisan::call('optimize:clear');
            return response()->json([
                'type' => 'success',
                'message' => 'Tag added successfully.',
            ], 200);
        }
    }
    public function update(Request $request, $id)
    {
        $validator = $request->validate([
            'tag' => 'required',
            'theme_id' => 'required',
        ]);
        $single = Tags::find($id);
        if (!$single) {
            return response()->json([
                'type' => 'error',
                'message' => 'Tag not found!',
            ], 404);
        }
        $single->font_family = $request->font_family;
        $single->font_color = $request->font_color;
        $single->font_style = $request->font_style;
        $single->before_bracket = $request->before_bracket;
        $single->after_bracket = $request->after_bracket;
        $single->status = $request->status ?? 1;
        $single->save();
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
        Artisan::call('optimize:clear');
        return response()->json([
            'type' => 'success',
            'message' => 'Tag updated successfully.',
        ], 200);
    }


    public function delete($id)
    {
        $myt = Tags::find($id);
        $path = public_path('assets/css/backend/custom.css');
        if ($myt) {
            $myt->delete();

            //Update css file after delete one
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
            Artisan::call('optimize:clear');




            return json_encode(['success' => 'Class deleted successfully.']);
        } else {
            return json_encode(['error' => 'Class not found.']);
        }
    }
}
