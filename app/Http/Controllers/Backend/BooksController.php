<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Verses;
use App\Models\verseUpdate;
use App\Models\ClassList;
use App\Models\verseAudio;
use App\Models\Tags;
use Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use Helper;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Validator;

class BooksController extends Controller
{
    public function index()
    {
        $books = Verses::select('book', 'id')->distinct('book')->orderBy('id', 'asc')->get();
        $languages = Verses::select('lang')->distinct('lang')->get();


        //Class
        $classlist = ClassList::select('class_name')->groupBy('class_name')->get();
        $list = ClassList::get();


        $classarray = [];
        foreach ($classlist as $class) {
            $classarray[] = $class->class_name;
        }
        $classarray = json_encode($classarray);



        //Tags
        $taglist = Tags::select('tag')->where('status', 1)->get();
        $tags = Tags::where('status', 1)->get();
        $tagarray = [];
        foreach ($taglist as $tag) {
            $tagarray[] = $tag->tag;
        }
        //$tagarray = json_encode($tagarray);

        $dropdownItems = array_map(fn($tag) => "&lt;{$tag}&gt;", $tagarray);
        $dropdownItems = json_encode($dropdownItems);

        return view('backend.pages.books.index', compact('books', 'languages', 'classarray', 'list', 'tagarray', 'tags', 'dropdownItems'));
    }

    public function getChaptersByBook(Request $request)
    {
        $books = Verses::where('book', $request->book)->select('chapter')->distinct('chapter')->get();
        $html = '<option disabled selected class="hidden_for_verse">Select Chapter *</option>';
        $html .= '<option class="singleChapterGet"></option>';
        foreach ($books as $book) {
            $html .= '<option class="singleChapterGet" data-chapter="' . $book->chapter . '">' . $book->chapter . '</option>';
        }
        return response()->json(['html' => $html], 200);
    }
    public function getVerseByChapter(Request $request)
    {
        $books = Verses::where('lang', $request->lang)
            ->where('book', 'like', '%' . $request->book . '%')
            ->where('chapter', $request->chapter)
            ->get();

        $html = '<option disabled selected class="hidden_for_verse">Select Verse</option>';
        $html .= '<option class="singleVerseGet"></option>';
        foreach ($books as $book) {
            $html .= '<option class="singleVerseGet" data-verse="' . $book->verse . '">' . $book->verse . '</option>';
        }
        return response()->json(['html' => $html], 200);
    }


    public function getBookBylanguage(Request $request)
    {
        $books = Verses::select('book', 'id', 'lang')->where('lang', $request->language)->groupBy('book')->orderBy('id', 'asc')->get();
        // $books = DB::table('verse as v')
        //         ->join(DB::raw('
        //             (SELECT MIN(id) as min_id FROM verse WHERE lang = "ro" GROUP BY book) as sub
        //         '), 'v.id', '=', 'sub.min_id')
        //         ->select('v.book', 'v.id', 'v.lang')
        //         ->orderBy('v.id', 'asc')
        //         ->get();


        $html = '<option value="0" disabled selected>Select Book</option>';
        foreach ($books as $book) {
            $html .= '<option value="' . $book->book . '">' . $book->book . '</option>';
        }
        return response()->json([
            'html' => $html,
            // 'books' => $books,
            // 'Total' => count($books),
        ], 200);
    }

    public function getTestamentBylanguage(Request $request)
    {
        // $books = Verses::select('book', 'id', 'lang')->where('lang', $request->language)->groupBy('book')->orderBy('id', 'asc')->get();
        // $html = '<option value="0" disabled selected>Select Book</option>';
        // foreach ($books as $book) {
        //     $html .= '<option value="'.$book->book.'">'.$book->book.'</option>';
        // }
        $ht = '<option value="0" disabled selected>Select Testament</option><option value="all">All</option> <option value="old">Old</option> <option value="new">New</option>';
        return response()->json([
            // 'html' => $html,
            'ht' => $ht,
        ], 200);
    }


