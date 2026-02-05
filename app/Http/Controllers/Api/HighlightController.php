<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Highlight;
use Illuminate\Support\Facades\Validator;
use Session;
use Carbon\Carbon;
use Helper;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class HighlightController extends Controller
{
    public function addHighlight(Request $request)
    {
        // Authenticate user
        if (!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }

        // Permission check
        if (!Helper::hasRight('highlight.create', $user->role)) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to add highlight.',
            ], 403);
        }

        // Get data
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
            foreach ($data as $req) {

                Highlight::updateOrCreate(
                    // Condition to check existing record
                    [
                        'user_id'   => $user->id,
                        'verse_key' => $req->verse_key,
                    ],
                    // Fields to update or insert
                    [
                        'lang'        => $req->lang,
                        'verse_index' => $req->verse_index,
                        'pen_id'      => $req->pen_id,
                        'slug'        => (string) Str::uuid(),
                        'updated_at'  => $req->updated_at ?? now(),
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'status' => 1,
                'message' => 'Highlights saved successfully!',
            ], 200);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status' => 0,
                'message' => $e->getMessage(),
            ], 400);
        }
    }






    public function addHighlightSinlge(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'verse_index' => 'required', // Can be email or phone
            'verse_key' => 'required',
            'pen_id' => 'required',
            'lang' => 'required',
            //'slug' => 'required',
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

        if (Helper::hasRight('highlight.create', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to create book mark.',
            ], 403);
        }

        $already = Highlight::where('verse_key', 'like', "%{$request->verse_key}%")->where('user_id', $user->id)->first();
        if ($already) {
            $highlight = $already;
        } else {
            $highlight = new Highlight();
            $highlight->slug = (string) Str::uuid();
        }
        $highlight->lang = $request->lang;
        $highlight->verse_index = $request->verse_index;
        $highlight->verse_key = $request->verse_key;
        $highlight->pen_id = $request->pen_id;
        $highlight->user_id = $user->id;
        $highlight->timestamps = false;
        if ($request->updated_at) {
            $highlight->updated_at =  $request->updated_at;
        }
        $highlight->save();
        if ($highlight->save()) {
            return response()->json([
                'status' => 1,
                'message' => 'Book mark added successfully !',
            ], 200);
        }
    }
    public function getAllHighlight(Request $request)
    {
        if (!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }

        if (Helper::hasRight('highlight.view', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right add highlight.',
            ], 403);
        }

        $highlight = Highlight::where('user_id', $user->id)->get();
        if ($highlight) {
            return response()->json([
                'status' => 1,
                'message' => 'Data get successfully !',
                'data' => $highlight,
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'highlight not found!',
                'data' => [],
            ], 200);
        }
    }




    public function editHighlight(Request $request)
    {
        if (!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }
        if (Helper::hasRight('highlight.edit', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to create highlight.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'verse_index' => 'required', // Can be email or phone
            'verse_key' => 'required',
            'pen_id' => 'required',
            'lang' => 'required',
            //'slug' => 'required',
            'updated_at' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'errors' => $validator->errors()->all(),
            ], 422);
        }

        $highlight = Highlight::where('verse_key', 'like', "%{$request->verse_key}%")->where('user_id', $user->id)->first();
        if (!$highlight) {
            return response()->json([
                'status' => 0,
                'message' => 'Highlight not found.',
            ], 403);
        }
        $highlight->lang = $request->lang;
        $highlight->verse_index = $request->verse_index;
        $highlight->verse_key = $request->verse_key;
        $highlight->pen_id = $request->pen_id;
        $highlight->timestamps = false;
        if ($request->updated_at) {
            $highlight->updated_at =  $request->updated_at;
        }
        if ($highlight->save()) {
            return response()->json([
                'status' => 1,
                'message' => 'Highlight updated successfully !',
            ], 200);
        }
    }

    public function deleteHiglight(Request $request)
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
        if (Helper::hasRight('highlight.delete', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to delete highlight.',
            ], 403);
        }


        $highlight = Highlight::where('slug', $request->slug)->first();
        if ($highlight) {
            $highlight->delete();
            return response()->json([
                'status' => 1,
                'message' => 'Highlight deleted successfully !',
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'data' => [],
                'message' => 'Highlight not found !',
            ], 200);
        }
    }
}
