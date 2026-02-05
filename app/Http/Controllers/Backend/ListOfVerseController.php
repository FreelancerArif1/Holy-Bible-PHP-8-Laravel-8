<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ListOfVerse;
use App\Models\Verses;
use Illuminate\Support\Facades\Hash;
use DB;;
// use App\Http\Controllers\Backend\Helper;
use Helper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Str;
use Session;
use Carbon\Carbon;


class ListOfVerseController extends Controller
{
    public function index()
    {
        $books = Verses::select('book', 'id')->distinct('book')->orderBy('id', 'asc')->get();
        $languages = Verses::select('lang')->distinct('lang')->get();
        $events = ListOfVerse::where('parent_serial', '>=', 0)->orderBy('parent_serial', 'asc')->orderBy('updated_at', 'desc')->get();
        // $grouped = $events->groupBy('slug')->map(function ($group) {
        //     return $group->sortBy('serial')->values(); // order inside group by serial
        // });

        $nextSerial = ListOfVerse::max('parent_serial') + 1;


        return view('backend.pages.listofverse.index', compact('books', 'languages', 'events', 'nextSerial'));
    }


    public function store(Request $request)
    {
        $validator = $request->validate([
            'title' => 'required|string',
            'language' => 'required',
            'book' => 'required',
            'chapter' => 'required',
            'sub_title' => 'required',
            'verse' => 'required',
            'parent_serial' => 'required',
        ]);

        // $already = ListOfVerse::where('parent_serial',  $request->parent_serial)->first();
        // if ($already) {
        //     return response()->json([
        //         'type' => 'error',
        //         'message' => 'Already exist this serial.',
        //     ], 422);
        // }

        $verse = Verses::where('lang', $request->language)
            ->where('book', 'like', "%{$request->book}%")
            ->where('chapter', $request->chapter)
            ->where('verse', $request->verse)->first();

        if ($verse) {
            $listofverse = new ListOfVerse();
            $listofverse->title = $request->title;
            $listofverse->parent_serial = $request->parent_serial;
            $listofverse->serial = 1;
            $listofverse->slug = (string) Str::uuid();
            $listofverse->lang = $request->language;
            $listofverse->sub_title = $request->sub_title;
            $listofverse->book = $request->book;
            $listofverse->chapter = $request->chapter;
            $listofverse->book_type = $verse->book_type;
            $listofverse->text = $verse->text;
            $listofverse->verse = $request->verse;
            $listofverse->user_id = Auth::user()->id;
            // $listofverse->status = $request->status;
            if ($listofverse->save()) {
                return response()->json([
                    'type' => 'success',
                    'message' => 'Verse listed successfully.',
                ], 200);
            }
        } else {
            return response()->json([
                'type' => 'error',
                'message' => 'Verse not found.',
            ], 404);
        }
    }


    public function edit(Request $request)
    {
        $listofverse = ListOfVerse::where('slug', $request->slug)->first();
        $books = Verses::select('book', 'id', 'lang')->where('lang', $listofverse->lang)->groupBy('book')->orderBy('id', 'asc')->get();
        $ids = $request->ids;
        $array = explode(',', $ids);
        $array = array_map('intval', $array);
        $next = max($array) + 1;

        return view('backend.pages.listofverse.edit', compact('listofverse', 'books', 'ids', 'next'));
    }
    public function editVerse($id)
    {
        $listofverse = ListOfVerse::where('id', $id)->first();
        $chapters = Verses::select('chapter')->where('book', $listofverse->book)->groupBy('chapter')->get();
        $verses = Verses::select('verse')->where('chapter', $listofverse->chapter)->groupBy('verse')->get();

        $books = Verses::select('book', 'id', 'lang')->where('lang', $listofverse->lang)->groupBy('book')->orderBy('id', 'asc')->get();
        return view('backend.pages.listofverse.editverse', compact('listofverse', 'books', 'chapters', 'verses'));
    }
    public function editVerseparent($id)
    {
        $listofverse = ListOfVerse::where('id', $id)->first();
        return view('backend.pages.listofverse.editverseparnt', compact('listofverse'));
    }



