<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Verses;
use App\Models\verseUpdate;
use App\Models\Highlight;
use App\Models\User;
use App\Models\ListOfVerse;
use App\Models\BookMark;
use Illuminate\Support\Facades\File;
use App\Models\Tags;
use App\Models\ClassList;

use Illuminate\Support\Facades\Validator;
use Session;
use Carbon\Carbon;
use Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
// use App\Http\Controllers\Api\Auth;
use Helper;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\buttonTheme;
use App\Models\Announcement;

class VersesController extends Controller
{

    public function getBooks(Request $request)
    {
        $lang = $request->lang;
        $book_type = $request->book_type;
        if ($lang) {
            $books = Verses::select('book', 'book_type', 'lang')->distinct('book')->where('lang', $lang)->get();
        } else {
            $books = Verses::select('book', 'book_type', 'lang')->distinct('book')->where('lang', 'ro')->get();
        }
        foreach ($books as $book) {
            $book->total_chapter = Verses::where('book', $book->book)->distinct('chapter')->count();
        }
        if ($books) {
            return response()->json([
                'status' => 1,
                'message' => 'Data retrive successful !',
                'data' => $books,
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Data not found !',
                'data' => null,
            ], 200);
        }
    }
    public function getBookOffline(Request $request)
    {
        $lang = $request->lang;
        $verses = DB::table('verse')
            ->select('id', 'book', 'chapter', 'verse', 'text', 'lang')
            ->where('lang', $lang)
            ->orderBy('id', 'asc')
            ->get()
            ->groupBy('book');

        $books = [];
        foreach ($verses as $bookName => $bookVerses) {
            $chapters = $bookVerses->groupBy('chapter')->map(function ($chapterVerses, $chapterNumber) {
                return [
                    'chapter' => $chapterNumber,
                    'verse'   => $chapterVerses->map(function ($verse) {
                        return [
                            'id'   => $verse->id,
                            'text' => $verse->text,
                        ];
                    })->values()
                ];
            })->values();
            $books[] = [
                'book'          => $bookName,
                'lang'          => $lang,
                'total_chapter' => $chapters->count(),
                'chapter'       => $chapters,
            ];
        }
        if ($books) {
            return response()->json([
                'status' => 1,
                'message' => 'Data retrive successful !',
                'data' => $books,
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Data not found !',
                'data' => null,
            ], 200);
        }
    }

    public function changeOldNew(Request $request)
    {
        $lang = $request->lang;
        $book_type = $request->book_type;
        $books = $request->books;
        $updated = Verses::where('lang', $lang)->whereIn('book', $books)->update(['book_type' => $book_type]);
        $updated = Verses::where('lang', $lang)->whereNotIn('book', $books)->update(['book_type' => 'new']);
        if ($updated) {
            return response()->json([
                'status' => 1,
                'message' => 'updated successfully !',
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Data not found !',
            ], 200);
        }
    }

    public function getChapterByBook(Request $request)
    {
        $book = $request->book;
        $chapter = Verses::select('book', 'chapter', 'text')->where('book', $book)->get();
        if ($chapter) {
            return response()->json([
                'status' => 1,
                'message' => 'Data retrive successful !',
                'data' => $chapter,
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Data not found !',
                'data' => null,
            ], 200);
        }
    }
    public function getChapterBybookAndlang(Request $request)
    {
        $book = $request->book;
        $lang = $request->lang;
        $chapter = Verses::select('book', 'chapter', 'text', 'lang')->where('book', $book)->where('lang', $lang)->get();

        if ($chapter) {
            return response()->json([
                'status' => 1,
                'message' => 'Data retrive successful !',
                'data' => $chapter,
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Data not found !',
                'data' => null,
            ], 200);
        }
    }

