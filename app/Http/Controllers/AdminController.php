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
        // Enforce the view-admin-dashboard Gate
        Gate::authorize('view-admin-dashboard');
        
        return view('admin');
    }
}
