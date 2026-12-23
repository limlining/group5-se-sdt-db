<?php

namespace App\Http\Controllers;

use App\Services\AessDataStore;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ParentHomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $userId = (int) $user->user_id;

        $profileStatus = DB::table('users')
            ->where('user_id', $userId)
            ->value('profile_setup_completed');

        $parentModeLink = ($profileStatus == 1)
            ? '/parent/dashboard'
            : '/parent/child-profile';

        $children = AessDataStore::getChildrenForUser($userId);
        $child = AessDataStore::getActiveChild($userId);

        return view('parent.home', [
            'userName' => $user->full_name ?? 'Parent',
            'parentModeLink' => $parentModeLink,
            'child' => $child,
            'children' => $children,
        ]);
    }
}
