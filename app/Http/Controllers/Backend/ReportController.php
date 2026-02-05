<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Auth;
use Helper;
use App\Models\Report;
use Illuminate\Support\Str;
use Session;
use Illuminate\Support\Carbon;
class ReportController extends Controller
{
public function __construct()
    {
        $this->middleware(function ($request, $next) {

            $this->user = Auth::user();

            if (!$this->user || Helper::hasRight('report.view') == false) {
                session()->flash('error', 'You can not access! Login first.');
                return redirect()->route('admin');
            }
            return $next($request);
        });
    }



    public function index(){
        $report = Report::all();
        return view('backend.pages.report.index', compact('report'));
    }

    public function getList(Request $request){
        $data = Report::query();
        return Datatables::of($data)


        ->editColumn('details', function ($row) {
            return $row->details;
        })
        ->addColumn('action', function ($row) {
            $btn = '';
            if (Helper::hasRight('report.edit')) {
                $btn = $btn . '<a href="" data-id="'.$row->id.'" class="edit_modal_open btn btn-sm btn-primary "><i class="fa-solid fa-pencil"></i></a>';
            }
            if (Helper::hasRight('report.delete')) {
                $btn = $btn . '<a class="delete_btn btn btn-sm btn-danger mx-1" data-id="'.$row->id.'" href=""><i class="fa fa-trash" aria-hidden="true"></i></a>';
            }
            return $btn;
        })
        ->rawColumns(['details', 'status', 'action'])->make(true);
    }

    public function store(Request $request){
        $validator = $request->validate([
			'title' => 'required',
			'details' => 'required',
		]);
        $report = new Report();
        $report->title = $request->title;
        $report->details = $request->details;
        if(Auth::user()){
            $report->user_id = Auth::user()->id;
        }
        $report->status = 1;
        if ($report->save()) {
            return response()->json([
                'type' => 'success',
                'message' => 'Report created successfully.',
            ], 200);
        }
    }

    public function edit($id){
        $report = Report::find($id);
        return view('backend.pages.report.edit', compact('report'));
    }

    public function update(Request $request, $id){
        $validator = $request->validate([
			'title' => 'required',
			'details' => 'required',
		]);
        $report = Report::find($id);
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

    public function delete($id){
        $report =Report::find($id);
        if($report){
            $report->delete();
            return json_encode(['success' => 'Report deleted successfully.']);
        }else{
            return json_encode(['error' => 'Report not found.']);
        }
    }
}