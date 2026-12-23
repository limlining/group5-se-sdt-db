<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RecordVoiceController extends Controller
{
    // Display Record Parent Voice page
    public function index()
    {
        $userId = Auth::id();

        $recordings = DB::table('parent_voice_records')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('parent.record-voice', compact('recordings'));
    }

    // Upload and save parent voice or video recording
    public function upload(Request $request)
    {
        $request->validate([
            'voice_type' => [
                'required',
                'in:Non-verbal,Single Word,Short Phrases'
            ],
            'media_kind' => [
                'nullable',
                'in:audio,video'
            ],
            'audio' => [
                'required',
                'file',
                'max:51200',
            ],
        ]);

        $userId = Auth::id();

        $audio = $request->file('audio');
        $mediaKind = $request->input('media_kind', 'audio');

        $extension = strtolower($audio->getClientOriginalExtension() ?: 'webm');
        $allowedExt = ['webm', 'ogg', 'mp4', 'm4a', 'mp3', 'wav', 'mkv', 'mov'];
        if (!in_array($extension, $allowedExt, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Unsupported recording format (' . $extension . '). Please record again.',
            ], 422);
        }

        $prefix = $mediaKind === 'video' ? 'vid-' : 'aud-';
        $fileName = $prefix . Str::random(28) . '.' . $extension;

        $uploadDirectory = public_path('uploads/parent-voices');

        if (!file_exists($uploadDirectory)) {
            mkdir($uploadDirectory, 0755, true);
        }

        $audio->move($uploadDirectory, $fileName);

        $filePath = 'uploads/parent-voices/' . $fileName;

        DB::table('parent_voice_records')->insert([
            'user_id' => $userId,
            'voice_type' => $request->voice_type,
            'file_name' => $fileName,
            'file_path' => $filePath,
        ]);

        return response()->json([
            'success' => true,
            'file_path' => asset($filePath),
            'media_kind' => $mediaKind,
            'message' => $mediaKind === 'video'
                ? 'Video & voice recording has been saved successfully.'
                : 'Voice has been saved successfully.',
        ]);
    }
}
