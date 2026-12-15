<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChildCommunicationController extends Controller
{
    public function index()
    {
        $child = DB::table('child')
            ->where('childID', 1)
            ->first();

        if (!$child) {
            abort(404, 'Child profile not found.');
        }

        $items = DB::table('communicationitem')
            ->orderBy('itemID')
            ->get();

        $voiceClips = DB::table('voiceclip')
            ->where('childID', $child->childID)
            ->get()
            ->keyBy('itemID');

        return view('child.communication', compact(
            'child',
            'items',
            'voiceClips'
        ));
    }

    public function log(Request $request)
    {
        $request->validate([
            'itemID' => 'required|integer|exists:communicationitem,itemID',
        ]);

        DB::table('communicationlog')->insert([
            'childID' => 1,
            'itemID' => $request->itemID,
        ]);

        return response()->json([
            'success' => true,
        ]);
    }
}