<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        $stats = [
            'total_users'    => User::count(),
            'active_users'   => User::active()->count(),
            'new_this_month' => User::whereMonth('created_at', now()->month)->count(),
        ];

        return view('pages.dashboard.index', compact('stats'));
    }
}