    public function new(Request $request)
    {
        $validator = $request->validate([
            'title' => 'required|string',
            'language' => 'required',
            'book' => 'required',
            'chapter' => 'required',
            'sub_title' => 'required',
            'verse' => 'required',
            'serial' => 'required',
        ]);


        // $already = ListOfVerse::where('slug',  $request->slug)->where('serial',  $request->serial)->first();
        // if ($already) {
        //     return response()->json([
        //         'type' => 'error',
        //         'message' => 'Already exist this serial.',
        //     ], 422);
        // }


        $verse = Verses::where('lang', $request->language)
            ->where('book', 'like', "%{$request->book}%")
            ->where('chapter', $request->chapter)
            ->where('verse', $request->verse)->first();

        if ($verse) {
            $slug = ListOfVerse::where('id', $request->listofverse_id)->first();
            $listofverse = new ListOfVerse();
            $listofverse->title = $request->title;
            $listofverse->parent_serial = null;
            $listofverse->serial = $request->serial;
            $listofverse->slug = $slug->slug;
            $listofverse->lang = $request->language;
            $listofverse->sub_title = $request->sub_title;
            $listofverse->book = $request->book;
            $listofverse->chapter = $request->chapter;
            $listofverse->book_type = $verse->book_type;
            $listofverse->text = $verse->text;
            $listofverse->verse = $request->verse;
            $listofverse->user_id = Auth::user()->id;
            // $listofverse->status = $request->status;
            if ($listofverse->save()) {
                return response()->json([
                    'type' => 'success',
                    'message' => 'Verse listed successfully.',
                ], 200);
            }
        } else {
            return response()->json([
                'type' => 'error',
                'message' => 'Verse not found.',
            ], 404);
        }
    }
    public function updateorder(Request $request)
    {
        $request->validate([
            'title'     => 'required',
            'language'  => 'required',
            'book'      => 'required',
            'chapter'   => 'required',
            'sub_title' => 'required',
            'verse'     => 'required',
            'serial'    => 'required|integer',
        ]);

        $verse = Verses::where('lang', $request->language)
            ->where('book', 'like', "%{$request->book}%")
            ->where('chapter', $request->chapter)
            ->where('verse', $request->verse)
            ->first();

        if (!$verse) {
            return response()->json([
                'type'    => 'error',
                'message' => 'Verse not found.',
            ], 404);
        }

        $listofverse = ListOfVerse::findOrFail($request->listofverse_id);
        // $oldSerial = $listofverse->serial;
        // $newSerial = (int) $request->serial;
        // if ($oldSerial != $newSerial) {
        //     if ($newSerial < $oldSerial) {
        //         // Moving UP
        //         ListOfVerse::where('parent_serial', $request->parent_serial)->where('serial', '>=', $newSerial)
        //             ->where('serial', '<', $oldSerial)
        //             ->increment('serial');
        //     } else {
        //         // Moving DOWN
        //         ListOfVerse::where('parent_serial', $request->parent_serial)->where('serial', '<=', $newSerial)
        //             ->where('serial', '>', $oldSerial)
        //             ->decrement('serial');
        //     }
        //     $listofverse->serial = $newSerial;
        // }

        // Update other fields
        $listofverse->serial = (int) $request->serial;
        $listofverse->title     = $request->title;
        $listofverse->slug      = $listofverse->slug; // no change
        $listofverse->lang      = $request->language;
        $listofverse->sub_title = $request->sub_title;
        $listofverse->book      = $request->book;
        $listofverse->chapter   = $request->chapter;
        $listofverse->book_type = $verse->book_type;
        $listofverse->text      = $verse->text;
        $listofverse->verse     = $request->verse;
        $listofverse->updated_at  = Carbon::now();
        if ($listofverse->update()) {
            return response()->json([
                'type'    => 'success',
                'message' => 'Verse updated successfully.',
            ], 200);
        }

        return response()->json([
            'type'    => 'error',
            'message' => 'Failed to update verse.',
        ], 500);
    }

    public function updateorderparent(Request $request)
    {
        $request->validate([
            'parent_serial'    => 'required|integer',
            'listofverse_id'    => 'required|integer',
            'language'    => 'required',

        ]);



        $id = (int) $request->listofverse_id;
        $newSerial = (int) $request->parent_serial;

        // 1️⃣ Update current record to the new serial
        $current = ListOfVerse::findOrFail($id);
        $current->parent_serial = $newSerial;
        $current->title =  $request->title;
        $current->save();

        // 2️⃣ Get all records with parent_serial >= newSerial, excluding the current one
        $rows = ListOfVerse::where('parent_serial', '>=', $newSerial)
            ->where('id', '!=', $id)
            ->where('parent_serial', '>', 0)
            ->orderBy('updated_at', 'desc') // order by parent_serial to maintain sequence
            ->get();

        // 3️⃣ Reassign sequential parent_serials starting from newSerial + 1
        $serial = $newSerial + 1;
        foreach ($rows as $row) {
            $row->parent_serial = $serial;
            $row->save();
            $serial++;
        }

        return response()->json([
            'type'    => 'success',
            'message' => 'Verse updated successfully.',
        ]);
        return response()->json([
            'type'    => 'error',
            'message' => 'Failed to update verse.',
        ], 500);
    }



    public function getVerseForList(Request $request)
    {
        $verses = Verses::where('lang', $request->language)->where('book', $request->book)->where('chapter', $request->chapter)->get();
        $html = '<option value="0" selected disabled>Select Verse</option>';
        foreach ($verses as $verse) {
            //$type = $verse->book_type == 'Old' ? 'Old':'New';

            $html .= '<option value="' . $verse->verse . '">' . $verse->verse . '</option>';
        }
        return response()->json(['html' => $html], 200);
    }

    public function delete($id)
    {
        // 1️⃣ Find the record to delete
        $item = ListOfVerse::find($id);

        if (!$item) {
            return response()->json(['error' => 'Verse not found.']);
        }

        // 2️⃣ Store deleted serial
        $deletedSerial = $item->serial;

        // 3️⃣ Delete the record
        $item->delete();

        // 4️⃣ Reorder all remaining items with higher serial
        $rows = ListOfVerse::where('serial', '>', $deletedSerial)
            ->orderBy('serial', 'asc')
            ->get();

        foreach ($rows as $row) {
            $row->serial = $row->serial - 1;
            $row->save();
        }

        // 5️⃣ Return success response
        return response()->json(['success' => 'Verse deleted and re-ordered successfully.']);
    }


    public function fullDelete($slug)
    {
        // 1️⃣ Find the record to delete
        $item = ListOfVerse::where('slug', $slug)->first();

        if (!$item) {
            return response()->json(['error' => 'Verse not found.'], 404);
        }

        // 2️⃣ Store the deleted serial
        $deletedSerial = $item->parent_serial;

        // 3️⃣ Delete the record
        $item->delete();

        // 4️⃣ Reorder remaining items
        $rows = ListOfVerse::where('parent_serial', '>', $deletedSerial)
            ->orderBy('parent_serial', 'asc')
            ->get();

        foreach ($rows as $row) {
            $row->parent_serial = $row->parent_serial - 1; // shift up by 1
            $row->save();
        }
        return response()->json(['success' => 'List of verse(s) deleted and re-ordered successfully.']);
    }
}
