<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with('project')
            ->where('user_id', Auth::id());

        // Search task title / description
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'ilike', '%' . $request->search . '%')
                ->orWhere('description', 'ilike', '%' . $request->search . '%');
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by project
        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        // Filter due date from
        if ($request->filled('due_date_from')) {
            $query->whereDate('due_date', '>=', $request->due_date_from);
        }

        // Filter due date to
        if ($request->filled('due_date_to')) {
            $query->whereDate('due_date', '<=', $request->due_date_to);
        }

        // Quick filter: upcoming deadlines
        if ($request->input('quick_filter') === 'upcoming') {
            $query->whereNotNull('due_date')
                ->whereDate('due_date', '>=', now())
                ->where('status', '!=', 'completed');
        }

        // Quick filter: recent tasks
        if ($request->input('quick_filter') === 'recent') {
            $query->whereDate('created_at', '>=', now()->subDays(7));
        }

        // Sort
        if ($request->sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } elseif ($request->sort === 'due_date') {
            $query->orderByRaw('due_date IS NULL')
                ->orderBy('due_date', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $tasks = $query->paginate(5)->withQueryString();

        $totalTasks = Task::where('user_id', Auth::id())->count();

        $completedTasks = Task::where('user_id', Auth::id())
            ->where('status', 'completed')
            ->count();

        $inProgressTasks = Task::where('user_id', Auth::id())
            ->where('status', 'in_progress')
            ->count();

        $pendingTasks = Task::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->count();

        $projects = Project::where('user_id', Auth::id())
            ->orderBy('name')
            ->get();

        $completedPercentage = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
        $inProgressPercentage = $totalTasks > 0 ? round(($inProgressTasks / $totalTasks) * 100) : 0;
        $pendingPercentage = $totalTasks > 0 ? round(($pendingTasks / $totalTasks) * 100) : 0;

        $upcomingTasks = Task::where('user_id', auth()->id())
            ->whereNotNull('due_date')
            ->whereDate('due_date', '>=', now())
            ->where('status', '!=', 'completed')
            ->orderBy('due_date', 'asc')
            ->take(4)
            ->get();
        
        // trend comparison: this week vs last week
        $startOfThisWeek = now()->startOfWeek();
        $endOfThisWeek = now()->endOfWeek();

        $startOfLastWeek = now()->subWeek()->startOfWeek();
        $endOfLastWeek = now()->subWeek()->endOfWeek();

        $countWeeklyTasks = function ($status = null, $startDate, $endDate) {
            return Task::where('user_id', auth()->id())
                ->when($status, function ($query) use ($status) {
                    $query->where('status', $status);
                })
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count();
        };

        $makeTrend = function ($current, $previous, $lowerIsBetter = false) {
            $difference = $current - $previous;

            if ($difference === 0) {
                return [
                    'text' => 'No change from last week',
                    'color' => 'text-gray-400',
                ];
            }

            $percentage = $previous > 0
                ? round((abs($difference) / $previous) * 100)
                : 100;

            $isUp = $difference > 0;
            $isGood = $lowerIsBetter ? ! $isUp : $isUp;

            return [
                'text' => ($isUp ? '↑ ' : '↓ ') . $percentage . '% from last week',
                'color' => $isGood ? 'text-green-500' : 'text-red-500',
            ];
        };

        $totalThisWeek = $countWeeklyTasks(null, $startOfThisWeek, $endOfThisWeek);
        $totalLastWeek = $countWeeklyTasks(null, $startOfLastWeek, $endOfLastWeek);

        $completedThisWeek = $countWeeklyTasks('completed', $startOfThisWeek, $endOfThisWeek);
        $completedLastWeek = $countWeeklyTasks('completed', $startOfLastWeek, $endOfLastWeek);

        $inProgressThisWeek = $countWeeklyTasks('in_progress', $startOfThisWeek, $endOfThisWeek);
        $inProgressLastWeek = $countWeeklyTasks('in_progress', $startOfLastWeek, $endOfLastWeek);

        $pendingThisWeek = $countWeeklyTasks('pending', $startOfThisWeek, $endOfThisWeek);
        $pendingLastWeek = $countWeeklyTasks('pending', $startOfLastWeek, $endOfLastWeek);

        $totalTrend = $makeTrend($totalThisWeek, $totalLastWeek);
        $completedTrend = $makeTrend($completedThisWeek, $completedLastWeek);
        $inProgressTrend = $makeTrend($inProgressThisWeek, $inProgressLastWeek);

        // pending makin turun = bagus
        $pendingTrend = $makeTrend($pendingThisWeek, $pendingLastWeek, true);

        // additional information for summary cards
        $inProgressInfo = $totalTasks > 0
            ? $inProgressPercentage . '% of all tasks'
            : 'No tasks yet';

        $pendingInfo = $totalTasks > 0
            ? $pendingPercentage . '% remaining'
            : 'No tasks yet';

        return view('tasks.index', compact(
            'tasks',
            'projects',
            'totalTasks',
            'completedTasks',
            'inProgressTasks',
            'pendingTasks',
            'upcomingTasks',
            'completedPercentage',
            'inProgressPercentage',
            'pendingPercentage',
            'totalTrend',
            'completedTrend',
            'inProgressInfo',
            'pendingInfo'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'status' => ['required', 'in:pending,in_progress,completed'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_date' => ['nullable', 'date'],
        ]);

        Task::create([
            'user_id' => Auth::id(),
            'project_id' => $request->project_id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'priority' => $request->priority,
            'due_date' => $request->due_date,

            'completed_at' => $request->status === 'completed'
                ? now()
                : null,
        ]);

        if ($request->redirect_to === 'project_detail' && $request->filled('project_id')) {
            return redirect()
                ->route('projects.show', $request->project_id)
                ->with('success', 'Task created successfully.');
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    public function destroy(Request $request, Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $projectId = $request->project_id ?? $task->project_id;

        $task->delete();

        if ($request->redirect_to === 'project_detail' && $projectId) {
            return redirect()
                ->route('projects.show', $projectId)
                ->with('success', 'Task deleted successfully.');
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }

    public function update(Request $request, Task $task)
    {
        // pastikan user hanya bisa edit task miliknya sendiri
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'status' => ['required', 'in:pending,in_progress,completed'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_date' => ['nullable', 'date'],
        ]);

        $task->update([
            'project_id' => $request->project_id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'priority' => $request->priority,
            'due_date' => $request->due_date,

            'completed_at' => $request->status === 'completed'
                ? ($task->completed_at ?? now())
                : null,
        ]);

        if ($request->redirect_to === 'project_detail' && $request->filled('project_id')) {
            return redirect()
                ->route('projects.show', $request->project_id)
                ->with('success', 'Task updated successfully.');
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function show(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $task->load('project');

        $project = $task->project;

        $projectStats = null;

        if ($project) {

            $projectStats = [

                'total' => $project->tasks()->count(),

                'completed' => $project->tasks()->where('status','completed')->count(),

                'progress' => $project->tasks()->count()
                    ? round(
                        $project->tasks()->where('status','completed')->count()
                        / $project->tasks()->count() * 100
                    )
                    : 0,

            ];

        }

        $projects = Project::where('user_id', Auth::id())
            ->orderBy('name')
            ->get();

        return view(
            'tasks.show',
            compact(
                'task',
                'projects',
                'projectStats'
            )
        );
    }

    public function complete(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $task->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return redirect()
            ->back()
            ->with('success', 'Task marked as completed successfully.');
    }
}