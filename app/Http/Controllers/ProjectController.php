<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projectsQuery = Project::withCount([
                'tasks',
                'tasks as completed_tasks_count' => function ($query) {
                    $query->where('status', 'completed');
                },
                'tasks as in_progress_tasks_count' => function ($query) {
                    $query->where('status', 'in_progress');
                },
                'tasks as pending_tasks_count' => function ($query) {
                    $query->where('status', 'pending');
                },
            ])
            ->where('user_id', auth()->id());

        // search project
        if ($request->filled('search')) {
            $projectsQuery->where(function ($query) use ($request) {
                $query->where('name', 'ilike', '%' . $request->search . '%')
                    ->orWhere('description', 'ilike', '%' . $request->search . '%');
            });
        }

        // filter status project
        if ($request->filled('status')) {
            $projectsQuery->where('status', $request->status);
        }

        // sort project
        match ($request->input('sort', 'recent')) {
            'latest' => $projectsQuery->latest('created_at'),
            'oldest' => $projectsQuery->oldest('created_at'),
            'name' => $projectsQuery->orderBy('name'),
            default => $projectsQuery->latest('updated_at'),
        };

        $projects = $projectsQuery
            ->paginate(9)
            ->withQueryString();

        $totalProjects = Project::where('user_id', auth()->id())->count();

        $activeProjects = Project::where('user_id', auth()->id())
            ->where('status', 'active')
            ->count();

        $completedProjects = Project::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->count();

        $archivedProjects = Project::where('user_id', auth()->id())
            ->where('status', 'archived')
            ->count();

        return view('projects.index', compact(
            'projects',
            'totalProjects',
            'activeProjects',
            'completedProjects',
            'archivedProjects'
        ));
    }

    public function show(Request $request, Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        // semua task project ini untuk hitung summary
        $allTasks = Task::where('user_id', Auth::id())
            ->where('project_id', $project->id)
            ->get();

        $totalTasks = $allTasks->count();
        $completedTasks = $allTasks->where('status', 'completed')->count();
        $inProgressTasks = $allTasks->where('status', 'in_progress')->count();
        $pendingTasks = $allTasks->where('status', 'pending')->count();

        $completionPercentage = $totalTasks > 0
            ? round(($completedTasks / $totalTasks) * 100)
            : 0;

        // task yang ditampilkan di tabel detail
        $tasksQuery = Task::where('user_id', Auth::id())
            ->where('project_id', $project->id);

        if ($request->filled('status')) {
            $tasksQuery->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $tasksQuery->where('priority', $request->priority);
        }

        if ($request->input('sort') === 'oldest') {
            $tasksQuery->oldest();
        } elseif ($request->input('sort') === 'due_date') {
            $tasksQuery->orderByRaw('due_date IS NULL')
                ->orderBy('due_date', 'asc');
        } else {
            $tasksQuery->latest();
        }

        $tasks = $tasksQuery->get();

        return view('projects.show', compact(
            'project',
            'tasks',
            'totalTasks',
            'completedTasks',
            'inProgressTasks',
            'pendingTasks',
            'completionPercentage'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,completed,archived',
        ]);

    Project::create([
        'user_id' => auth()->id(),
        'name' => $request->name,
        'description' => $request->description,
        'status' => $request->status,

        'completed_at' => $request->status === 'completed'
            ? now()
            : null,
    ]);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project created successfully.');
    }

    public function update(Request $request, Project $project)
    {
        if ($project->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,completed,archived',
        ]);

    $project->update([
        'name' => $request->name,
        'description' => $request->description,
        'status' => $request->status,

        'completed_at' => $request->status === 'completed'
            ? ($project->completed_at ?? now())
            : null,
    ]);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        if ($project->user_id !== auth()->id()) {
            abort(403);
        }

        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}