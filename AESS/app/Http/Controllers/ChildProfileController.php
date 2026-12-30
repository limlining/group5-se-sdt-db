<?php

namespace App\Http\Controllers;

use App\Services\AessDataStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class ChildProfileController extends Controller
{
<<<<<<< Updated upstream
    // Display Child Profile Page (supports Add New Child + Edit Selected Child cleanly)
    public function create(Request $request)
    {
        $userId = (int) Auth::id();
        $children = AessDataStore::getChildrenForUser($userId);
        $activeChild = AessDataStore::getActiveChild($userId);

        $isNewMode = $request->query('mode') === 'new' || empty($children);
        $editingChild = null;

        if (!$isNewMode) {
            $requestedId = (int) $request->query('child_id', 0);
            if ($requestedId > 0) {
                $found = AessDataStore::setActiveChild($userId, $requestedId);
                if ($found) {
                    $editingChild = $found;
                    $activeChild = $found;
                }
            }
            if (!$editingChild) {
                $editingChild = $activeChild;
            }
        }

        return view('parent.childprofile', [
            'children' => $children,
            'activeChild' => $activeChild,
            'editingChild' => $editingChild,
            'isNewMode' => $isNewMode,
            'child_id' => $editingChild->child_id ?? null,
            'child_name' => $editingChild->child_name ?? '',
            'birthday' => $editingChild->date_of_birth ?? '',
            'mykad' => $editingChild->mykad ?? '',
            'favourite_item' => $editingChild->favourite_item ?? '',
            'communication_level' => $editingChild->communication_level ?? '',
            'existing_photo' => $editingChild->photo ?? '',
            'age' => '',
        ]);
    }

    // Save Child Profile (INSERT when adding new child; UPDATE when editing existing child)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'child_id' => ['nullable', 'integer'],
            'child_name' => ['required', 'string', 'max:255'],
            'birthday' => ['required', 'date', 'before_or_equal:today'],
            'mykad' => ['nullable', 'regex:/^\d{12}$/'],
            'favourite_item' => [
                'required',
                'in:Apple,Puzzle,Pets,Cars',
            ],
            'communication_level' => [
                'required',
                'in:Non-verbal,Single Words,Short Phrases',
            ],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ], [
            'child_name.required' => 'Please fill in all required fields.',
            'birthday.required' => 'Please fill in all required fields.',
            'birthday.before_or_equal' => 'Please enter a valid date of birth.',
            'mykad.regex' => 'MyKad / IC must be exactly 12 digits (numbers only, no dashes).',
            'favourite_item.required' => 'Please fill in all required fields.',
            'communication_level.required' => 'Please fill in all required fields.',
            'photo.image' => 'Only JPG, PNG and WEBP images are allowed.',
            'photo.mimes' => 'Only JPG, PNG and WEBP images are allowed.',
            'photo.max' => 'Photo must not exceed 5MB.',
=======
    public function create()
    {
        $user = Auth::user();

        $child = DB::table('children')
            ->where('user_id', $user->user_id)
            ->orderByDesc('child_id')
            ->first();

        return view('parent.childprofile', [
            'child_name' => $child->child_name ?? '',
            'birthday' => $child->date_of_birth ?? '',
            'mykad' => $child->mykad ?? '',
            'favourite_item' => $child->favourite_item ?? '',
            'communication_level' => $child->communication_level ?? '',
            'photo' => $child->photo ?? null,
            'isEditing' => (bool) $child,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'child_name' => ['required', 'string', 'max:100'],
            'birthday' => ['required', 'date', 'before_or_equal:today'],
            'mykad' => ['nullable', 'string', 'max:20'],
            'favourite_item' => ['required', 'in:Apple,Puzzle,Pets,Cars'],
            'communication_level' => ['required', 'in:Non-verbal,Single Words,Short Phrases'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
>>>>>>> Stashed changes
        ]);

        $user = Auth::user();
<<<<<<< Updated upstream
        $userId = (int) $user->user_id;
        $editChildId = (int) $request->input('child_id', 0);

        $existingChild = null;
        if ($editChildId > 0) {
            $existingChild = DB::table('children')
                ->where('child_id', $editChildId)
                ->where('user_id', $userId)
                ->first();
        }

        $photoPath = $existingChild->photo ?? null;
=======
        $existing = DB::table('children')
            ->where('user_id', $user->user_id)
            ->orderByDesc('child_id')
            ->first();

        $photoPath = $existing->photo ?? null;
>>>>>>> Stashed changes

        if ($request->hasFile('photo')) {
<<<<<<< Updated upstream
            $photo = $request->file('photo');
            $extension = $photo->extension();
            $filename = Str::random(32) . '.' . $extension;
            $uploadDir = public_path('assets/uploads');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $photo->move($uploadDir, $filename);
            $photoPath = 'assets/uploads/' . $filename;
        }

        try {
            $savedChildId = DB::transaction(function () use ($request, $userId, $photoPath, $existingChild) {
                if ($existingChild) {
                    DB::table('children')
                        ->where('child_id', $existingChild->child_id)
                        ->where('user_id', $userId)
                        ->update([
                            'child_name' => trim($request->child_name),
                            'date_of_birth' => $request->birthday,
                            'mykad' => $request->mykad ?: null,
                            'photo' => $photoPath,
                            'favourite_item' => $request->favourite_item,
                            'communication_level' => $request->communication_level,
                        ]);
                    $id = (int) $existingChild->child_id;
                } else {
                    $id = (int) DB::table('children')->insertGetId([
                        'user_id' => $userId,
                        'child_name' => trim($request->child_name),
                        'date_of_birth' => $request->birthday,
                        'mykad' => $request->mykad ?: null,
                        'photo' => $photoPath,
                        'favourite_item' => $request->favourite_item,
                        'communication_level' => $request->communication_level,
                    ]);
=======
            $file = $request->file('photo');
            $fileName = Str::random(32) . '.' . strtolower($file->getClientOriginalExtension());
            $directory = public_path('assets/uploads');

            if (!is_dir($directory)) {
                mkdir($directory, 0755, true);
            }

            $file->move($directory, $fileName);
            $photoPath = 'assets/uploads/' . $fileName;
        }

        try {
            DB::transaction(function () use ($validated, $user, $existing, $photoPath) {
                $values = [
                    'child_name' => trim($validated['child_name']),
                    'date_of_birth' => $validated['birthday'],
                    'mykad' => $validated['mykad'] ?: null,
                    'photo' => $photoPath,
                    'favourite_item' => $validated['favourite_item'],
                    'communication_level' => $validated['communication_level'],
                ];

                if ($existing) {
                    DB::table('children')
                        ->where('child_id', $existing->child_id)
                        ->where('user_id', $user->user_id)
                        ->update($values);
                } else {
                    $values['user_id'] = $user->user_id;
                    $values['created_at'] = now();
                    DB::table('children')->insert($values);
>>>>>>> Stashed changes
                }

                DB::table('users')
<<<<<<< Updated upstream
                    ->where('user_id', $userId)
                    ->update(['profile_setup_completed' => 1]);

                return $id;
            });

            // Make this saved child the active child & sync Child Mode avatar automatically
            AessDataStore::setActiveChild($userId, $savedChildId);

            $msg = $existingChild
                ? "Updated {$request->child_name}'s profile! Child Mode avatar & communication level synced."
                : "New child '{$request->child_name}' added and set as active child!";

            return redirect()
                ->route('parent.child-profile.create', ['child_id' => $savedChildId])
                ->with('success', $msg);
        } catch (Throwable $e) {
            report($e);
            return back()
                ->withErrors(['general' => 'Unable to save child profile. Please try again.'])
                ->withInput();
=======
                    ->where('user_id', $user->user_id)
                    ->update(['profile_setup_completed' => 1]);
            });

            return redirect()->route('parent.dashboard')
                ->with('success', 'Child profile saved successfully.');
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors([
                'general' => 'Unable to save the child profile. Please try again.',
            ])->withInput();
>>>>>>> Stashed changes
        }
    }

    // Switch Active Child cleanly across all Parent & Child pages
    public function switchActive(Request $request)
    {
        $validated = $request->validate([
            'child_id' => ['required', 'integer'],
        ]);

        $child = AessDataStore::setActiveChild((int) Auth::id(), (int) $validated['child_id']);
        if (!$child) {
            return back()->withErrors(['child' => 'Selected child profile not found.']);
        }

        return back()->with('success', "Switched active child to {$child->child_name}.");
    }

    // Delete a child profile owned by the logged-in parent
    public function destroy(int $childId)
    {
        $userId = (int) Auth::id();
        $child = DB::table('children')
            ->where('child_id', $childId)
            ->where('user_id', $userId)
            ->first();

        if (!$child) {
            return back()->withErrors(['child' => 'Child profile not found.']);
        }

        DB::table('children')
            ->where('child_id', $childId)
            ->where('user_id', $userId)
            ->delete();

        if ((int) session('active_child_id', 0) === $childId) {
            session()->forget('active_child_id');
        }
        AessDataStore::getActiveChild($userId);

        return redirect()
            ->route('parent.child-profile.create')
            ->with('success', "Child profile '{$child->child_name}' removed.");
    }
}
