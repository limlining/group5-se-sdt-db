<?php

namespace App\Http\Controllers;

use App\Services\AessDataStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class ChildCommunicationController extends Controller
{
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

    public function index()
    {
        $user = Auth::user();
<<<<<<< Updated upstream
        $child = AessDataStore::getActiveChild((int) $user->user_id);
=======

        $child = DB::table('children')
            ->where('user_id', $user->user_id)
            ->orderByDesc('child_id')
            ->first();
>>>>>>> Stashed changes

        if (!$child) {
            return redirect()
                ->route('parent.child-profile.create')
                ->withErrors([
                    'general' => 'Please create your child profile first.',
                ]);
        }

        $favouriteItem = $child->favourite_item ?? 'Apple';
        $commLevel = $this->normalizeLevel($child->communication_level ?? 'Single Words');
<<<<<<< Updated upstream

        $favMap = [
            'Apple' => 'apple',
            'Puzzle' => 'puzzle',
            'Pets' => 'pet',
            'Cars' => 'car',
        ];

        $customization = AessDataStore::getChildCustomization((int) $user->user_id);

        // Always keep avatar automatically synchronized with Child Profile favourite_item
        $customization['avatar'] = $favMap[$favouriteItem] ?? ($customization['avatar'] ?? 'apple');

        // Load per-card parent voice recordings (shared 100% with /parent/record-voice)
        $rawCardVoices = AessDataStore::getCardVoices((int) $user->user_id);
        $cardVoices = [];
        foreach ($rawCardVoices as $key => $path) {
            if ($path && file_exists(public_path($path))) {
                $cardVoices[$key] = asset($path);
            }
        }

=======

        $favMap = [
            'Apple' => 'apple',
            'Puzzle' => 'puzzle',
            'Pets' => 'pet',
            'Cars' => 'car',
        ];

        $customization = AessDataStore::getChildCustomization((int) $user->user_id);

        // If user hasn't manually customized avatar in Settings yet, follow Child Profile favourite_item
        if (!AessDataStore::hasChildCustomization((int) $user->user_id)) {
            $customization['avatar'] = $favMap[$favouriteItem] ?? 'apple';
        }

        // Load per-card parent voice recordings
        $rawCardVoices = AessDataStore::getCardVoices((int) $user->user_id);
        $cardVoices = [];
        foreach ($rawCardVoices as $key => $path) {
            if ($path && file_exists(public_path($path))) {
                $cardVoices[$key] = asset($path);
            }
        }

        // Load fallback level voice recordings from existing parent_voice_records table
        $recordings = DB::table('parent_voice_records')
            ->where('user_id', $user->user_id)
            ->orderByDesc('created_at')
            ->get();

        $voiceByType = [];
        foreach ($recordings as $rec) {
            if (!isset($voiceByType[$rec->voice_type])) {
                $voiceByType[$rec->voice_type] = asset($rec->file_path);
            }
        }

>>>>>>> Stashed changes
        return view('child.communication', [
            'child' => $child,
            'childName' => $child->child_name ?? ($user->full_name ?? 'Child'),
            'favouriteItem' => $favouriteItem,
            'commLevel' => $commLevel,
            'customization' => $customization,
            'cardVoices' => $cardVoices,
<<<<<<< Updated upstream
=======
            'voiceByType' => $voiceByType,
>>>>>>> Stashed changes
        ]);
    }

    public function log(Request $request)
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:50'],
            'label' => ['required', 'string', 'max:120'],
        ]);

        $user = Auth::user();
<<<<<<< Updated upstream
        $child = AessDataStore::getActiveChild((int) $user->user_id);
=======
        $child = DB::table('children')
            ->where('user_id', $user->user_id)
            ->orderByDesc('child_id')
            ->first(['child_id']);
