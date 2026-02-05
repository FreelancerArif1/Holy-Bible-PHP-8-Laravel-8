<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Session;
use Auth;
use Helper;
use App\Models\BookMark;
use App\Models\Verses;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;

use Illuminate\Support\Str;

use Illuminate\Support\Carbon;

class BookMarkController extends Controller
{

public function __construct()
    {
        $this->middleware(function ($request, $next) {

            $this->user = Auth::user();

            if (!$this->user || Helper::hasRight('bookmark.view') == false) {
                session()->flash('error', 'You can not access! Login first.');
                return redirect()->route('admin');
            }
            return $next($request);
        });
    }
    public function index(){
        $books = Verses::select('book')->distinct('book')->orderBy('id', 'asc')->get();
        $languages = Verses::select('lang')->distinct('lang')->get();
        return view('backend.pages.bookmark.index', compact('books', 'languages'));
    }

    public function getList(Request $request){
        $data = BookMark::query();
        return Datatables::of($data)
        ->editColumn('title', function ($row) {
            return $row->title;
        })
        ->editColumn('status', function ($row) {
            if ($row->status == 1) {
                return '<span class="badge bg-primary">Active</span>';
            }else{
                return '<span class="badge bg-danger">Inactive</span>';
            }
        })
        ->editColumn('verse', function ($row) {
            return '<b>'.$row->verse."</b><br>".strip_tags($row->text);
        })
        ->addColumn('action', function ($row) {
            $btn = '';
            // if (Helper::hasRight('bookmark.edit')) {
            //     $btn = $btn . '<a href="" data-id="'.$row->id.'" class="edit_btn btn btn-sm btn-primary "><i class="fa-solid fa-pencil"></i></a>';
            // }
            if (Helper::hasRight('bookmark.delete')) {
                $btn = $btn . '<a class="delete_btn btn btn-sm btn-danger mx-1" data-id="'.$row->id.'" href=""><i class="fa fa-trash" aria-hidden="true"></i></a>';
            }
            return $btn;
        })
        ->rawColumns(['verse', 'status','action'])->make(true);
    }


    public function store(Request $request){
        $validator = $request->validate([
			// 'title' => 'required',
			'book' => 'required',
			'chapter' => 'required',
			'verse' => 'required',
			'lang' => 'required',
            'update_date' => 'required',
		]);
        $verse = Verses::where('lang', $request->lang)
        ->where('book', 'like', "%{$request->book}%")
        ->where('chapter', $request->chapter)
        ->where('verse', $request->verse)->first();

        if($verse){
                $already = BookMark::where('lang', $request->lang)
                    ->where('book', 'like', "%{$request->book}%")
                    ->where('chapter', $request->chapter)
                    ->where('verse', $request->verse)->first();
                if($already){
                    return response()->json([
                        'type' => 'error',
                        'message' => 'Already listed this verse.',
                    ], 404);
                }else{
                $bookmark = new BookMark();
                $bookmark->update_date = $request->update_date;
                $bookmark->title = $request->title;
                $bookmark->book = $request->book;
                $bookmark->chapter = $request->chapter;
                $bookmark->verse_id = $verse->verse_id;
                $bookmark->text = $verse->text;
                $bookmark->verse = $request->verse;
                $bookmark->lang = $request->lang;
                $bookmark->user_id = Auth::user()->id;
                // $bookmark->status = $request->status;
                if ($bookmark->save()) {
                    return response()->json([
                        'type' => 'success',
                        'message' => 'Book mark listed successfully.',
                    ], 200);
                }
            }
        }else{
            return response()->json([
                'type' => 'error',
                'message' => 'Verse not found.',
            ], 404);
        }



        
    }

    // public function edit($id){
    //     $bookmark = BookMark::find($id);
    //     return view('backend.pages.buttontheme.edit', compact('buttontheme'));
    // }

    public function update(Request $request, $id){
        $validator = $request->validate([
			'title' => 'required',
			// 'description' => 'required',
			'background' => 'required',
			// 'button_background' => 'required',
			// 'button_text' => 'required',
			// 'button_text_color' => 'required',
			'border_color' => 'required',
			'font_family' => 'required',
			'status' => 'required',
            'font_size' => 'required'
		]);
        $bookmark =  BookMark::find($id);
        if(!$bookmark){
            return response()->json([
                'type' => 'error',
                'message' => 'Theme not found !',
            ], 404);
        }
        $bookmark->title = $request->title;
        // $bookmark->description = $request->description;
        $bookmark->background = $request->background;
        $bookmark->button_background = $request->button_background;
        $bookmark->button_text = $request->button_text;
        $bookmark->button_text_color = $request->button_text_color;
        $bookmark->border_color = $request->border_color;
        $bookmark->font_family = $request->font_family;
        $bookmark->font_size = $request->font_size;
        $bookmark->status = $request->status;
        if ($bookmark->save()) {
            return response()->json([
                'type' => 'success',
                'message' => 'Verse updated successfully.',
            ], 200);
        }
    }

    public function delete($id){
        $bookmark = BookMark::find($id);
        if($bookmark){
            $bookmark->delete();
            return json_encode(['success' => 'Book mark deleted successfully.']);
        }else{
            return json_encode(['error' => 'Book mark not found.']);
        }
    }

    public function getVerseForList(Request $request){
        $verses = Verses::where('lang', $request->language)->where('book', $request->book)->where('chapter', $request->chapter)->get();
        $html = '';
        foreach ($verses as $verse) {
            //$type = $verse->book_type == 'Old' ? 'Old':'New';

            $html .= '<option value="'.$verse->verse.'">'.$verse->text.'</option>';
        }
        return response()->json(['html' => $html], 200);
    }
    
}
