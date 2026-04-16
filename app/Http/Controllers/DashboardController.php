<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Tool;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $role = $request->user()->role;
        $latestBorrowing = Borrowing::with(['user', 'tool'])
            ->latest('updated_at')
            ->first();

        $latestActivity = ActivityLog::with('user')
            ->latest('created_at')
            ->first();

        $stats = [
            'role' => $role,
            'users' => User::count(),
            'categories' => Category::count(),
            'tools' => Tool::count(),
            'available_tools' => Tool::sum('stock'),
            'pending_borrowings' => Borrowing::where('status', 'menunggu')->count(),
            'active_borrowings' => Borrowing::whereIn('status', ['dipinjam', 'pengembalian'])->count(),
            'rejected_borrowings' => Borrowing::where('status', 'ditolak')->count(),
            'finished_borrowings' => Borrowing::where('status', 'selesai')->count(),
            'recent_logs' => ActivityLog::with('user')->latest()->limit(5)->get(),
            'recent_borrowings' => Borrowing::with(['user', 'tool'])
                ->where('status', '!=', 'selesai')
                ->latest('created_at')
                ->limit(5)
                ->get(),
            'latest_borrowing' => $latestBorrowing,
            'latest_activity' => $latestActivity,
        ];

        return view('dashboard', compact('stats'));
    }
}