    public function getLanguage()
    {
        $language = Verses::select('lang')->distinct('lang')->get();

        if ($language) {
            return response()->json([
                'status' => 1,
                'message' => 'Data retrive successful !',
                'data' => $language,
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Data not found !',
                'data' => null,
            ], 200);
        }
    }
    public function getVerses(Request $request)
    {
        $book = $request->book;
        $chapter = $request->chapter;
        $book_type = $request->book_type;
        if ($book_type == 'all') {
            $verses = Verses::select('book', 'chapter', 'verse', 'text', 'lang', 'verse_id')
                ->where('book', $book)
                ->where('chapter', $chapter)
                ->where('lang', 'ro')
                ->groupBy('verse_id')
                ->get();
        } else {
            $verses = Verses::select('book', 'chapter', 'verse', 'text', 'lang', 'verse_id')
                ->where('book', $book)
                ->where('chapter', $chapter)
                ->where('book_type', $book_type)
                ->where('lang', 'ro')
                ->groupBy('verse_id')
                ->get();
        }
        if ($verses && count($verses) > 0) {
            return response()->json([
                'status' => 1,
                'message' => 'Data retrive successful!',
                'data' => $verses,
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Data not found!',
                'data' => null,
            ], 200);
        }
    }
    public function addVerseNote(Request $request)
    {
        $book = $request->book;
        $chapter = $request->chapter;
        $verse = $request->verse;
        $lang = $request->lang;
        $verse_ids = $request->verse_ids;
        if ($verse_ids) {
            if (strpos($verse_ids, $verse) !== false) {
                $verse_ids = explode(",", $verse_ids);
            } else {
                $verse_ids = explode(",", $verse_ids);
                array_push($verse_ids, $verse);
            }
        }
        $verse = Verses::where('book', $book)
            ->where('chapter', $chapter)
            ->where('verse', $verse)
            ->where('lang', $lang)
            ->first();
        if (!$verse) {
            return response()->json([
                'status' => 0,
                'message' => 'Verse not found.',
            ], 404);
        }
        if (!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }
        if (Helper::hasRight('note.create', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to create note.',
            ], 403);
        }
        // Chech Privilege user password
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
        $verseupdate->title = $request->title ?? '';
        $verseupdate->book = $verse->book;
        $verseupdate->chapter = $verse->chapter;
        $verseupdate->verse = $verse->verse;
        $verseupdate->verse_ids = $verse_ids ? json_encode($verse_ids) : Null;
        $verseupdate->lang = $verse->lang;
        $verseupdate->note = $request->note;
        $verseupdate->type = 'note';
        $verseupdate->user_id = \Auth::user()->id;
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


