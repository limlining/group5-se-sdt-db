<?php

namespace App\Http\Controllers;

use App\Services\AessDataStore;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ParentDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $userId = (int) $user->user_id;

        $children = AessDataStore::getChildrenForUser($userId);
        $child = AessDataStore::getActiveChild($userId);

        $parentProfile = DB::table('parent_profiles')
            ->where('user_id', $userId)
            ->value('profile_data');

        $hasParentProfile = !empty($parentProfile);

        return view('parent.dashboard', [
            'userName' => $user->full_name ?? 'Parent',
            'child' => $child,
            'children' => $children,
            'hasParentProfile' => $hasParentProfile,
        ]);
    }
}
