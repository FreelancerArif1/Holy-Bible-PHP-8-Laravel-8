<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Auth;
use Helper;
use App\Models\Announcement;
use Illuminate\Support\Str;
use Session;
use Illuminate\Support\Carbon;
class AnnouncementController extends Controller
{
public function __construct()
    {
        $this->middleware(function ($request, $next) {

            $this->user = Auth::user();

            if (!$this->user || Helper::hasRight('announcement.view') == false) {
                session()->flash('error', 'You can not access! Login first.');
                return redirect()->route('admin');
            }
            return $next($request);
        });
    }



    public function index(){
        $announcement = Announcement::all();
        return view('backend.pages.announcement.index', compact('announcement'));
    }

    public function getList(Request $request){
        $data = Announcement::query();
        return Datatables::of($data)



        ->editColumn('start_date', function ($row) {
            return Carbon::parse($row->start_date)->format('M d, Y - h:i A');
        })
        ->editColumn('end_date', function ($row) {
            return Carbon::parse($row->end_date)->format('M d, Y - h:i A');
        })
        ->editColumn('announcement', function ($row) {
            return $row->announcement;
        })
        ->editColumn('status', function ($row) {
            if ($row->status == 1) {
                return '<span class="badge bg-primary">Active</span>';
            }else{
                return '<span class="badge bg-danger">Inactive</span>';
            }
        })
        ->addColumn('action', function ($row) {
            $btn = '';
            if (Helper::hasRight('announcement.edit')) {
                $btn = $btn . '<a href="" data-id="'.$row->id.'" class="edit_btn btn btn-sm btn-primary "><i class="fa-solid fa-pencil"></i></a>';
            }
            if (Helper::hasRight('announcement.delete')) {
                $btn = $btn . '<a class="delete_btn btn btn-sm btn-danger mx-1" data-id="'.$row->id.'" href=""><i class="fa fa-trash" aria-hidden="true"></i></a>';
            }
            return $btn;
        })
        ->rawColumns(['announcement', 'status', 'action'])->make(true);
    }

    public function store(Request $request){
        $validator = $request->validate([
			// 'title' => 'required',
			'announcement' => 'required',
			// 'start_date' => 'required|date',
			// 'end_date' => 'required|date',
			'status' => 'required',
            
		]);
        $announcement = new Announcement();
        $announcement->title = $request->title;
        $announcement->url = $request->url;
        $announcement->announcement = $request->announcement;
        // $announcement->start_date = $request->start_date;
        // $announcement->end_date = $request->end_date;
        $announcement->status = $request->status;
        if ($announcement->save()) {
            return response()->json([
                'type' => 'success',
                'message' => 'Announcement created successfully.',
            ], 200);
        }

        
    }

    public function edit($id){
        $announcement = Announcement::find($id);
        return view('backend.pages.announcement.edit', compact('announcement'));
    }

    public function update(Request $request, $id){
        $validator = $request->validate([
			// 'title' => 'required',
			'announcement' => 'required',
			// 'start_date' => 'required|date',
			// 'end_date' => 'required|date',
			'status' => 'required',
		]);
        $announcement = Announcement::find($id);
        if(!$announcement){
            return response()->json([
                'type' => 'error',
                'message' => 'Theme not found !',
            ], 404);
        }
        $announcement->title = $request->title;
        $announcement->url = $request->url;
        $announcement->announcement = $request->announcement;
        // $announcement->start_date = $request->start_date;
        // $announcement->end_date = $request->end_date;
        $announcement->status = $request->status;
        if ($announcement->save()) {
            return response()->json([
                'type' => 'success',
                'message' => 'Announcement updated successfully.',
            ], 200);
        }
    }

    public function delete($id){
        $announcement =Announcement::find($id);
        if($announcement){
            $announcement->delete();
            return json_encode(['success' => 'Announcement deleted successfully.']);
        }else{
            return json_encode(['error' => 'Announcement not found.']);
        }
    }
}