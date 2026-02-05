<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BookMark;
use App\Models\Verses;
use Illuminate\Support\Facades\Validator;
use Session;
use Carbon\Carbon;
// use DB;
use Helper;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookMarkController extends Controller
{
    public function bookMarkStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            //'title' => 'required', // Can be email or phone
            'book' => 'required',
            'chapter' => 'required',
            'verse' => 'required',
            'lang' => 'required',
            'slug' => 'required',
            'updated_at' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'errors' => $validator->errors()->all(),
            ], 422);
        }

        if (!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }

        if (Helper::hasRight('bookmark.create', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to create book mark.',
            ], 403);
        }

        $verse = Verses::where('lang', $request->lang)
            ->where('book', 'like', "%{$request->book}%")
            ->where('chapter', $request->chapter)
            ->where('verse', $request->verse)->first();

        if ($verse) {
            $already = BookMark::where('lang', $request->lang)
                ->where('book', 'like', "%{$request->book}%")
                ->where('chapter', $request->chapter)
                ->where('user_id', $user->id)
                ->where('verse', $request->verse)->first();
            if ($already) {
                // return response()->json([
                //     'status' => 0,
                //     'message' => 'Already listed this verse.',
                // ], 403);
                $bookmark = $already;
            } else {
                $bookmark = new BookMark();
            }
            $bookmark->title = $request->title;
            $bookmark->lang = $request->lang;
            $bookmark->book = $request->book;
            $bookmark->chapter = $request->chapter;
            $bookmark->verse_id = $verse->verse_id;
            $bookmark->text = $verse->text;
            $bookmark->verse = $request->verse;
            $bookmark->user_id = $user->id;
            $bookmark->slug = $request->slug;
            $bookmark->update_date = $request->update_date;
            $bookmark->timestamps = false;
            if ($request->updated_at) {
                $bookmark->updated_at =  $request->updated_at;
            }
            if ($bookmark->save()) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Book mark added successfully !',
                ], 200);
            }
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Verse not found !',
            ], 404);
        }
    }
    public function bookMarkMultiple(Request $request)
    {
        if (!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }

        if (Helper::hasRight('bookmark.create', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to create book mark.',
            ], 403);
        }

        $data = $request->input('data');
        if (is_string($data)) {
            $data = json_decode($data);
        }
        if (!is_array($data) && !is_object($data)) {
            return response()->json([
                'status' => 0,
                'message' => 'Invalid data format.',
            ], 422);
        }
        DB::beginTransaction();
        try {
            BookMark::where('user_id', $user->id)->delete();
            foreach ($data as $req) {
                $verse = Verses::where('lang', $req->lang)
                    ->where('book', 'like', "%{$req->book}%")
                    ->where('chapter', $req->chapter)
                    ->where('verse', $req->verse)
                    ->first();

                if (!$verse) {
                    throw new \Exception("Verse not found: {$req->book} {$req->chapter}:{$req->verse}");
                }

                $bookmark = new BookMark();
                $bookmark->title = $req->title;
                $bookmark->lang = $req->lang;
                $bookmark->book = $req->book;
                $bookmark->chapter = $req->chapter;
                $bookmark->verse_id = $verse->verse_id;
                $bookmark->text = $verse->text;
                $bookmark->verse = $req->verse;
                $bookmark->user_id = $user->id;
                $bookmark->slug = $req->slug;
                $bookmark->phone_id = $request->phone_id;
                $bookmark->timestamps = false;
                if ($req->updated_at) {
                    $bookmark->updated_at =  $req->updated_at;
                }
                //$bookmark->deleted_verse = $request->deleted_verse && $request->deleted_verse !== '[]' ? json_encode($request->deleted_verse) : null;
                $bookmark->save();
            }
            DB::commit();
            return response()->json([
                'status' => 1,
                'message' => 'Bookmarks added successfully!',
            ], 200);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function bookMarkEdit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            //'title' => 'required', // Can be email or phone
            'book' => 'required',
            'chapter' => 'required',
            'verse' => 'required',
            'lang' => 'required',
            'slug' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'errors' => $validator->errors()->all(),
            ], 422);
        }


        if (!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }

        if (Helper::hasRight('bookmark.edit', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to create book mark.',
            ], 403);
        }
        $bookmark = BookMark::where('slug', $request->slug)->where('user_id', $user->id)->first();
        if ($bookmark) {
            $already = BookMark::where('slug', '!=', $request->slug)
                ->where('lang', $request->lang)
                ->where('book', 'like', "%{$request->book}%")
                ->where('chapter', $request->chapter)
                ->where('user_id', $user->id)
                ->where('verse', $request->verse)->first();
            if ($already) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Already listed this verse.',
                ], 403);
            } else {
                $nexverse = Verses::where('lang', $request->lang)
                    ->where('book', 'like', "%{$request->book}%")
                    ->where('chapter', $request->chapter)
                    ->where('verse', $request->verse)->first();
                if (!$nexverse) {
                    return response()->json([
                        'status' => 0,
                        'message' => 'This verse not found.',
                    ], 403);
                }
            }


            $bookmark->title = $request->title;
            $bookmark->lang = $request->lang;
            $bookmark->book = $request->book;
            $bookmark->chapter = $request->chapter;
            $bookmark->verse = $request->verse;
            $bookmark->text = $nexverse->text;
            $bookmark->update_date = $request->updated_at;
            $bookmark->timestamps = false;
            if ($request->updated_at) {
                $bookmark->updated_at =  $request->updated_at;
            }
            if ($bookmark->save()) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Book mark updated successfully !',
                ], 200);
            }
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'bookmark not found !',
            ], 404);
        }
    }


    public function deleteBookMark(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'slug' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'errors' => $validator->errors()->all(),
            ], 422);
        }


        if (!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }
        if (Helper::hasRight('bookmark.delete', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to delete book mark.',
            ], 403);
        }


        $bookmark = BookMark::where('slug', $request->slug)->first();
        if ($bookmark) {
            $bookmark->delete();
            return response()->json([
                'status' => 1,
                'message' => 'Book mark deleted successfully !',
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'data' => [],
                'message' => 'Book mark not found !',
            ], 200);
        }
    }
    // public function getBookMark(Request $request)
    // {
    //     if (!$user = JWTAuth::parseToken()->authenticate()) {
    //         return response()->json([
    //             'status' => 0,
    //             'message' => 'User not found.'
    //         ], 404);
    //     }
    //     if (Helper::hasRight('bookmark.view', $user->role) == false) {
    //         return response()->json([
    //             'status' => 0,
    //             'message' => 'You have no right to delete book mark.',
    //         ], 403);
    //     }

    //     $bookmark = BookMark::where('user_id', $user->id)->where('status', 1)->get();

    //     if ($bookmark && $bookmark != '[]') {
    //         return response()->json([
    //             'status' => 1,
    //             'message' => 'Book mark get successfully !',
    //             'data' => $bookmark,
    //             // 'deleted_verse' => $array,
    //             'phone_id' => $bookmark[0]->phone_id,
    //         ], 200);
    //     } else {
    //         return response()->json([
    //             'status' => 0,
    //             'data' => [],
    //             'message' => 'Book mark not found !',
    //         ], 200);
    //     }
    // }

    public function getBookMark(Request $request)
    {
        if (!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }

        if (Helper::hasRight('bookmark.view', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to view book mark.',
            ], 403);
        }

        $bookmarks = BookMark::where('user_id', $user->id)
            ->get();

        if ($bookmarks->isNotEmpty()) {
            // Format timestamps in Asia/Dhaka
            $formattedBookmarks = $bookmarks->map(function ($bookmark) {
                return [
                    'id' => $bookmark->id,
                    'user_id' => $bookmark->user_id,
                    'verse_id' => $bookmark->verse_id,
                    'phone_id' => $bookmark->phone_id,
                    'status' => $bookmark->status,

                    'title' => $bookmark->title,
                    'slug' => $bookmark->slug,
                    'lang' => $bookmark->lang,
                    'book' => $bookmark->book,
                    'chapter' => $bookmark->chapter,
                    'verse' => $bookmark->verse,
                    'text' => $bookmark->text,
                    'deleted_verse' => $bookmark->deleted_verse,
                    'update_date' => $bookmark->update_date,

                    'created_at' => $bookmark->created_at
                        ? $bookmark->created_at->setTimezone('Asia/Dhaka')->format('Y-m-d H:i:s.u')
                        : null,
                    'updated_at' => $bookmark->updated_at
                        ? $bookmark->updated_at->setTimezone('Asia/Dhaka')->format('Y-m-d H:i:s.u')
                        : null,
                    // add other fields as needed
                ];
            });

            return response()->json([
                'status' => 1,
                'message' => 'Book mark get successfully !',
                'data' => $formattedBookmarks,
                'phone_id' => $bookmarks->first()->phone_id,
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'data' => [],
                'message' => 'Book mark not found !',
            ], 200);
        }
    }
}