    public function checkPassword(Request $request)
    {
        if (!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }
        $auth = User::where('email', $request->email)->first();
        if ($auth) {
            $check = Hash::check($request->password, $auth->password);
            if (!$check) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Password does not match.',
                ], 500);
            } else {
                return response()->json([
                    'status' => 1,
                    'message' => 'Password matched.',
                ], 200);
            }
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'User not found by this email.',
            ], 500);
        }
    }
    public function deleteAccount(Request $request)
    {
        if (!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }
        $auth = User::where('email', $request->email)->first();
        if ($auth) {
            $check = Hash::check($request->password, $auth->password);
            if (!$check) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Password does not match.',
                ], 500);
            } else {
                $auth->delete();
                return response()->json([
                    'status' => 1,
                    'message' => 'User deleted successfully.',
                ], 200);
            }
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'User not found by this email.',
            ], 500);
        }
    }

    public function updateVerseNote(Request $request)
    {
        if (!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }
        if (Helper::hasRight('note.edit', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to update note.',
            ], 403);
        }
        // Chech Privilege user password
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

        $verseupdate = verseUpdate::find($request->id);
        if (!$verseupdate) {
            return response()->json([
                'status' => 0,
                'message' => 'Note not found.',
            ], 404);
        }
        $verseupdate->title = $request->title ?? '';
        $verseupdate->note = $request->note;

        if ($verseupdate->save()) {
            return response()->json([
                'status' => 1,
                'message' => 'Note updated successfully.',
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong, please try again.',
            ], 500);
        }
    }



    public function deleteVerseNote(Request $request)
    {
        if (!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }
        if (Helper::hasRight('note.delete', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to update note.',
            ], 403);
        }
        // Chech Privilege user password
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

        $note = verseUpdate::find($request->id);
        if ($note) {
            $note->delete();
            return response()->json([
                'status' => 1,
                'message' => 'Note deleted successfully.',
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Note not found.',
            ], 404);
        }
    }
    public function deleteSingleVerseFromNote(Request $request)
    {
        $note_id = $request->note_id;
        $verse_id = $request->verse_id;

        if (!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }
        if (Helper::hasRight('note.delete', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to update note.',
            ], 403);
        }
        // Chech Privilege user password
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

        $note = verseUpdate::find($note_id);
        if ($note) {
            $array = json_decode($note->verse_ids, true);
            $key = array_search($verse_id, $array);
            if ($key !== false) {
                unset($array[$key]);
                // Reindex the array if needed
                $array = array_values($array);
            }
            $note->verse_ids = json_encode($array) ?? Null;
            $note->save();
            return response()->json([
                'status' => 1,
                'message' => 'Note deleted successfully.',
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Note not found.',
            ], 404);
        }
    }
    public function getVerseNoteList(Request $request)
    {
        if (!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }

        if (Helper::hasRight('note.view', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to get note list.',
            ], 403);
        }
        // Chech Privilege user password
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


        $searchby = [];
        $notes = verseUpdate::select('id', 'title', 'note', 'type', 'book', 'chapter', 'verse', 'updated_at', 'verse_ids', 'user_id')
            ->where(function ($query) use ($user) {
                $query->where('user_id', 'like', '%' . $user->id . '%')
                    ->orWhere('user_id', 'like', '%1%');
            })
            ->where('status', 1)
            ->where('type', 'note')
            // Add your other filters here (lang, book, chapter, etc.)
            ->when($request->lang, function ($query, $lang) use (&$searchby) {
                $query->where('lang', 'like', '%' . $lang . '%');
                $searchby['lang'] = $lang;
            })
            ->when($request->book, function ($query, $book) use (&$searchby) {
                $query->where('book', $book);
                $searchby['book'] = $book;
            })
            ->when($request->chapter, function ($query, $chapter) use (&$searchby) {
                $query->where('chapter', $chapter);
                $searchby['chapter'] = $chapter;
            })
            ->when($request->verse, function ($query, $verse) use (&$searchby) {
                $query->where('verse', $verse);
                $searchby['verse'] = $verse;
            })
            ->when($request->title, function ($query, $title) use (&$searchby) {
                $query->where('title', 'like', '%' . $title . '%');
                $searchby['title'] = $title;
            })
            ->when($request->date, function ($query, $date) use (&$searchby) {
                $query->whereDate('updated_at',  'like', '%' . $date . '%');
                $searchby['date'] = $date;
            })
            ->get();






        foreach ($notes as $note) {
            $note->updated_date = $note->updated_at->format('d-m-y');
            $verse_ids = json_decode($note->verse_ids, true);
            if ($verse_ids) {
                $x = [];
                foreach ($verse_ids as $verse_id) {
                    $single = Verses::where('book', $note->book)->where('chapter', $note->chapter)->where('verse', $verse_id)->select('book', 'chapter', 'verse', 'text')->first();
                    if ($single) {
                        $single->note_id = $note->id;
                        $x[] = $single;
                    }
                }
                $note->all_verses = $x;
            }
            if (Auth::user()->id == $note->user_id) {
                $note->author = Auth::user()->first_name;
            } else {
                $note->author = Helper::getSettings('application_name');
            }
        }


        if ($notes && count($notes) > 0) {
            return response()->json([
                'status' => 1,
                'message' => 'Data retrive successful!',
                'searchby' => $searchby,
                'count' => count($notes),
                'data' => $notes,

            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'searchby' => $searchby,
                'message' => 'Data not found!',
                'data' => null,
            ], 200);
        }
    }
    public function getVerseNoteSingle(Request $request)
    {
        $id = $request->id;

        if (!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }

        if (Helper::hasRight('note.view', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to get note.',
            ], 403);
        }
        // Chech Privilege user password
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
        $note = verseUpdate::select('id', 'title', 'book', 'chapter', 'verse', 'note', 'verse_ids', 'lang')
            ->where('id', $id)
            ->where('type', 'note')
            ->where('user_id', $user->id)
            ->first();
        if ($note) {
            $all_verses = [];
            if ($note->verse_ids) {
                $verse_ids = json_decode($note->verse_ids, true);
                foreach ($verse_ids as $verse_id) {
                    $single = Verses::where('book', $note->book)->where('lang', $note->lang)->where('chapter', $note->chapter)->where('verse', $verse_id)->select('verse', 'text')->first();
                    if ($single) {
                        $all_verses[] = $single;
                    }
                }
            }
            $note->all_verses =  $all_verses;
            return response()->json([
                'status' => 1,
                'message' => 'Data retrive successful!',
                'data' => $note,
                // 'verse_ids' => $verse_ids,
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'user' => $user->id,
                'id' => $id,
                'message' => 'Data not found!',
                'data' => null,
            ], 200);
        }
    }
    public function getVersesBylang(Request $request)
    {
        $book = $request->book;
        $chapter = $request->chapter;
        $lang = $request->lang;
        $book_type = $request->book_type;

        if ($chapter && $book && $lang) {
            $verse = Verses::select('book', 'chapter', 'verse', 'text', 'lang')->where('book', $book)->where('chapter', $chapter)->where('lang', $lang)->where('book_type', $book_type)->get();
            // Strip HTML tags
            $verse->transform(function ($item) {
                $item->text = trim(strip_tags($item->text));
                return $item;
            });
        } else {
            $verse = null;
        }

        if ($verse && count($verse) > 0) {
            return response()->json([
                'status' => 1,
                'message' => 'Data retrive successful !',
                'data' => $verse,
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Data not found !',
                'data' => null,
            ], 200);
        }
    }
    public function lisOftVerses(Request $request)
    {
        // $events = ListOfVerse::select('book', 'chapter', 'verse', 'text', 'date', 'title', 'slug',  'parent_serial', 'serial')->get();
        $events = ListOfVerse::where('parent_serial', '>=', 0)->orderBy('parent_serial', 'asc')->orderBy('updated_at', 'desc')->get();
        $grouped = $events->groupBy(function ($item) {
            return $item->slug;
        });


        // $parents = ListOfVerse::select('book', 'chapter', 'verse', 'text', 'date', 'title', 'slug',  'parent_serial', 'serial')->orderBy('parent_serial', 'asc')->groupBy('slug')->get();
        $parents = ListOfVerse::where('parent_serial', '>=', 0)->orderBy('parent_serial', 'asc')->orderBy('updated_at', 'desc')->get();
        foreach ($parents as $data) {
            $data->childs =  ListOfVerse::select('book', 'chapter', 'verse', 'text', 'date', 'sub_title', 'slug',  'parent_serial', 'serial')->orderBy('serial', 'asc')->where('slug', $data->slug)->get();
        }




        if (count($grouped) > 0) {
            return response()->json([
                'status' => 1,
                'message' => 'Data retrive successful !',
                'data' => $grouped,
                'parents' => $parents,
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Data not found !',
                'data' => null,
            ], 404);
        }
    }

    public function lisOftVersesBySlug(Request $request)
    {
        $data = ListOfVerse::select('book', 'chapter', 'verse', 'text',  'title', 'slug',  'parent_serial', 'serial')->where('slug', $request->slug)->orderBy('parent_serial', 'asc')->get();
        if (count($data) > 0) {
            return response()->json([
                'status' => 1,
                'message' => 'Data retrive successful !',
                'data' => $data,
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Data not found !',
                'data' => null,
            ], 404);
        }
    }
    public function buttonTheme()
    {
        $themes = buttonTheme::where('status', 1)->orderBy('id', 'desc')->get();
        foreach ($themes as $theme) {
            if ($theme->description == 1) {
                $theme->default = true;
            } else {
                $theme->default = false;
            }
            if (!$theme->book_colors) {
                $theme->book_colors = null;
            }

            $theme->bible_background_color = $theme->background;
            $theme->bible_text_color = $theme->button_background;
            $theme->is_dark = $theme->is_dark == 1 ? true : false;
            // dd($theme->book_colors);
            $theme->book_colors = unserialize($theme->book_colors);
        }
        if ($themes) {
            return response()->json([
                'status' => 1,
                'message' => 'Data retrive successful !',
                'data' => $themes,
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Data not found !',
                'data' => null,
            ], 404);
        }
    }
    public function activeButtonTheme(Request $request)
    {
        $themes = buttonTheme::where('id', $request->id)->first();
        if ($themes) {
            buttonTheme::query()->update(['status' => 2]);

            buttonTheme::where('id', $request->id)->update(['status' => 1]);
            return response()->json([
                'status' => 1,
                'message' => 'Active your theme successfully !',
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Theme not found !',
                'data' => null,
            ], 404);
        }
    }
    public function getAnnouncements()
    {
        $announcement = Announcement::where('status', 1)->get();
        if ($announcement) {
            return response()->json([
                'status' => 1,
                'message' => 'Data retrive successful !',
                'data' => $announcement,
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Data not found !',
                'data' => null,
            ], 200);
        }
    }







    public function replace_keys(array $array, array $keyMap): array
    {
        $newArray = [];
        foreach ($array as $key => $value) {
            // Special case: if font_style is "underline", change key to text-decoration
            if ($key === 'font_style' && $value === 'underline') {
                $newKey = 'text-decoration';
            } else {
                $newKey = $keyMap[$key] ?? $key;
            }
            $newArray[$newKey] = $value;
        }
        return $newArray;
    }

    public function getClassTagStyle()
    {
        $path = public_path('assets/css/backend/custom.css');
        if (!File::exists($path)) {
            return response()->json([
                'status' => 0,
                'message' => 'CSS file not found!',
                'data' => null,
            ], 404);
        }


        //Classes
        $classes = ClassList::groupBy('class_name')->select('class_name')->get();
        $styles = [];
        foreach ($classes as $class) {
            $themes = ClassList::where('class_name', $class->class_name)->groupBy('theme_id')->select('theme_id')->get();
            foreach ($themes as $theme) {
                $data = ClassList::where('class_name', $class->class_name)->where('theme_id', $theme->theme_id)->select('font_family', 'font_color', 'font_style', 'before_bracket', 'after_bracket')->first();
                $keyMap = [
                    'font_family' => 'font-family',
                    'font_color' => 'color',
                    'font_style' => 'font-style',
                    'before_bracket' => 'before',
                    'after_bracket' => 'after',
                ];
                $arrayData = $data->toArray();
                $result = $this->replace_keys($arrayData, $keyMap);
                if ($result) {
                    $styles['.' . $class->class_name . '_' . $theme->theme_id] = $result;
                }
            }
        }

        //Tags
        $Tags = Tags::groupBy('tag')->where('status', 1)->select('tag')->get();

        foreach ($Tags as $tag) {
            // $data = Tags::where('tag', $tag->tag)->select('font_family', 'font_color', 'font_style', 'before_bracket', 'after_bracket')->first();
            // $keyMap = [
            //     'font_family' => 'font-family',
            //     'font_color' => 'color',
            //     'font_style' => 'font-style',
            //     'before_bracket' => 'before',
            //     'after_bracket' => 'after',
            // ];
            // $arrayData = $data->toArray();
            // $result = $this->replace_keys($arrayData, $keyMap);
            // if ($result) {
            //     $styles[$tag->tag] = $result;
            // }
            $themes = Tags::where('tag', $tag->tag)->groupBy('theme_id')->select('theme_id')->get();
            foreach ($themes as $theme) {
                $data = Tags::where('tag', $tag->tag)->where('theme_id', $theme->theme_id)->select('font_family', 'font_color', 'font_style', 'before_bracket', 'after_bracket')->first();
                $keyMap = [
                    'font_family' => 'font-family',
                    'font_color' => 'color',
                    'font_style' => 'font-style',
                    'before_bracket' => 'before',
                    'after_bracket' => 'after',
                ];
                $arrayData = $data->toArray();
                $result = $this->replace_keys($arrayData, $keyMap);
                if ($result) {
                    $styles[$tag->tag . '_' . $theme->theme_id] = $result;
                }
            }
        }


        return response()->json([
            'status' => 1,
            'message' => 'Data retrieved successfully!',
            'data' => count($styles) > 0 ?  $styles : null,
        ], 200);
    }




    public function getLatestTime(Request $request)
    {
        if (!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }

        // Get latest bookmark with RAW string
        $bookmark = DB::table('bookmark')
            ->where('user_id', $user->id)
            ->selectRaw('slug, CAST(updated_at AS CHAR) AS updated_at')
            ->orderByDesc('updated_at')
            ->first();

        // Get latest highlight with RAW string
        $highlight = DB::table('highlights')
            ->where('user_id', $user->id)
            ->selectRaw('slug, CAST(updated_at AS CHAR) AS updated_at')
            ->orderByDesc('updated_at')
            ->first();

        $latest = null;
        $type = null;

        if ($bookmark && $highlight) {
            if ($bookmark->updated_at > $highlight->updated_at) {
                $latest = $bookmark;
                $type = 'bookmark';
            } else {
                $latest = $highlight;
                $type = 'highlight';
            }
        } elseif ($bookmark) {
            $latest = $bookmark;
            $type = 'bookmark';
        } elseif ($highlight) {
            $latest = $highlight;
            $type = 'highlight';
        }

        if (!$latest || empty($latest->slug)) {
            return response()->json([
                'status' => 0,
                'message' => 'Not found.'
            ], 422);
        }

        return response()->json([
            'status' => 1,
            'slug' => $latest->updated_at, // "2025-11-04 19:07:01.774000"
            'message' => $type . ' is latest.'
        ], 200);
    }
}
