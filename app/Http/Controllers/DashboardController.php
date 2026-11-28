<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $publications = Publication::query();

        if (! $user->isAdmin()) {
            $publications->where('user_id', $user->id);
        }

        $totalPublications = (clone $publications)->count();
        $totalViews = (clone $publications)->sum('views');
        $totalDownloads = (clone $publications)->sum('downloads');
        $recentPublications = (clone $publications)->latest()->take(5)->get();
        $totalUsers = $user->isAdmin() ? User::count() : null;

        return view('dashboard', compact(
            'totalPublications',
            'totalViews',
            'totalDownloads',
            'recentPublications',
            'totalUsers'
        ));
    }
}
