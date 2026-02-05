<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Helper;
use App\Models\Json;
use Illuminate\Support\Facades\Artisan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class JsonController extends Controller
{

    public function __construct()
    {
        $this->middleware(function ($request, $next) {

            $this->user = Auth::user();

            if (!$this->user || Helper::hasRight('json.view') == false) {
                session()->flash('error', 'You can not access! Login first.');
                return redirect()->route('admin');
            }
            return $next($request);
        });
    }



    public function index()
    {
        $json = Json::all();
        return view('backend.pages.json.index', compact('json'));
    }



    public function getList(Request $request)
    {
        $data = Json::orderBy('id', 'DESC')->get();

        return DataTables::of($data)
            ->editColumn('file', function ($row) {
                // Show only filename (not full path)
                return basename($row->file_name);
            })
            ->editColumn('updated', function ($row) {
                return $row->updated_at->format('h:i A d M Y');
            })
            ->editColumn('is_running', function ($row) {
                $html = '';
                if ($row->is_running == 1) {
                    $html .= '<i class="fa fa-check-circle text-success" aria-hidden="true"></i> <span class="text-success">Running</span>';
                } else {
                    $html .= '';
                }
                return $html;
            })
            ->addColumn('action', function ($row) {
                $btn = '';
                if (Helper::hasRight('json.edit')) {
                    $btn .= '<div data-id="' . $row->id . '" 
                            class="btn btn-sm btn-primary runCommand" 
                            title="Json to Database">
                            Run
                         </div>';
                }
                if (Helper::hasRight('json.delete')) {
                    $btn = $btn . '<a class="delete_btn btn btn-sm btn-danger mx-1" data-id="' . $row->id . '" href=""><i class="fa fa-trash" aria-hidden="true"></i></a>';
                }
                return $btn;
            })
            ->rawColumns(['action', 'is_running', 'updated'])
            ->make(true);
    }


    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255|unique:jsons,title',
            'jsonfile' => 'required|file|mimetypes:application/json,text/json,text/plain|max:9048',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }
        try {
            $json = new Json();
            $json->title = $request->title;
            $json->status = 1;

            if ($request->hasFile('jsonfile')) {
                $file = $request->file('jsonfile');
                $destination = public_path('assets/files/');

                if (!file_exists($destination)) {
                    mkdir($destination, 0777, true);
                }

                $filename2 = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . '.' . $file->getClientOriginalExtension();
                $json->file_name = $filename2;


                $filename = 'bible_' . time() . uniqid() . '.json';
                $file->move($destination, $filename);


                $content = file_get_contents($destination . $filename);
                json_decode($content);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    if (file_exists($destination . $filename)) {
                        unlink($destination . $filename);
                    }
                    throw new \Exception('Invalid JSON format in uploaded file.');
                }

                $json->file = $filename;
            }

            $json->save();

            return response()->json([
                'type' => 'success',
                'message' => 'Json uploaded successfully!',
            ], 200);
        } catch (\Throwable $e) {
            // ✅ Log the actual error for debugging
            Log::error('JSON Upload Error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            // ✅ Return an AJAX-friendly error response
            return response()->json([
                'type' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function edit($id)
    {
        $json = Json::find($id);
        return view('backend.pages.json.edit', compact('json'));
    }

    public function update(Request $request, $id)
    {
        $validator = $request->validate([
            'title' => 'required',
            'details' => 'required',
        ]);
        $json = Json::find($id);
        if (!$json) {
            return response()->json([
                'type' => 'error',
                'message' => 'Json not found !',
            ], 404);
        }
        $json->title = $request->title;
        $json->details = $request->details;
        $json->updated_at = Carbon::now();
        if ($json->save()) {
            return response()->json([
                'type' => 'success',
                'message' => 'Json updated successfully.',
            ], 200);
        }
    }
    public function running($id)
    {
        $json = Json::find($id);
        if (!$json) {
            return response()->json([
                'type' => 'error',
                'status' => 0,
                'message' => 'Json not found !',
            ], 200);
        }
        $destination = public_path('assets/files/');
        $originalFile = $json->file;
        if (!file_exists($destination)) {
            mkdir($destination, 0777, true);
        }
        $originalFileName = basename($originalFile);
        $originalPath = $destination . $originalFileName;
        if (file_exists($originalPath)) {
            $biblePath = $destination . 'bible.json';
            if (file_exists($biblePath)) {
                unlink($biblePath);
            }
            $newFileName = 'bible.json';
            $newFilePath = $destination . $newFileName;
            copy($originalPath, $newFilePath);
        } else {
            return response()->json([
                'type' => 'error',
                'status' => 0,
                'message' => 'Original file not found!',
            ], 200);
        }

        Artisan::call('bible:update');
        $output = Artisan::output();
        if ($output == 1) {
            Json::query()->update(['is_running' => 0]);
            $json->updated_at = Carbon::now();
            $json->is_running = 1;
            $json->save();
            return response()->json([
                'status' => 1,
                'type' => 'success',
                'output' => $output,
                'message' => 'Json uploaded successfully.',
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'type' => 'error',
                'output' => $output,
                'message' => 'Something went wrong.',
            ], 200);
        }
    }

    public function delete($id)
    {
        $json = Json::find($id);

        if ($json) {
            // Build the full file path
            $filePath = public_path('assets/files/' . $json->file);

            // ✅ Check and delete the file if it exists
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            // Delete DB record
            $json->delete();

            return response()->json(['success' => 'Json deleted successfully.']);
        } else {
            return response()->json(['error' => 'Json not found.']);
        }
    }
}
