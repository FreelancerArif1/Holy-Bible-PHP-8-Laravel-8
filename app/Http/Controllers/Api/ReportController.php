<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\Verses;
use Illuminate\Support\Facades\Validator;
use Session;
use Carbon\Carbon;
use DB;
use Helper;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;

class ReportController extends Controller
{

    public function reportlist(Request $request){
        if(!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }

        if (Helper::hasRight('report.view', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to create Report.',
            ], 403);
        }
        $report = Report::all();
        if($report){
            return response()->json([
                'status' => 1,
                'message' => 'Data retrive successful!',
                'data' => $report,
            ], 200);
        }else{
            return response()->json([
                'status' => 0,
                'message' => 'Report not found.',
            ], 404);
        }
    }


    public function addReport(Request $request){
        if(!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }

        if (Helper::hasRight('report.create', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to create Report.',
            ], 403);
        }
        $validator = $request->validate([
			'title' => 'required',
			'details' => 'required',
		]);
        $report = new Report();
        $report->title = $request->title;
        $report->details = $request->details;
        if($user){
            $report->user_id = $user->id;
        }
        $report->status = 1;
        if ($report->save()) {
            return response()->json([
                'type' => 'success',
                'message' => 'Report created successfully.',
            ], 200);
        }
    }

    
    public function updateReport(Request $request){
        if(!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }

        if (Helper::hasRight('report.edit', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to update Report.',
            ], 403);
        }
        $validator = $request->validate([
			'title' => 'required',
			'details' => 'required',
			'id' => 'required',
		]);
        $report = Report::find($request->id);
        if(!$report){
            return response()->json([
                'type' => 'error',
                'message' => 'Report not found !',
            ], 404);
        }
        $report->title = $request->title;
        $report->details = $request->details;
        if ($report->save()) {
            return response()->json([
                'type' => 'success',
                'message' => 'Report updated successfully.',
            ], 200);
        }
    }


    public function deleteReport(Request $request){
        if(!$user = JWTAuth::parseToken()->authenticate()) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found.'
            ], 404);
        }

        if (Helper::hasRight('report.delete', $user->role) == false) {
            return response()->json([
                'status' => 0,
                'message' => 'You have no right to create Report.',
            ], 403);
        }
        $report =Report::find($request->id);
        if($report){
            $report->delete();
            return response()->json([
                'status' => 1,
                'message' => 'Report deleted successfully.',
            ], 200);
        }else{
            return response()->json([
                'status' => 1,
                'message' => 'Report not found.',
            ], 404);
        }
    }




}