>>>>>>> Stashed changes

        AessDataStore::appendCommunicationLog(
            (int) $user->user_id,
            $child->child_id ?? null,
            $validated['category'],
            $validated['label']
        );

        return response()->json(['success' => true]);
    }

    public function saveSettings(Request $request)
    {
        $validated = $request->validate([
            'avatar' => ['required', 'in:apple,puzzle,pet,car'],
            'voice_volume' => ['required', 'integer', 'min:0', 'max:100'],
            'music_volume' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

<<<<<<< Updated upstream
        $userId = (int) Auth::id();

        AessDataStore::saveChildCustomization($userId, [
=======
        AessDataStore::saveChildCustomization((int) Auth::id(), [
>>>>>>> Stashed changes
            'avatar' => $validated['avatar'],
            'voice_volume' => (int) $validated['voice_volume'],
            'music_volume' => (int) $validated['music_volume'],
        ]);

<<<<<<< Updated upstream
        // Also sync favourite_item on the latest child profile so both sides always match
        $reverseFavMap = [
            'apple' => 'Apple',
            'puzzle' => 'Puzzle',
            'pet' => 'Pets',
            'car' => 'Cars',
        ];
        if (isset($reverseFavMap[$validated['avatar']])) {
            $activeChild = AessDataStore::getActiveChild($userId);
            if ($activeChild) {
                DB::table('children')
                    ->where('child_id', $activeChild->child_id)
                    ->update(['favourite_item' => $reverseFavMap[$validated['avatar']]]);
            }
=======
        return response()->json(['success' => true]);
    }

    public function recordCardVoice(Request $request)
    {
        $validated = $request->validate([
            'card_key' => ['required', 'in:happy,sad,angry,scared,tired,excited,play,draw,read,sleep,walk,dance'],
            'media_kind' => ['nullable', 'in:audio,video'],
            'audio' => ['required', 'file', 'max:51200'],
        ]);

        $user = Auth::user();
        $userId = (int) $user->user_id;
        $mediaKind = $validated['media_kind'] ?? 'audio';

        $audio = $request->file('audio');
        $extension = strtolower($audio->getClientOriginalExtension() ?: 'webm');
        $allowedExt = ['webm', 'ogg', 'mp4', 'm4a', 'mp3', 'wav', 'mkv', 'mov'];
        if (!in_array($extension, $allowedExt, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Unsupported recording format (' . $extension . ').',
            ], 422);
        }

        $prefix = $mediaKind === 'video' ? 'vid-card-' : 'card-';
        $fileName = $prefix . $validated['card_key'] . '-' . Str::random(20) . '.' . $extension;

        $uploadDirectory = public_path('uploads/parent-voices');
        if (!file_exists($uploadDirectory)) {
            mkdir($uploadDirectory, 0755, true);
        }

        $audio->move($uploadDirectory, $fileName);
        $filePath = 'uploads/parent-voices/' . $fileName;

        // Persist per-card voice/video mapping in MySQL
        AessDataStore::saveCardVoice($userId, $validated['card_key'], $filePath);

        // Also log into existing parent_voice_records table cleanly
        try {
            $child = DB::table('children')
                ->where('user_id', $userId)
                ->orderByDesc('child_id')
                ->first(['communication_level']);

            $level = $this->normalizeLevel($child->communication_level ?? 'Single Words');
            $enumVoiceType = $level === 'Single Words' ? 'Single Word' : $level;

            DB::table('parent_voice_records')->insert([
                'user_id' => $userId,
                'voice_type' => $enumVoiceType,
                'file_name' => $fileName,
                'file_path' => $filePath,
            ]);
        } catch (Throwable $e) {
            report($e);
>>>>>>> Stashed changes
        }

        return response()->json([
            'success' => true,
<<<<<<< Updated upstream
            'favourite_item' => $reverseFavMap[$validated['avatar']] ?? 'Apple',
        ]);
    }

    public function recordCardVoice(Request $request)
    {
        $validated = $request->validate([
            'card_key' => ['required', 'in:happy,sad,angry,scared,tired,excited,play,draw,read,sleep,walk,dance'],
            'media_kind' => ['nullable', 'in:audio,video'],
            'audio' => ['required', 'file', 'max:51200'],
        ]);

        $user = Auth::user();
        $userId = (int) $user->user_id;
        $mediaKind = $validated['media_kind'] ?? 'audio';

        $audio = $request->file('audio');
        $extension = strtolower($audio->getClientOriginalExtension() ?: 'webm');
        $allowedExt = ['webm', 'ogg', 'mp4', 'm4a', 'mp3', 'wav', 'mkv', 'mov'];
        if (!in_array($extension, $allowedExt, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Unsupported recording format (' . $extension . ').',
            ], 422);
        }

        $prefix = $mediaKind === 'video' ? 'vid-card-' : 'card-';
        $fileName = $prefix . $validated['card_key'] . '-' . Str::random(20) . '.' . $extension;

        $uploadDirectory = public_path('uploads/parent-voices');
        if (!file_exists($uploadDirectory)) {
            mkdir($uploadDirectory, 0755, true);
        }

        $audio->move($uploadDirectory, $fileName);
        $filePath = 'uploads/parent-voices/' . $fileName;

        // Persist per-card voice/video mapping in MySQL
        AessDataStore::saveCardVoice($userId, $validated['card_key'], $filePath);

        // Also log into existing parent_voice_records table cleanly
        try {
            $child = AessDataStore::getActiveChild($userId);

            $level = $this->normalizeLevel($child->communication_level ?? 'Single Words');
            $enumVoiceType = $level === 'Single Words' ? 'Single Word' : $level;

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
            'card_key' => $validated['card_key'],
            'media_kind' => $mediaKind,
            'url' => asset($filePath),
            'message' => $mediaKind === 'video'
                ? 'Parent video & voice saved for this card.'
                : 'Parent voice saved for this card.',
        ]);
    }

=======
            'card_key' => $validated['card_key'],
            'media_kind' => $mediaKind,
            'url' => asset($filePath),
            'message' => $mediaKind === 'video'
                ? 'Parent video & voice saved for this card.'
                : 'Parent voice saved for this card.',
        ]);
    }

>>>>>>> Stashed changes
    public function deleteCardVoice(Request $request)
    {
        $validated = $request->validate([
            'card_key' => ['required', 'in:happy,sad,angry,scared,tired,excited,play,draw,read,sleep,walk,dance'],
        ]);

        AessDataStore::deleteCardVoice((int) Auth::id(), $validated['card_key']);

        return response()->json(['success' => true]);
    }
}
