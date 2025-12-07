<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Discussion;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil diskusi aktif dan relasi user + komentar
        $discussions = Discussion::with(['user', 'comments'])
            ->where('status', 1)
            ->latest()
            ->paginate(6);

        // Ambil 3 diskusi terbaru
        $latestDiscussions = Discussion::with('user')
            ->where('status', 1)
            ->latest()
            ->take(3)
            ->get();

        // Statistik dummy
        $adminDashboardData = [
            'totalUsers' => 15,
            'totalDiscussions' => Discussion::count(),
            'pendingReports' => 2
        ];

        return view('dashboard.index', compact(
            'discussions',
            'latestDiscussions',
            'adminDashboardData'
        ));
    }
}