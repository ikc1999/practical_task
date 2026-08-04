<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
/**
 * Handles administrative actions and dashboard views.
 */
class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     *
     * Authorizes access via the 'view-admin-dashboard' Gate.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        Gate::authorize('view-admin-dashboard');
        
        $totalQueries = \App\Models\AiQuery::count();
        $blockedQueries = \App\Models\AiQuery::where('was_blocked', true)->count();
        $recentBlocked = \App\Models\AiQuery::with('user')
                            ->where('was_blocked', true)
                            ->orderBy('created_at', 'desc')
                            ->take(5)
                            ->get();

        // Calculate cost based on an estimated $0.005 per query for simplicity
        $totalCost = number_format($totalQueries * 0.005, 2);

        return view('admin', compact('totalQueries', 'blockedQueries', 'recentBlocked', 'totalCost'));
    }
}