    public function getBookBylanguageTestament(Request $request)
    {
        return view('backend.pages.books.book');

        if ($request->testament == 'all') {
            $books = Verses::where('lang', $request->language)->select('book', 'id')->groupBy('book')->orderBy('id', 'asc')->get();
        } else {
            $books = Verses::where('lang', $request->language)->where('book_type', $request->testament)->select('book', 'id')->groupBy('book')->orderBy('id', 'asc')->get();
        }
        $html = '';
        foreach ($books as $book) {
            $html .= '<li class="singleBookGet" data-book="' . $book->book . '">' . $book->book . '</li>';
        }
        return response()->json([
            'html' => $html,
            // 'books' => $books,
            // 'Total' => count($books),
        ], 200);
    }
    public function getVerseByFilter(Request $request)
    {
        $book = $request->book;
        $chapter = $request->chapter;
        $verse = $request->verse;
        $language = $request->language;
        $testament = $request->testament;
        $query = Verses::where('book', $book)->where('chapter', $chapter)->where('lang', $language);
        if ($testament !== 'all') {
            $query->where('book_type', $testament);
        }
        if ($verse && is_numeric($verse)) {
            $query->where('verse', (int) $verse);
        }
        $books = $query->get();
        return view('backend.pages.books.verse-list', compact('books', 'book', 'chapter'));
    }



