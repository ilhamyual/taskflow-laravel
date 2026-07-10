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

            <!-- Header -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-7">

                <h1 class="text-3xl font-bold text-slate-900">
                    {{ $task->title }}
                </h1>

                <p class="mt-4 text-gray-500 leading-7">
                    {{ $task->description ?: 'No description available.' }}
                </p>

            </div>

            <!-- Description -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-7">

                <h2 class="text-lg font-semibold text-slate-900 mb-4">
                    Description
                </h2>

                <p class="text-gray-600 leading-7">
                    {{ $task->description ?: 'No description available.' }}
                </p>

            </div>

        </div>

        <!-- RIGHT -->
        <div class="space-y-6">

            <!-- Information -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">

                <h2 class="font-semibold text-lg mb-5">
                    Task Information
                </h2>

                <div class="space-y-5">

                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-400 mb-2">
                            Status
                        </p>

                        @if ($task->status === 'completed')
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-semibold">
                                ✓ Completed
                            </span>
                        @elseif ($task->status === 'in_progress')
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold">
                                ⏳ In Progress
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm font-semibold">
                                🕒 Pending
                            </span>
                        @endif
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-400 mb-2">
                            Priority
                        </p>

                        @if ($task->priority === 'high')
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm font-semibold">
                                🔥 High
                            </span>
                        @elseif ($task->priority === 'medium')
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-sm font-semibold">
                                ⚡ Medium
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-semibold">
                                🍃 Low
                            </span>
                        @endif
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-400">
                            Project
                        </p>

                        <p class="mt-1">
                            {{ $task->project?->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-400">
                            Due Date
                        </p>

                        <p class="mt-1">
                            {{ $task->due_date?->format('M d, Y') ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-400">
                            Created
                        </p>

                        <p class="mt-1">
                            {{ $task->created_at->format('M d, Y H:i') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-400">
                            Updated
                        </p>

                        <p class="mt-1">
                            {{ $task->updated_at->format('M d, Y H:i') }}
                        </p>
                    </div>

                </div>

            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">

                <h2 class="font-semibold text-lg mb-5">
                    Quick Actions
                </h2>

                <div class="space-y-3">
                    <button
                        type="button"
                        class="w-full py-3 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition editTaskButton"

                        data-action="{{ route('tasks.update', $task) }}"
                        data-title="{{ $task->title }}"
                        data-description="{{ $task->description }}"
                        data-status="{{ $task->status }}"
                        data-priority="{{ $task->priority }}"
                        data-project-id="{{ $task->project_id }}"
                        data-due-date="{{ optional($task->due_date)->format('Y-m-d') }}"
                    >
                        Edit Task
                    </button>

                    <button
                        class="w-full py-3 rounded-xl bg-green-600 text-white hover:bg-green-700 transition">

                        Mark as Completed

                    </button>

                    <button
                        class="w-full py-3 rounded-xl bg-red-600 text-white hover:bg-red-700 transition">

                        Delete Task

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