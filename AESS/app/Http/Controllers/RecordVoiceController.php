<?php

namespace App\Http\Controllers;

use App\Services\AessDataStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class RecordVoiceController extends Controller
{
    public const VALID_CARD_KEYS = [
        'happy', 'sad', 'angry', 'scared', 'tired', 'excited',
        'play', 'draw', 'read', 'sleep', 'walk', 'dance',
    ];

    public static function communicationItems(): array
    {
        return [
            ['key' => 'happy', 'board' => 'feel', 'emoji' => '😊', 'word' => 'Happy', 'phrase' => 'I feel happy'],
            ['key' => 'sad', 'board' => 'feel', 'emoji' => '😢', 'word' => 'Sad', 'phrase' => 'I feel sad'],
            ['key' => 'angry', 'board' => 'feel', 'emoji' => '😠', 'word' => 'Angry', 'phrase' => 'I feel angry'],
            ['key' => 'scared', 'board' => 'feel', 'emoji' => '😨', 'word' => 'Scared', 'phrase' => 'I feel scared'],
            ['key' => 'tired', 'board' => 'feel', 'emoji' => '😴', 'word' => 'Tired', 'phrase' => 'I feel tired'],
            ['key' => 'excited', 'board' => 'feel', 'emoji' => '🤩', 'word' => 'Excited', 'phrase' => 'I feel excited'],
            ['key' => 'play', 'board' => 'want', 'emoji' => '⚽', 'word' => 'Play', 'phrase' => 'I want to play'],
            ['key' => 'draw', 'board' => 'want', 'emoji' => '🖍️', 'word' => 'Draw', 'phrase' => 'I want to draw'],
            ['key' => 'read', 'board' => 'want', 'emoji' => '📚', 'word' => 'Read', 'phrase' => 'I want to read'],
            ['key' => 'sleep', 'board' => 'want', 'emoji' => '😴', 'word' => 'Sleep', 'phrase' => 'I want to sleep'],
            ['key' => 'walk', 'board' => 'want', 'emoji' => '🚶', 'word' => 'Walk', 'phrase' => 'I want to walk'],
            ['key' => 'dance', 'board' => 'want', 'emoji' => '💃', 'word' => 'Dance', 'phrase' => 'I want to dance'],
        ];
    }

    private function normalizeLevel(?string $raw): string
    {
        $val = strtolower(trim((string) $raw));
        if (str_contains($val, 'non')) {
            return 'Non-verbal';
        }
        if (str_contains($val, 'phrase') || str_contains($val, 'phare')) {
            return 'Short Phrases';
        }
        return 'Single Words';
    }

    // Display Record Parent Voice page (100% synced with Child Communication Board)
    public function index()
    {
        $userId = (int) Auth::id();

        $child = DB::table('children')
            ->where('user_id', $userId)
            ->orderByDesc('child_id')
            ->first();

        $commLevel = $this->normalizeLevel($child->communication_level ?? 'Single Words');

        $rawCardVoices = AessDataStore::getCardVoices($userId);
        $cardVoices = [];
        foreach ($rawCardVoices as $key => $path) {
            if ($path && file_exists(public_path($path))) {
                $cardVoices[$key] = [
                    'url' => asset($path),
                    'file_path' => $path,
                    'is_video' => str_contains(basename($path), 'vid-'),
                ];
            }
        }

        $recordings = DB::table('parent_voice_records')
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->get();

        return view('parent.record-voice', [
            'child' => $child,
            'commLevel' => $commLevel,
            'items' => self::communicationItems(),
            'cardVoices' => $cardVoices,
            'recordings' => $recordings,
        ]);
    }

<<<<<<< Updated upstream
    // Upload and save parent voice/video recording (synced directly to child_card_voices)
    public function upload(Request $request)
    {
        $request->validate([
            'card_key' => ['required', 'in:' . implode(',', self::VALID_CARD_KEYS)],
            'voice_type' => ['nullable', 'in:Non-verbal,Single Word,Short Phrases'],
            'media_kind' => ['nullable', 'in:audio,video'],
            'audio' => ['required', 'file', 'max:51200'],
=======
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
>>>>>>> Stashed changes
        ]);

        $userId = (int) Auth::id();
        $cardKey = $request->input('card_key');
        $mediaKind = $request->input('media_kind', 'audio');

        $audio = $request->file('audio');
<<<<<<< Updated upstream
        $extension = strtolower($audio->getClientOriginalExtension() ?: 'webm');
        $allowedExt = ['webm', 'ogg', 'mp4', 'm4a', 'mp3', 'wav', 'mkv', 'mov'];
        if (!in_array($extension, $allowedExt, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Unsupported recording format (' . $extension . '). Please record again.',
            ], 422);
        }

        $prefix = $mediaKind === 'video' ? 'vid-card-' : 'card-';
        $fileName = $prefix . $cardKey . '-' . Str::random(20) . '.' . $extension;
=======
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
>>>>>>> Stashed changes

        $uploadDirectory = public_path('uploads/parent-voices');
        if (!file_exists($uploadDirectory)) {
            mkdir($uploadDirectory, 0755, true);
        }

        $audio->move($uploadDirectory, $fileName);
        $filePath = 'uploads/parent-voices/' . $fileName;

        // 1. Save into child_card_voices so Child Communication Board immediately plays this parent voice
        AessDataStore::saveCardVoice($userId, $cardKey, $filePath);

        // 2. Also log into parent_voice_records for history
        try {
            $child = DB::table('children')
                ->where('user_id', $userId)
                ->orderByDesc('child_id')
                ->first(['communication_level']);

            $level = $this->normalizeLevel($child->communication_level ?? 'Single Words');
            $enumVoiceType = $request->input('voice_type')
                ?: ($level === 'Single Words' ? 'Single Word' : $level);

            DB::table('parent_voice_records')->insert([
                'user_id' => $userId,
                'voice_type' => $enumVoiceType,
                'file_name' => $fileName,
                'file_path' => $filePath,
            ]);
        } catch (Throwable $e) {
            report($e);
        }

        return response()->json([
            'success' => true,
<<<<<<< Updated upstream
            'card_key' => $cardKey,
            'file_path' => asset($filePath),
            'media_kind' => $mediaKind,
            'message' => $mediaKind === 'video'
                ? 'Video & voice saved and synced to Child Mode.'
                : 'Parent voice saved and synced to Child Mode.',
        ]);
    }

    // Delete a saved card voice so that card reverts back to default System TTS voice
    public function deleteCardVoice(Request $request)
    {
        $validated = $request->validate([
            'card_key' => ['required', 'in:' . implode(',', self::VALID_CARD_KEYS)],
        ]);

        AessDataStore::deleteCardVoice((int) Auth::id(), $validated['card_key']);

        return response()->json([
            'success' => true,
            'card_key' => $validated['card_key'],
            'message' => 'Removed custom voice. Child Mode will now use default System voice for this item.',
=======
            'file_path' => asset($filePath),
            'media_kind' => $mediaKind,
            'message' => $mediaKind === 'video'
                ? 'Video & voice recording has been saved successfully.'
                : 'Voice has been saved successfully.',
>>>>>>> Stashed changes
        ]);
    }
}
