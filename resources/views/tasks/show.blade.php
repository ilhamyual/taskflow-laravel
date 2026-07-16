<x-layouts.dashboard>

<div class="max-w-7xl mx-auto py-6">

    <!-- Back -->
    <a href="{{ route('tasks.index') }}"
        class="inline-flex items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-700 mb-6">

        ← Back to Tasks
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- LEFT -->
        <div class="lg:col-span-2 space-y-6">

            <!-- old Header -->
            <!-- <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-7">

                <h1 class="text-3xl font-bold text-slate-900">
                    {{ $task->title }}
                </h1>

                <p class="mt-4 text-gray-500 leading-7">
                    {{ $task->description ?: 'No description available.' }}
                </p>

            </div> -->

            <!-- header -->
             <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-8">
                <h1 class="text-4xl font-bold text-gray-900">
                    {{ $task->title }}
                </h1>

                <div class="flex flex-wrap gap-3 mt-8">

                    {{-- Status --}}
                    @if($task->status=='completed')
                        <span class="px-4 py-2 rounded-full bg-green-50 text-green-600 text-sm font-semibold">
                            ✅ Completed
                        </span>

                    @elseif($task->status=='in_progress')

                        <span class="px-4 py-2 rounded-full bg-blue-50 text-blue-600 text-sm font-semibold">
                            🚀 In Progress
                        </span>

                    @else

                        <span class="px-4 py-2 rounded-full bg-yellow-50 text-yellow-700 text-sm font-semibold">
                            🕒 Pending
                        </span>

                    @endif

                    {{-- Priority --}}
                    @if($task->priority=='high')

                        <span class="px-4 py-2 rounded-full bg-red-50 text-red-600 text-sm font-semibold">
                            🔥 High
                        </span>

                    @elseif($task->priority=='medium')

                        <span class="px-4 py-2 rounded-full bg-orange-50 text-orange-600 text-sm font-semibold">
                            ⚡ Medium
                        </span>

                    @else

                        <span class="px-4 py-2 rounded-full bg-green-50 text-green-600 text-sm font-semibold">
                            🍃 Low
                        </span>

                    @endif

                    {{-- Project --}}
                    <span class="px-4 py-2 rounded-full bg-gray-100 text-gray-700 text-sm">

                        📁 {{ $task->project?->name ?? 'No Project' }}

                    </span>

                    {{-- Due Date --}}
                    <span class="px-4 py-2 rounded-full bg-gray-100 text-gray-700 text-sm">

                        📅 {{ $task->due_date?->format('M d, Y') ?? 'No Due Date' }}

                    </span>

                </div>

            </div>

            <!-- Description -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

                <div class="px-7 py-5 border-b border-gray-100 flex items-center gap-3">

                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">

                        📝

                    </div>

                    <div>

                        <h2 class="text-lg font-semibold text-gray-900">
                            Description
                        </h2>

                        <p class="text-sm text-gray-500">
                            Detailed information about this task
                        </p>

                    </div>

                </div>

                <div class="p-7">
                    <p class="text-gray-700 leading-8">
                        {{ $task->description ?: 'No description available.' }}
                    </p>
                </div>

            </div>

            <!-- Related Project -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

                <div class="px-7 py-5 border-b border-gray-100 flex items-center gap-3">

                    <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center">

                        📁

                    </div>

                    <div>

                        <h2 class="text-lg font-semibold text-gray-900">
                            Related Project
                        </h2>

                        <p class="text-sm text-gray-500">
                            This task belongs to
                        </p>

                    </div>

                </div>

                <div class="p-7">

                    @if($task->project)

                        <div class="space-y-6">

                            <div class="flex items-center justify-between">

                                <div>

                                    <h3 class="text-xl font-semibold text-gray-900">

                                        {{ $task->project->name }}

                                    </h3>

                                    <p class="text-sm text-gray-500 mt-1">

                                        Project Overview

                                    </p>

                                </div>

                                <a
                                    href="{{ route('projects.show', $task->project) }}"
                                    class="px-4 py-2 rounded-xl bg-blue-600 text-white text-sm hover:bg-blue-700 transition">

                                    View Project

                                </a>

                            </div>

                            <div class="space-y-6">

                                {{-- Statistics --}}
                                <div class="grid grid-cols-3 gap-4">

                                    <div class="rounded-xl bg-gray-50 p-5">

                                        <p class="text-sm text-gray-500">
                                            Total Tasks
                                        </p>

                                        <h4 class="text-3xl font-bold mt-2">
                                            {{ $projectStats['total'] }}
                                        </h4>

                                    </div>

                                    <div class="rounded-xl bg-green-50 p-5">

                                        <p class="text-sm text-green-600">
                                            Completed
                                        </p>

                                        <h4 class="text-3xl font-bold mt-2 text-green-700">
                                            {{ $projectStats['completed'] }}
                                        </h4>

                                    </div>

                                    <div class="rounded-xl bg-blue-50 p-5">

                                        <p class="text-sm text-blue-600">
                                            Progress
                                        </p>

                                        <h4 class="text-3xl font-bold mt-2 text-blue-700">
                                            {{ $projectStats['progress'] }}%
                                        </h4>

                                    </div>

                                </div>

                                {{-- Progress Bar --}}
                                <div>

                                    <div class="flex justify-between text-sm mb-2">

                                        <span class="text-gray-500">
                                            Project Progress
                                        </span>

                                        <span class="font-semibold">

                                            {{ $projectStats['progress'] }}%

                                        </span>

                                    </div>

                                    <div class="w-full h-3 rounded-full bg-gray-200 overflow-hidden">

                                        <div
                                            class="h-full rounded-full bg-blue-600 transition-all duration-500"
                                            style="width: {{ $projectStats['progress'] }}%">
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @else

                        <div class="text-center py-10">

                            <div class="text-5xl mb-3">

                                📂

                            </div>

                            <p class="text-gray-500">

                                No project assigned

                            </p>

                        </div>

                    @endif

                </div>

            </div>

            <!-- Notes -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

                <div class="px-7 py-5 border-b border-gray-100 flex items-center gap-3">

                    <div class="w-10 h-10 rounded-xl bg-yellow-50 flex items-center justify-center">

                        📌

                    </div>

                    <div>

                        <h2 class="text-lg font-semibold text-gray-900">
                            Notes
                        </h2>

                        <p class="text-sm text-gray-500">
                            Personal notes for this task
                        </p>

                    </div>

                </div>

                <div class="p-12 text-center">

                    <div class="text-6xl mb-4">

                        📝

                    </div>

                    <p class="text-gray-500">

                        No notes yet.

                    </p>

                    <p class="text-sm text-gray-400 mt-2">

                        Notes feature will be available in a future update.

                    </p>

                </div>

            </div>


        </div>

        <!-- RIGHT -->
        <div class="space-y-6">

            <!-- Information -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">

                <h2 class="font-semibold text-lg mb-5">
                    Task Information
                </h2>

                <div class="divide-y divide-gray-100">

                    {{-- Task ID --}}
                    <div class="py-5">

                        <p class="text-xs uppercase tracking-wide text-gray-400 mb-2">
                            Task ID
                        </p>

                        <p class="font-semibold text-gray-900">
                            TASK-{{ str_pad($task->id, 5, '0', STR_PAD_LEFT) }}
                        </p>

                    </div>

                    {{-- Owner --}}
                    <div class="py-5">

                        <p class="text-xs uppercase tracking-wide text-gray-400 mb-2">
                            Owner
                        </p>

                        <div class="flex items-center gap-3">

                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center font-bold text-blue-700">

                                {{ strtoupper(substr(Auth::user()->name,0,1)) }}

                            </div>

                            <div>

                                <p class="font-semibold">

                                    {{ Auth::user()->name }}

                                </p>

                                <p class="text-sm text-gray-500">

                                    Task Owner

                                </p>

                            </div>

                        </div>

                    </div>

                    {{-- Created --}}
                    <div class="py-5">

                        <p class="text-xs uppercase tracking-wide text-gray-400 mb-2">

                            Created

                        </p>

                        <p>

                            🕒 {{ $task->created_at->format('M d, Y H:i') }}

                        </p>

                    </div>

                    {{-- Updated --}}
                    <div class="py-5">

                        <p class="text-xs uppercase tracking-wide text-gray-400 mb-2">

                            Updated

                        </p>

                        <p>

                            🔄 {{ $task->updated_at->format('M d, Y H:i') }}

                        </p>

                    </div>

                </div>

            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

                <div class="px-6 py-5 border-b border-gray-100">

                    <h2 class="font-semibold text-lg text-gray-900">
                        Quick Actions
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage this task quickly
                    </p>

                </div>

                <div class="divide-y divide-gray-100">

                    <!-- Edit -->
                    <button
                        type="button"
                        class="w-full flex items-center justify-between px-6 py-5 hover:bg-blue-50 transition editTaskButton"

                        data-action="{{ route('tasks.update', $task) }}"
                        data-title="{{ $task->title }}"
                        data-description="{{ $task->description }}"
                        data-status="{{ $task->status }}"
                        data-priority="{{ $task->priority }}"
                        data-project-id="{{ $task->project_id }}"
                        data-due-date="{{ optional($task->due_date)->format('Y-m-d') }}"
                    >

                        <div class="text-left">

                            <p class="font-semibold text-gray-900">
                                ✏ Edit Task
                            </p>

                            <p class="text-sm text-gray-500">
                                Update task information
                            </p>

                        </div>

                        <span class="text-gray-400">
                            →
                        </span>

                    </button>

                    <!-- Complete -->
                    <button
                        class="w-full flex items-center justify-between px-6 py-5 hover:bg-green-50 transition">

                        <div class="text-left">

                            <p class="font-semibold text-green-600">
                                ✅ Mark Completed
                            </p>

                            <p class="text-sm text-gray-500">
                                Finish this task
                            </p>

                        </div>

                        <span class="text-gray-400">
                            →
                        </span>

                    </button>

                    <!-- Delete -->
                    <button
                        class="w-full flex items-center justify-between px-6 py-5 hover:bg-red-50 transition">

                        <div class="text-left">

                            <p class="font-semibold text-red-600">
                                🗑 Delete Task
                            </p>

                            <p class="text-sm text-gray-500">
                                This action cannot be undone
                            </p>

                        </div>

                        <span class="text-gray-400">
                            →
                        </span>

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

{{-- Modal Edit --}}
<x-tasks.edit-modal :projects="$projects" />

{{-- Modal Delete --}}
<x-tasks.delete-modal />

</x-layouts.dashboard>