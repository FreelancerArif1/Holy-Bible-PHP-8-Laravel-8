<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Previlege;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Helper;
use App\Models\Json;
use Illuminate\Support\Facades\Artisan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class PrevilegeController extends Controller
{

    public function __construct()
    {
        $this->middleware(function ($request, $next) {

            $this->user = Auth::user();

            if (!$this->user || Helper::hasRight('previlege.view') == false) {
                session()->flash('error', 'You can not access! Login first.');
                return redirect()->route('admin');
            }
            return $next($request);
        });
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $prevelige = Previlege::all();
        return view('backend.pages.previlege.index', compact('prevelige'));
    }
    public function getList(Request $request)
    {
        $data = Previlege::orderBy('id', 'DESC')->get();

        return DataTables::of($data)

            ->editColumn('updated', function ($row) {
                return $row->updated_at->format('h:i A d M Y');
            })

            ->addColumn('action', function ($row) {
                $btn = '';
                if (Helper::hasRight('previlege.edit')) {
                    $btn = $btn . '<a data-id="' . $row->id . '" class="edit_btn btn btn-sm btn-primary "><i class="fa-solid fa-pencil"></i></a>';
                }
                // if (Helper::hasRight('class.delete')) {
                //     $btn = $btn . '<a class="delete_btn btn btn-sm btn-danger mx-1" data-id="' . $row->id . '" href=""><i class="fa fa-trash" aria-hidden="true"></i></a>';
                // }
                return $btn;
            })

            ->rawColumns(['action', 'updated'])
            ->make(true);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request) {}

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string|max:50',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }
        $previlege = new Previlege();
        $previlege->password = Hash::make($request->password);;
        $previlege->show_password = $request->password;

        if ($previlege->save()) {
            return response()->json([
                'status' => 1,
                'message' => 'Passwored set successfully.',
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong, please try again.',
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Previlege  $Previlege
     * @return \Illuminate\Http\Response
     */
    public function show(Previlege $Previlege)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Previlege  $Previlege
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $previlege = Previlege::findOrFail($id);
        return view('backend.pages.previlege.edit', compact('previlege'));
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Previlege  $Previlege
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Previlege $Previlege)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }
        $previlege =  Previlege::find($request->id);
        $previlege->password = Hash::make($request->password);;
        $previlege->show_password = $request->password;

        if ($previlege->update()) {
            return response()->json([
                'status' => 1,
                'message' => 'Passwored updated successfully.',
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong, please try again.',
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Previlege  $Previlege
     * @return \Illuminate\Http\Response
     */
    public function destroy(Previlege $Previlege)
    {
        //
    }
}