    public function noteSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // 'title' => 'nullable|string|max:255',
            'note' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }
        $verse = Verses::find($request->verse_id);
        if (!$verse) {
            return response()->json([
                'status' => 0,
                'message' => 'Verse not found.',
            ], 404);
        }




        $array = json_decode($request->verse_ids);
        if ($array) {
            if (in_array($request->verse_id, $array) !== false) {
                $array = $array;
            } else {
                array_push($array, $request->verse_id);
            }
        }
        // Chech Privilege user password
        $user = Auth::user();
        if (Helper::hasRight('note.create', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to delete book mark.',
            ], 403);
        }

        if ($user->role == 11) {
            $check = Hash::check($request->privilege_password, DB::table('previleges')->first()->password);
            if (!$check) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Privilege password does not match.',
                    'passworderror' => 'Privilege password does not match.',
                ], 404);
            }
        }

        $verseupdate = new verseUpdate();
        $verseupdate->title = $request->title;
        $verseupdate->book = $verse->book;
        $verseupdate->chapter = $verse->chapter;
        $verseupdate->verse = $verse->verse;
        $verseupdate->lang = $verse->lang;
        $verseupdate->note = $request->note;
        $verseupdate->type = 'note';
        $verseupdate->user_id = Auth::user()->id;
        $verseupdate->verse_ids = $array ? json_encode($array) : Null;

        $verseupdate->status = 1;
        if ($verseupdate->save()) {
            return response()->json([
                'status' => 1,
                'message' => 'Note added successfully.',
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong, please try again.',
            ], 500);
        }
    }

    public function audioSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'audio' => 'required|mimes:mp3,wav,ogg|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $verse = Verses::find($request->verse_id);
        if (!$verse) {
            return response()->json([
                'status' => 0,
                'message' => 'Verse not found.',
            ], 404);
        }
        // Chech Privilege user password
        $user = Auth::user();
        if ($user->role == 11) {
            $check = Hash::check($request->privilege_password, DB::table('previleges')->first()->password);
            if (!$check) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Privilege password does not match.',
                    'passworderror' => 'Privilege password does not match.',
                ], 404);
            }
        }

        $audio = new verseAudio();
        $audio->title = $request->title ?? Null;
        $file = $request->file('audio');
        if ($file) {
            $filename = time() . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/audios'), $filename);
            $audio->audio = $filename;
        }
        $audio->book = $verse->book;
        $audio->chapter = $verse->chapter;
        $audio->verse = $verse->verse;
        $audio->user_id = Auth::user()->id;
        $audio->status = 1;

        if ($audio->save()) {
            return response()->json([
                'status' => 1,
                'message' => 'Audio added successfully.',
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong, please try again.',
            ], 500);
        }
    }



    public function editVerse($id)
    {
        $verse = Verses::find($id);
        if (!$verse) {
            return redirect()->back()->with('error', 'Verse not found.');
        }
        return view('backend.pages.books.edit-verse', compact('verse'));
    }





    public function verseClasses($id)
    {
        $verse = Verses::select('id', 'text')->where('id', $id)->first();
        $Classlist = ClassList::select('class_name')->groupBy('class_name')->get();
        $Classlist = json_decode($Classlist, true);




        $id = $verse->id;
        $html = $verse->text;
        $data = [];
        $tagData = [];
        libxml_use_internal_errors(true);

        if ($html !== strip_tags($html)) {
            // ✅ Input has real HTML tags
            $dom = new \DOMDocument();
            $dom->loadHTML(
                mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'),
                LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
            );

            $xpath = new \DOMXPath($dom);

            // ---- Collect classes ----
            $nodes = $xpath->query('//*[@class]');
            foreach ($nodes as $node) {
                $classAttr = $node->getAttribute('class');
                $classes = preg_split('/\s+/', trim($classAttr));

                foreach ($classes as $className) {
                    if (!empty($className)) {
                        if (in_array($className, array_column($Classlist, 'class_name')) > 0) {
                            $data[] = [
                                'id' => $id,
                                'class' => $className
                            ];
                        }
                    }
                }
            }

            $data = array_values(array_map('unserialize', array_unique(array_map('serialize', $data))));

            // ---- Collect tags ----
            $nodes = $xpath->query('//*');
            foreach ($nodes as $node) {
                $tagName = $node->nodeName;
                // Skip special tags
                if (in_array($tagName, ['html', 'body', 'head', 'span', 'bstart', 'bend', 'p', 'br', 'div'])) {
                    continue;
                }
                $tagData[] = [
                    'id' => $id,
                    'tag' => $tagName
                ];
            }

            $tagData = array_values(array_map('unserialize', array_unique(array_map('serialize', $tagData))));
        } else {
            $data = [];
            $tagData = [];
        }

        $response['htmldata'] = $data;
        $response['tagdata'] = $tagData;
        return $response;

        // return response()->json([
        //     'htmldata' => $data,
        //     'tagdata' => $tagData,
        // ]);

    }





















    public function removeVerseClass(Request $request)
    {
        $verse = Verses::select('id', 'text')->where('id', $request->verse_id)->first();
        $html = $request->html;
        $classToRemove = $request->className;
        if ($request->classortag == 'class') {
            $html = preg_replace_callback('/class="([^"]*)"/', function ($matches) use ($classToRemove) {
                $classes = explode(' ', trim($matches[1]));
                $filtered = array_filter($classes, fn($class) => $class !== $classToRemove);
                if (empty($filtered)) {
                    return ''; // remove entire class attribute
                }
                return 'class="' . implode(' ', $filtered) . '"';
            }, $html);
            return $html;
        } elseif ($request->classortag == 'tag') {
            $html = preg_replace('/<[^>]+>([^<]*)<\/[^>]+>/', '$1', $html);
            return $html;
        } else {
            return $html;
        }
    }


    public function translateVerse($id)
    {
        $verse = Verses::find($id);
        if (!$verse) {
            return redirect()->back()->with('error', 'Verse not found.');
        }
        $verse_by_testament = Verses::where('lang', $verse->lang)->where('book', $verse->book)->where('chapter', $verse->chapter)->where('verse', $verse->verse)->get();

        $old = null;
        $new = null;
        foreach ($verse_by_testament as $testament) {
            if ($testament->book_type == 'old') {
                $old = $testament->text;
            }
            if ($testament->book_type == 'new') {
                $new = $testament->text;;
            }
        }
        return view('backend.pages.books.translate-verse', compact('verse', 'old', 'new'));
    }

    public function translateVerseSubmit(Request $request)
    {
        // $validator = Validator::make($request->all(), [
        // 	'title' => 'nullable|string|max:255',
        //     'new_verse' => 'required',
        // ]);
        // if ($validator->fails()) {
        //     return response()->json([
        //         'type' => 'error',
        //         'errors' => $validator->errors(),
        //     ], 422);
        // }
        $verse = Verses::find($request->verse_id);
        if (!$verse) {
            return response()->json([
                'status' => 0,
                'message' => 'Verse not found.',
            ], 404);
        }
        // Chech Privilege user password
        $user = Auth::user();
        if ($user->role == 11) {
            $check = Hash::check($request->privilege_password, DB::table('previleges')->first()->password);
            if (!$check) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Privilege password does not match.',
                    'passworderror' => 'Privilege password does not match.',
                ], 404);
            }
        }
        //Update main table 'verse'
        $new = new Verses();
        $new->lang = $verse->lang;
        $new->book = $verse->book;
        $new->chapter = $verse->chapter;
        $new->verse = $verse->verse;
        $new->verse_id = $verse->verse_id;
        $new_serve = null;
        if ($request->old) {
            $new->book_type = 'old';
            $new_serve = $new->text = '<p class="translated_verse">' . $request->old . '<p>';
        } elseif ($request->new) {
            $new->book_type = 'new';
            $new_serve = $new->text = '<p class="translated_verse">' . $request->new . '<p>';
        }
        $new->save();

        //Store in new table
        $already_edited = verseUpdate::where('book', $verse->book)->where('chapter', $verse->chapter)->where('verse', $verse->verse)->where('type', 'update')->where('user_id', Auth::user()->id)->first();
        if ($already_edited) {
            $verseupdate = $already_edited;
        } else {
            $verseupdate = new verseUpdate();
        }

        $verseupdate->title = $request->title ?? '';
        $verseupdate->book = $verse->book;
        $verseupdate->chapter = $verse->chapter;
        $verseupdate->verse = $verse->verse;
        $verseupdate->note = $request->note;
        $verseupdate->old = $verse->text;
        $verseupdate->new = $new_serve;
        $verseupdate->type = 'update';
        $verseupdate->user_id = Auth::user()->id;
        $verseupdate->status = 1;
        if ($verseupdate->save()) {
            return response()->json([
                'status' => 1,
                'message' => 'Verse translated successfully.',
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong, please try again.',
            ], 500);
        }
    }

    public function updateVerse(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'new_verse' => 'required',
        ]);
        // $content1 = str_replace('<div><br></div>', '', $request->new_verse);
        $content2 = preg_replace('/<div(?![^>]*class=)[^>]*>(.*?)<\/div>/is', '$1', $request->new_verse);
        $content3 = preg_replace('/<span(?![^>]*class=)[^>]*>(.*?)<\/span>/is', '$1', $content2);
        // $content4 = preg_replace('/<p(?![^>]*class=)[^>]*>(.*?)<\/p>/is', '$1', $content3); // Remove p
        $content5 = preg_replace('/<br\s*\/?>/i', '', $content3);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }
        $verse = Verses::find($request->verse_id);
        if (!$verse) {
            return response()->json([
                'status' => 0,
                'message' => 'Verse not found.',
            ], 404);
        }
        $user = Auth::user();
        if ($user->role == 11) {
            $check = Hash::check($request->privilege_password, DB::table('previleges')->first()->password);
            if (!$check) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Privilege password does not match.',
                    'passworderror' => 'Privilege password does not match.',
                ], 404);
            }
        }
        //Update main table 'verse'


        //Store in new table
        $already_edited = verseUpdate::where('book', $verse->book)->where('chapter', $verse->chapter)->where('verse', $verse->verse)->where('type', 'update')->where('user_id', Auth::user()->id)->first();
        if ($already_edited) {
            $verseupdate = $already_edited;
        } else {
            $verseupdate = new verseUpdate();
        }

        $verseupdate->title = $request->title;
        $verseupdate->book = $verse->book;
        $verseupdate->chapter = $verse->chapter;
        $verseupdate->verse = $verse->verse;
        $verseupdate->lang = $verse->lang;
        $verseupdate->note = $request->note;
        $verseupdate->old = $verse->text;
        if ($content5) {
            // $verse->text = $content5;
            $verse->text = $content3;
            $verse->save();
        }


        $verseupdate->new = $content5;
        $verseupdate->type = 'update';
        $verseupdate->user_id = Auth::user()->id;
        $verseupdate->status = 1;
        if ($verseupdate->save()) {
            return response()->json([
                'status' => 1,
                'message' => 'Verse updated successfully.',
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong, please try again.',
            ], 500);
        }
    }

    public function buttonTheme()
    {
        $verse = Verses::find($id);
        if (!$verse) {
            return redirect()->back()->with('error', 'Verse not found.');
        }
        return view('backend.pages.books.edit-verse', compact('verse'));
    }

    public function getVerseFromEditing(Request $request)
    {
        $verse = Verses::where('id', $request->editng_verse_id)->select('text')->first();
        if ($verse) {
            return response()->json([
                'status' => 1,
                'text' => $verse->text,
                'message' => 'Something went wrong, please try again.',
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Verse not found.',
            ], 404);
        }
    }
}
