<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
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
                'recentActivities' => collect(),
            ]);
        }

        $userId = Auth::id();

        // =========================
        // Task Chart (21 hari terakhir)
        // =========================

        $taskChart = [];

        for ($i = 20; $i >= 0; $i--) {

            $date = Carbon::today()->subDays($i);

            $taskChart[] = Task::where('user_id', $userId)
                ->whereDate('created_at', $date)
                ->count();
        }

        // =========================
        // Completed Task Chart (21 hari)
        // =========================

        $completedTaskChart = [];

        for ($i = 20; $i >= 0; $i--) {

            $date = Carbon::today()->subDays($i);

            $completedTaskChart[] = Task::where('user_id', $userId)
                ->where('status', 'completed')
                ->whereDate('completed_at', $date)
                ->count();
        }

        // =========================
        // Project Chart (21 hari)
        // =========================

        $projectChart = [];

        for ($i = 20; $i >= 0; $i--) {

            $date = Carbon::today()->subDays($i);

            $projectChart[] = Project::where('user_id', $userId)
                ->whereDate('created_at', $date)
                ->count();
        }

        // =========================
        // Upcoming Deadline Chart
        // =========================

        $deadlineChart = [];

        for ($i = 20; $i >= 0; $i--) {

            $date = Carbon::today()->addDays($i);

            $deadlineChart[] = Task::where('user_id', $userId)
                ->where('status', '!=', 'completed')
                ->whereDate('due_date', $date)
                ->count();
        }
        
        // =========================
        // Project Growth Minggu Ini
        // =========================

        $currentWeekProjects = Project::where('user_id', $userId)
            ->whereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])
            ->count();

        $lastWeekProjects = Project::where('user_id', $userId)
            ->whereBetween('created_at', [
                now()->subWeek()->startOfWeek(),
                now()->subWeek()->endOfWeek()
            ])
            ->count();

        $projectGrowth = 0;

        if ($lastWeekProjects > 0) {

            $projectGrowth = round(
                (($currentWeekProjects - $lastWeekProjects) / $lastWeekProjects) * 100,
                1
            );

        }

        // Growth Completed Task

        $currentWeekCompleted = Task::where('user_id', $userId)
            ->where('status', 'completed')
            ->whereBetween('completed_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])
            ->count();

        $lastWeekCompleted = Task::where('user_id', $userId)
            ->where('status', 'completed')
            ->whereBetween('completed_at', [
                now()->subWeek()->startOfWeek(),
                now()->subWeek()->endOfWeek()
            ])
            ->count();

        $completedGrowth = 0;

        if ($lastWeekCompleted > 0) {

            $completedGrowth = round(
                (($currentWeekCompleted - $lastWeekCompleted) / $lastWeekCompleted) * 100,
                1
            );

        }

        // DEADLINE

        $currentUpcoming = Task::where('user_id',$userId)
            ->whereBetween('due_date',[
                now()->startOfWeek(),
                now()->endOfWeek()
            ])
            ->where('status','!=','completed')
            ->count();

        $lastUpcoming = Task::where('user_id',$userId)
            ->whereBetween('due_date',[
                now()->subWeek()->startOfWeek(),
                now()->subWeek()->endOfWeek()
            ])
            ->where('status','!=','completed')
            ->count();

        $deadlineGrowth = 0;

        if ($lastUpcoming > 0) {

            $deadlineGrowth = round(
                (($currentUpcoming - $lastUpcoming) / $lastUpcoming) * 100,
                1
            );

        }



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

        // =========================
        // Growth Minggu Ini
        // =========================

        $currentWeekTasks = Task::where('user_id', $userId)
            ->whereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])
            ->count();

        $lastWeekTasks = Task::where('user_id', $userId)
            ->whereBetween('created_at', [
                now()->subWeek()->startOfWeek(),
                now()->subWeek()->endOfWeek()
            ])
            ->count();

        $taskGrowth = 0;

        if ($lastWeekTasks > 0) {

            $taskGrowth = round(
                (($currentWeekTasks - $lastWeekTasks) / $lastWeekTasks) * 100,
                1
            );

        }

        $completionPercentage = $totalTasks > 0
            ? round(($completedTasks / $totalTasks) * 100)
            : 0;

        $recentTasks = Task::with('project')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        $recentProjects = Project::withCount([
                'tasks',
                'tasks as completed_tasks_count' => function ($query) {
                    $query->where('status', 'completed');
                },
            ])
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        $taskActivities = $recentTasks->take(3)->map(function ($task) {
            return [
                'type' => 'task',
                'status' => $task->status,
                'title' => $task->title,
                'subtitle' => $task->project->name ?? 'No Project',
                'time' => $task->created_at,
            ];
        });

        $projectActivities = $recentProjects->take(2)->map(function ($project) {
            return [
                'type' => 'project',
                'status' => $project->status,
                'title' => $project->name,
                'subtitle' => 'Project created',
                'time' => $project->created_at,
            ];
        });

        $recentActivities = $taskActivities
            ->merge($projectActivities)
            ->sortByDesc('time')
            ->take(5)
            ->values();

        $upcomingTasks = Task::with('project')
            ->where('user_id', $userId)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '>=', now())
            ->where('status', '!=', 'completed')
            ->orderBy('due_date', 'asc')
            ->take(5)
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
            'upcomingTasks',
            'recentActivities',

            'taskChart',
            'taskGrowth',
            'completedTaskChart',
            'projectChart',
            'deadlineChart',

            'completedGrowth',
            'projectGrowth',
            'deadlineGrowth'
        ));
    }
}
