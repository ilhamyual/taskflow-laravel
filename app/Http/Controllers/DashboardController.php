<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Kalau user belum login, dashboard tetap bisa dibuka
        // Tapi data task/project dikosongkan dulu
        if (! Auth::check()) {
            return view('dashboard.index', [
                'totalProjects' => 0,
                'totalTasks' => 0,
                'completedTasks' => 0,
                'inProgressTasks' => 0,
                'pendingTasks' => 0,
                'upcomingDeadlines' => 0,
                'completionPercentage' => 0,
                'recentTasks' => collect(),
                'recentProjects' => collect(),
                'upcomingTasks' => collect(),
            ]);
        }

        $userId = Auth::id();

        $totalProjects = Project::where('user_id', $userId)->count();

        $totalTasks = Task::where('user_id', $userId)->count();

        $completedTasks = Task::where('user_id', $userId)
            ->where('status', 'completed')
            ->count();

        $inProgressTasks = Task::where('user_id', $userId)
            ->where('status', 'in_progress')
            ->count();

        $pendingTasks = Task::where('user_id', $userId)
            ->where('status', 'pending')
            ->count();

        $upcomingDeadlines = Task::where('user_id', $userId)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '>=', now())
            ->where('status', '!=', 'completed')
            ->count();

        $completionPercentage = $totalTasks > 0
            ? round(($completedTasks / $totalTasks) * 100)
            : 0;

        $recentTasks = Task::with('project')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        $recentProjects = Project::where('user_id', $userId)
            ->latest()
            ->take(4)
            ->get();

        $upcomingTasks = Task::with('project')
            ->where('user_id', $userId)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '>=', now())
            ->where('status', '!=', 'completed')
            ->orderBy('due_date', 'asc')
            ->take(3)
            ->get();

        return view('dashboard.index', compact(
            'totalProjects',
            'totalTasks',
            'completedTasks',
            'inProgressTasks',
            'pendingTasks',
            'upcomingDeadlines',
            'completionPercentage',
            'recentTasks',
            'recentProjects',
            'upcomingTasks'
        ));
    }
}
