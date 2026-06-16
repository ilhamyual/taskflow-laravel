<x-layouts.dashboard>
    @php
        $projectStatusClass = match($project->status) {
            'completed' => 'bg-green-50 text-green-600 border-green-100',
            'archived' => 'bg-gray-100 text-gray-600 border-gray-200',
            default => 'bg-blue-50 text-blue-600 border-blue-100',
        };

        $projectStatusLabel = match($project->status) {
            'completed' => 'Completed',
            'archived' => 'Archived',
            default => 'Active',
        };

        $progressMessage = match(true) {
            $completionPercentage >= 100 => 'Excellent! This project has been completed successfully.',
            $completionPercentage >= 70 => 'Great progress! This project is getting close to completion.',
            $completionPercentage >= 40 => 'Good progress. Keep moving forward to complete this project.',
            $completionPercentage > 0 => 'This project has started. Complete more tasks to increase progress.',
            default => 'No completed tasks yet. Start by completing the first task.',
        };
    @endphp

    <section class="space-y-6">

        <!-- header -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
            <div class="flex flex-col xl:flex-row xl:items-start xl:justify-between gap-6">

                <div class="max-w-3xl">
                    <a 
                        href="{{ route('projects.index') }}"
                        class="inline-flex items-center gap-2 text-[14px] font-semibold text-blue-500 hover:text-blue-600 transition mb-5"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                            <path fill="currentColor" d="m7.825 13l5.6 5.6L12 20L4 12l8-8l1.425 1.4l-5.6 5.6H20v2z"/>
                        </svg>
                        Back to Projects
                    </a>

                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-[34px] font-bold text-gray-900 leading-tight">
                            {{ $project->name }}
                        </h1>

                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border text-[13px] font-semibold {{ $projectStatusClass }}">
                            <span class="w-2 h-2 rounded-full bg-current"></span>
                            {{ $projectStatusLabel }}
                        </span>
                    </div>

                    <p class="text-[15px] text-gray-500 mt-3 leading-relaxed">
                        {{ $project->description ?? 'No description available for this project.' }}
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <button 
                        type="button"
                        class="openAddTaskModalButton inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-blue-500 text-white text-[15px] font-semibold hover:bg-blue-600 hover:-translate-y-0.5 transition duration-200"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M19 11h-6V5h-2v6H5v2h6v6h2v-6h6z"/>
                        </svg>
                        Add Task
                    </button>

                    <a 
                        href="{{ route('tasks.index', ['project_id' => $project->id]) }}"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl border border-blue-200 bg-white text-blue-600 text-[15px] font-semibold hover:bg-blue-50 transition duration-200"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M4 6h3v3H4zm5 .5h11v2H9zM4 10.5h3v3H4zm5 .5h11v2H9zM4 15h3v3H4zm5 .5h11v2H9z"/>
                        </svg>
                        View Tasks
                    </a>
                </div>

            </div>
        </div>

        <!-- summary cards -->
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <!-- total tasks -->
            <a 
                href="{{ route('projects.show', $project) }}"
                class="block bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-blue-200 transition duration-200"
            >
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8zm-1 7V3.5L18.5 9zM8 13h8v2H8zm0 4h8v2H8zm0-8h3v2H8z"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-[14px] text-gray-500">Total Tasks</p>
                        <h2 class="text-[30px] font-bold text-blue-500">{{ $totalTasks }}</h2>
                        <p class="text-[13px] text-gray-400">All tasks in this project</p>
                    </div>
                </div>
            </a>

            <!-- completed -->
            <a 
                href="{{ route('projects.show', [$project, 'status' => 'completed']) }}"
                class="block bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-green-200 transition duration-200"
            >
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-green-50 text-green-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24">
                            <path fill="currentColor" d="m10 15.17l9.19-9.19l1.41 1.42L10 18L3.4 11.4l1.42-1.41z"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-[14px] text-gray-500">Completed</p>
                        <h2 class="text-[30px] font-bold text-green-600">{{ $completedTasks }}</h2>
                        <p class="text-[13px] text-gray-400">Tasks completed</p>
                    </div>
                </div>
            </a>

            <!-- in progress -->
            <a 
                href="{{ route('projects.show', [$project, 'status' => 'in_progress']) }}"
                class="block bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-yellow-200 transition duration-200"
            >
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-yellow-50 text-yellow-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M12 2v2a8 8 0 1 0 8 8h2A10 10 0 1 1 12 2m1 1v10l7-4z"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-[14px] text-gray-500">In Progress</p>
                        <h2 class="text-[30px] font-bold text-yellow-500">{{ $inProgressTasks }}</h2>
                        <p class="text-[13px] text-gray-400">Tasks in progress</p>
                    </div>
                </div>
            </a>

            <!-- pending -->
            <a 
                href="{{ route('projects.show', [$project, 'status' => 'pending']) }}"
                class="block bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-purple-200 transition duration-200"
            >
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M12 22a10 10 0 1 1 10-10a10.011 10.011 0 0 1-10 10m1-10.414V7h-2v5.414l3.293 3.293l1.414-1.414z"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-[14px] text-gray-500">Pending</p>
                        <h2 class="text-[30px] font-bold text-purple-500">{{ $pendingTasks }}</h2>
                        <p class="text-[13px] text-gray-400">Tasks pending</p>
                    </div>
                </div>
            </a>

        </section>

        <!-- progress -->
        <section class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-[20px] font-bold text-gray-900">Project Progress</h2>
                    <p class="text-[14px] text-gray-500 mt-1">{{ $progressMessage }}</p>
                </div>

                <h3 class="text-[28px] font-bold text-blue-500">
                    {{ $completionPercentage }}%
                </h3>
            </div>

            <div class="w-full h-3 bg-gray-200 rounded-full overflow-hidden">
                <div 
                    class="h-3 bg-blue-500 rounded-full transition-all duration-500"
                    style="width: {{ $completionPercentage }}%;"
                ></div>
            </div>
        </section>

        <!-- tasks table -->
        <section class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-visible">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-6 py-5 border-b border-gray-100">
                <div>
                    <h2 class="text-[20px] font-bold text-gray-900">
                        Tasks
                    </h2>
                </div>

                <form 
                    method="GET" 
                    action="{{ route('projects.show', $project) }}"
                    class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto"
                >
                    <!-- status -->
                    @php
                        $detailStatusLabel = match(request('status')) {
                            'pending' => 'Pending',
                            'in_progress' => 'In Progress',
                            'completed' => 'Completed',
                            default => 'All Status',
                        };
                    @endphp

                    <div class="tf-dropdown w-full sm:w-[210px]" data-dropdown data-auto-submit="true">
                        <input type="hidden" name="status" value="{{ request('status') }}" data-dropdown-input>

                        <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                            <span class="text-gray-500 mr-2">Status</span>
                            <span data-dropdown-label>{{ $detailStatusLabel }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                                <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                            </svg>
                        </button>

                        <div class="tf-dropdown-menu" data-dropdown-menu>
                            <button 
                                type="button" 
                                class="tf-dropdown-option {{ request('status') == '' ? 'selected' : '' }}" 
                                data-dropdown-option 
                                data-value="" 
                                data-label="All Status"
                            >
                                <span class="tf-option-indicator">✓</span>
                                <span class="tf-option-label">All Status</span>
                            </button>

                            <button 
                                type="button" 
                                class="tf-dropdown-option {{ request('status') === 'pending' ? 'selected' : '' }}" 
                                data-dropdown-option 
                                data-value="pending" 
                                data-label="Pending"
                            >
                                <span class="tf-option-indicator">✓</span>
                                <span class="tf-option-label">Pending</span>
                                <span class="tf-option-badge tf-badge-pending">
                                    <span class="tf-badge-dot tf-dot-pending"></span>
                                    Pending
                                </span>
                            </button>

                            <button 
                                type="button" 
                                class="tf-dropdown-option {{ request('status') === 'in_progress' ? 'selected' : '' }}" 
                                data-dropdown-option 
                                data-value="in_progress" 
                                data-label="In Progress"
                            >
                                <span class="tf-option-indicator">✓</span>
                                <span class="tf-option-label">In Progress</span>
                                <span class="tf-option-badge tf-badge-in-progress">
                                    <span class="tf-badge-dot tf-dot-in-progress"></span>
                                    In Progress
                                </span>
                            </button>

                            <button 
                                type="button" 
                                class="tf-dropdown-option {{ request('status') === 'completed' ? 'selected' : '' }}" 
                                data-dropdown-option 
                                data-value="completed" 
                                data-label="Completed"
                            >
                                <span class="tf-option-indicator">✓</span>
                                <span class="tf-option-label">Completed</span>
                                <span class="tf-option-badge tf-badge-completed">
                                    <span class="tf-badge-dot tf-dot-completed"></span>
                                    Completed
                                </span>
                            </button>
                        </div>
                    </div>

                    <!-- priority -->
                    @php
                        $detailPriorityLabel = match(request('priority')) {
                            'low' => 'Low',
                            'medium' => 'Medium',
                            'high' => 'High',
                            default => 'All Priority',
                        };
                    @endphp

                    <div class="tf-dropdown w-full sm:w-[210px]" data-dropdown data-auto-submit="true">
                        <input type="hidden" name="priority" value="{{ request('priority') }}" data-dropdown-input>

                        <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                            <span class="text-gray-500 mr-2">Priority</span>
                            <span data-dropdown-label>{{ $detailPriorityLabel }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                                <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                            </svg>
                        </button>

                        <div class="tf-dropdown-menu" data-dropdown-menu>
                            <button 
                                type="button" 
                                class="tf-dropdown-option {{ request('priority') == '' ? 'selected' : '' }}" 
                                data-dropdown-option 
                                data-value="" 
                                data-label="All Priority"
                            >
                                <span class="tf-option-indicator">✓</span>
                                <span class="tf-option-label">All Priority</span>
                            </button>

                            <button 
                                type="button" 
                                class="tf-dropdown-option {{ request('priority') === 'low' ? 'selected' : '' }}" 
                                data-dropdown-option 
                                data-value="low" 
                                data-label="Low"
                            >
                                <span class="tf-option-indicator">✓</span>
                                <span class="tf-option-label">Low</span>
                                <span class="tf-option-badge tf-badge-low">
                                    <span class="tf-badge-dot tf-dot-low"></span>
                                    Low
                                </span>
                            </button>

                            <button 
                                type="button" 
                                class="tf-dropdown-option {{ request('priority') === 'medium' ? 'selected' : '' }}" 
                                data-dropdown-option 
                                data-value="medium" 
                                data-label="Medium"
                            >
                                <span class="tf-option-indicator">✓</span>
                                <span class="tf-option-label">Medium</span>
                                <span class="tf-option-badge tf-badge-medium">
                                    <span class="tf-badge-dot tf-dot-medium"></span>
                                    Medium
                                </span>
                            </button>

                            <button 
                                type="button" 
                                class="tf-dropdown-option {{ request('priority') === 'high' ? 'selected' : '' }}" 
                                data-dropdown-option 
                                data-value="high" 
                                data-label="High"
                            >
                                <span class="tf-option-indicator">✓</span>
                                <span class="tf-option-label">High</span>
                                <span class="tf-option-badge tf-badge-high">
                                    <span class="tf-badge-dot tf-dot-high"></span>
                                    High
                                </span>
                            </button>
                        </div>
                    </div>

                    <!-- sort -->
                    @php
                        $detailSortLabel = match(request('sort', 'latest')) {
                            'oldest' => 'Oldest',
                            'due_date' => 'Due Date',
                            default => 'Latest',
                        };
                    @endphp

                    <div class="tf-dropdown w-full sm:w-[200px]" data-dropdown data-auto-submit="true">
                        <input type="hidden" name="sort" value="{{ request('sort', 'latest') }}" data-dropdown-input>

                        <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                            <span class="text-gray-500 mr-2">Sort</span>
                            <span data-dropdown-label>{{ $detailSortLabel }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                                <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                            </svg>
                        </button>

                        <div class="tf-dropdown-menu" data-dropdown-menu>
                            <button 
                                type="button" 
                                class="tf-dropdown-option {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}" 
                                data-dropdown-option 
                                data-value="latest" 
                                data-label="Latest"
                            >
                                <span class="tf-option-indicator">✓</span>
                                <span class="tf-option-label">Latest</span>
                            </button>

                            <button 
                                type="button" 
                                class="tf-dropdown-option {{ request('sort') === 'oldest' ? 'selected' : '' }}" 
                                data-dropdown-option 
                                data-value="oldest" 
                                data-label="Oldest"
                            >
                                <span class="tf-option-indicator">✓</span>
                                <span class="tf-option-label">Oldest</span>
                            </button>

                            <button 
                                type="button" 
                                class="tf-dropdown-option {{ request('sort') === 'due_date' ? 'selected' : '' }}" 
                                data-dropdown-option 
                                data-value="due_date" 
                                data-label="Due Date"
                            >
                                <span class="tf-option-indicator">✓</span>
                                <span class="tf-option-label">Due Date</span>
                            </button>
                        </div>
                    </div>

                    @if (request()->filled('status') || request()->filled('priority') || request()->filled('sort'))
                        <a 
                            href="{{ route('projects.show', $project) }}"
                            class="h-12 inline-flex items-center justify-center px-4 rounded-xl border border-red-100 bg-red-50 text-[14px] font-semibold text-red-500 hover:bg-red-100 transition"
                        >
                            Reset
                        </a>
                    @endif

                    <button type="submit" class="hidden">
                        Apply
                    </button>
                </form>

            </div>

            @if ($tasks->count() > 0)
                <div class="overflow-x-auto pb-24">
                    <table class="w-full min-w-[1000px]">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-[13px] font-semibold text-gray-500">Task</th>
                                <th class="px-6 py-4 text-left text-[13px] font-semibold text-gray-500">Status</th>
                                <th class="px-6 py-4 text-left text-[13px] font-semibold text-gray-500">Priority</th>
                                <th class="px-6 py-4 text-left text-[13px] font-semibold text-gray-500">Due Date</th>
                                <th class="px-6 py-4 text-right text-[13px] font-semibold text-gray-500">Created</th>
                                <th class="px-6 py-4 text-right text-[13px] font-semibold text-gray-500">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @foreach ($tasks as $task)
                                @php
                                    $taskStatusClass = match($task->status) {
                                        'completed' => 'bg-green-50 text-green-600',
                                        'in_progress' => 'bg-yellow-50 text-yellow-600',
                                        default => 'bg-purple-50 text-purple-600',
                                    };

                                    $taskStatusLabel = match($task->status) {
                                        'completed' => 'Completed',
                                        'in_progress' => 'In Progress',
                                        default => 'Pending',
                                    };

                                    $priorityClass = match($task->priority) {
                                        'high' => 'bg-red-50 text-red-600',
                                        'medium' => 'bg-yellow-50 text-yellow-600',
                                        default => 'bg-blue-50 text-blue-600',
                                    };

                                    $priorityLabel = ucfirst($task->priority ?? 'low');
                                @endphp

                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <div class="flex items-start gap-3">
                                            <div class="w-5 h-5 rounded-full border-2 flex-shrink-0 mt-1
                                                {{ $task->status === 'completed' ? 'bg-green-500 border-green-500 text-white' : 'border-gray-300' }}"
                                            >
                                                @if ($task->status === 'completed')
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mx-auto mt-[1px]" viewBox="0 0 24 24">
                                                        <path fill="currentColor" d="m9 16.17l-3.88-3.88L3.7 13.7L9 19L21 7l-1.41-1.41z"/>
                                                    </svg>
                                                @endif
                                            </div>

                                            <div>
                                                <h3 class="text-[15px] font-bold text-gray-900">
                                                    {{ $task->title }}
                                                </h3>

                                                <p class="text-[13px] text-gray-500 mt-1 line-clamp-1">
                                                    {{ $task->description ?? 'No description available.' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-[12px] font-semibold {{ $taskStatusClass }}">
                                            {{ $taskStatusLabel }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-[12px] font-semibold {{ $priorityClass }}">
                                            {{ $priorityLabel }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-[14px] text-gray-500">
                                        @if ($task->due_date)
                                            {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}
                                        @else
                                            No due date
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-right text-[14px] text-gray-500">
                                        {{ $task->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end gap-1 text-gray-400 relative">

                                            <!-- view task -->
                                            <button
                                                type="button"
                                                title="View task"
                                                class="viewProjectTaskButton w-8 h-8 rounded-lg flex items-center justify-center hover:bg-blue-50 hover:text-blue-500 transition"
                                                data-title="{{ $task->title }}"
                                                data-description="{{ $task->description ?? 'No description available.' }}"
                                                data-status="{{ $task->status }}"
                                                data-priority="{{ $task->priority }}"
                                                data-due-date="{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y') : 'No due date' }}"
                                                data-created-at="{{ $task->created_at ? $task->created_at->format('M d, Y H:i') : '-' }}"
                                                data-updated-at="{{ $task->updated_at ? $task->updated_at->format('M d, Y H:i') : '-' }}"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                                    <path fill="currentColor" d="M12 5c5.5 0 9.5 5 9.5 7s-4 7-9.5 7S2.5 14 2.5 12s4-7 9.5-7m0 2c-4.2 0-7.1 3.4-7.5 5c.4 1.6 3.3 5 7.5 5s7.1-3.4 7.5-5C19.1 10.4 16.2 7 12 7m0 2.5a2.5 2.5 0 1 1 0 5a2.5 2.5 0 0 1 0-5"/>
                                                </svg>
                                            </button>

                                            <!-- more actions -->
                                            <details class="relative task-action-details">
                                                <summary 
                                                    class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-gray-100 hover:text-gray-700 transition cursor-pointer list-none"
                                                    style="list-style: none;"
                                                    title="More actions"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                                        <path fill="currentColor" d="M12 8q.825 0 1.413-.587T14 6t-.587-1.412T12 4t-1.412.588T10 6t.588 1.413T12 8m0 6q.825 0 1.413-.587T14 12t-.587-1.412T12 10t-1.412.588T10 12t.588 1.413T12 14m0 6q.825 0 1.413-.587T14 18t-.587-1.412T12 16t-1.412.588T10 18t.588 1.413T12 20"/>
                                                    </svg>
                                                </summary>

                                                <div class="absolute right-0 top-10 z-[99999] w-44 bg-white border border-gray-100 rounded-2xl shadow-xl p-2">
                                                    <button
                                                        type="button"
                                                        class="editProjectTaskButton w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-[14px] font-medium text-gray-600 hover:bg-green-50 hover:text-green-600 transition"
                                                        data-action="{{ route('tasks.update', $task) }}"
                                                        data-title="{{ $task->title }}"
                                                        data-description="{{ $task->description }}"
                                                        data-status="{{ $task->status }}"
                                                        data-priority="{{ $task->priority }}"
                                                        data-due-date="{{ $task->due_date }}"
                                                    >
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24">
                                                            <path fill="currentColor" d="M5 19h1.4l8.625-8.625l-1.4-1.4L5 17.6zm-2 2v-4.25L15.025 4.725q.3-.3.675-.462T16.5 4.1q.425 0 .813.163t.687.462l1.275 1.275q.3.3.462.688t.163.812q0 .4-.15.775t-.45.675L7.25 21z"/>
                                                        </svg>
                                                        Edit Task
                                                    </button>

                                                    <button
                                                        type="button"
                                                        class="deleteProjectTaskButton w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-[14px] font-medium text-gray-600 hover:bg-red-50 hover:text-red-600 transition"
                                                        data-action="{{ route('tasks.destroy', $task) }}"
                                                        data-title="{{ $task->title }}"
                                                    >
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24">
                                                            <path fill="currentColor" d="M7 21q-.825 0-1.412-.587T5 19V6H4V4h5V3h6v1h5v2h-1v13q0 .825-.587 1.413T17 21zm2-4h2V8H9zm4 0h2V8h-2z"/>
                                                        </svg>
                                                        Delete Task
                                                    </button>
                                                </div>
                                            </details>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-16 px-6">
                    <div class="w-20 h-20 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center mx-auto mb-5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H5V5h14v8h2V5c0-1.1-.9-2-2-2M7 7h10v2H7zm0 4h7v2H7zm0 4h5v2H7zm11 1v-3h-2v3h-3v2h3v3h2v-3h3v-2z"/>
                        </svg>
                    </div>

                    <h3 class="text-[22px] font-bold text-gray-900">
                        No tasks in this project yet
                    </h3>

                    <p class="text-[15px] text-gray-500 mt-2">
                        Create your first task to start tracking this project.
                    </p>

                    <button 
                        type="button"
                        class="openAddTaskModalButton inline-flex items-center justify-center gap-2 mt-6 px-6 py-3 rounded-xl bg-blue-500 text-white text-[15px] font-semibold hover:bg-blue-600 transition"
                    >
                        Add First Task
                    </button>
                </div>
            @endif

        </section>

    </section>

    <!-- add task modal -->
    <div 
        id="addTaskModal" 
        class="fixed inset-0 z-[999] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm px-4"
    >
        <div class="w-full max-w-2xl bg-white rounded-2xl shadow-2xl overflow-visible">
            
            <!-- modal header -->
            <div class="flex items-start justify-between gap-4 px-7 py-6 border-b border-gray-100 rounded-t-2xl">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M19 11h-6V5h-2v6H5v2h6v6h2v-6h6z"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-[24px] font-bold text-gray-900">
                            Add New Task
                        </h2>
                        <p class="text-[14px] text-gray-500 mt-1">
                            This task will be added to 
                            <span class="font-semibold text-blue-600">{{ $project->name }}</span>.
                        </p>
                    </div>
                </div>

                <button 
                    type="button" 
                    id="closeAddTaskModal"
                    class="w-10 h-10 rounded-xl text-gray-400 bg-gray-50 border border-gray-200 hover:text-red-500 hover:bg-red-50 hover:border-red-200 hover:scale-105 active:scale-95 flex items-center justify-center transition duration-200"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                        <path fill="currentColor" d="m12 10.6l4.95-4.95l1.4 1.4L13.4 12l4.95 4.95l-1.4 1.4L12 13.4l-4.95 4.95l-1.4-1.4L10.6 12L5.65 7.05l1.4-1.4z"/>
                    </svg>
                </button>
            </div>

            <!-- modal body -->
            <form action="{{ route('tasks.store') }}" method="POST">
                @csrf

                <input type="hidden" name="project_id" value="{{ $project->id }}">
                <input type="hidden" name="redirect_to" value="project_detail">

                <div class="px-7 py-6 space-y-5">
                    
                    <!-- task title -->
                    <div>
                        <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                            Task Title
                        </label>
                        <input 
                            type="text" 
                            name="title"
                            id="addTaskTitle"
                            placeholder="Enter a clear and descriptive task title..."
                            class="w-full h-12 border border-gray-200 rounded-xl px-4 text-[14px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    <!-- description -->
                    <div>
                        <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                            Description
                        </label>
                        <textarea 
                            name="description"
                            rows="4"
                            placeholder="Add more details about this task, its purpose, and any important notes..."
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-[14px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                        ></textarea>
                    </div>

                    <!-- project and status -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <!-- locked project -->
                        <div>
                            <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                                Project
                            </label>

                            <div class="w-full h-12 border border-gray-200 rounded-xl px-4 bg-gray-50 text-[14px] text-gray-700 flex items-center justify-between">
                                <span class="font-semibold truncate">
                                    {{ $project->name }}
                                </span>

                                <span class="text-[12px] text-blue-500 font-semibold">
                                    Auto selected
                                </span>
                            </div>
                        </div>

                        <!-- status -->
                        <div>
                            <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                                Status
                            </label>

                            <div class="tf-dropdown" data-dropdown>
                                <input type="hidden" name="status" value="pending" data-dropdown-input>

                                <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                                    <span data-dropdown-label>Pending</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                                        <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                                    </svg>
                                </button>

                                <div class="tf-dropdown-menu" data-dropdown-menu>
                                    <button type="button" class="tf-dropdown-option selected" data-dropdown-option data-value="pending" data-label="Pending">
                                        <span class="tf-option-indicator">✓</span>
                                        <span class="tf-option-label">Pending</span>
                                        <span class="tf-option-badge tf-badge-pending">
                                            <span class="tf-badge-dot tf-dot-pending"></span>
                                            Pending
                                        </span>
                                    </button>

                                    <button type="button" class="tf-dropdown-option" data-dropdown-option data-value="in_progress" data-label="In Progress">
                                        <span class="tf-option-indicator">✓</span>
                                        <span class="tf-option-label">In Progress</span>
                                        <span class="tf-option-badge tf-badge-in-progress">
                                            <span class="tf-badge-dot tf-dot-in-progress"></span>
                                            In Progress
                                        </span>
                                    </button>

                                    <button type="button" class="tf-dropdown-option" data-dropdown-option data-value="completed" data-label="Completed">
                                        <span class="tf-option-indicator">✓</span>
                                        <span class="tf-option-label">Completed</span>
                                        <span class="tf-option-badge tf-badge-completed">
                                            <span class="tf-badge-dot tf-dot-completed"></span>
                                            Completed
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- priority -->
                    <div>
                        <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                            Priority
                        </label>

                        <div class="tf-dropdown" data-dropdown>
                            <input type="hidden" name="priority" value="medium" data-dropdown-input>

                            <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                                <span data-dropdown-label>Medium</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                                </svg>
                            </button>

                            <div class="tf-dropdown-menu" data-dropdown-menu>
                                <button type="button" class="tf-dropdown-option" data-dropdown-option data-value="low" data-label="Low">
                                    <span class="tf-option-indicator">✓</span>
                                    <span class="tf-option-label">Low</span>
                                    <span class="tf-option-badge tf-badge-low">
                                        <span class="tf-badge-dot tf-dot-low"></span>
                                        Low
                                    </span>
                                </button>

                                <button type="button" class="tf-dropdown-option selected" data-dropdown-option data-value="medium" data-label="Medium">
                                    <span class="tf-option-indicator">✓</span>
                                    <span class="tf-option-label">Medium</span>
                                    <span class="tf-option-badge tf-badge-medium">
                                        <span class="tf-badge-dot tf-dot-medium"></span>
                                        Medium
                                    </span>
                                </button>

                                <button type="button" class="tf-dropdown-option" data-dropdown-option data-value="high" data-label="High">
                                    <span class="tf-option-indicator">✓</span>
                                    <span class="tf-option-label">High</span>
                                    <span class="tf-option-badge tf-badge-high">
                                        <span class="tf-badge-dot tf-dot-high"></span>
                                        High
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- due date -->
                    <div>
                        <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                            Due Date
                        </label>
                        <input 
                            type="date" 
                            name="due_date"
                            class="w-full h-12 border border-gray-200 rounded-xl px-4 text-[14px] text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>
                </div>

                <!-- modal footer -->
                <div class="flex items-center justify-end gap-4 px-7 py-5 bg-gray-50 border-t border-gray-100 rounded-b-2xl">
                    <button 
                        type="button"
                        id="cancelAddTaskModal"
                        class="tf-btn-cancel"
                    >
                        Cancel
                    </button>

                    <button 
                        type="submit"
                        class="px-7 py-3 rounded-xl bg-blue-500 text-white font-semibold hover:bg-blue-600 transition"
                    >
                        Save Task
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- view task modal -->
    <div 
        id="viewProjectTaskModal" 
        class="fixed inset-0 z-[1000] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm px-4"
    >
        <div class="w-full max-w-2xl bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="flex items-start justify-between gap-4 px-7 py-6 border-b border-gray-100">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M12 5c5.5 0 9.5 5 9.5 7s-4 7-9.5 7S2.5 14 2.5 12s4-7 9.5-7m0 2c-4.2 0-7.1 3.4-7.5 5c.4 1.6 3.3 5 7.5 5s7.1-3.4 7.5-5C19.1 10.4 16.2 7 12 7m0 2.5a2.5 2.5 0 1 1 0 5a2.5 2.5 0 0 1 0-5"/>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <h2 id="viewProjectTaskTitle" class="text-[24px] font-bold text-gray-900 truncate">
                            Task Title
                        </h2>
                        <p class="text-[14px] text-gray-500 mt-1">
                            Task details in this project.
                        </p>
                    </div>
                </div>

                <button 
                    type="button" 
                    id="closeViewProjectTaskModal"
                    class="w-10 h-10 rounded-xl text-gray-400 bg-gray-50 border border-gray-200 hover:text-red-500 hover:bg-red-50 hover:border-red-200 flex items-center justify-center transition"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                        <path fill="currentColor" d="m12 10.6l4.95-4.95l1.4 1.4L13.4 12l4.95 4.95l-1.4 1.4L12 13.4l-4.95 4.95l-1.4-1.4L10.6 12L5.65 7.05l1.4-1.4z"/>
                    </svg>
                </button>
            </div>

            <div class="px-7 py-6 space-y-6">
                <div>
                    <h3 class="text-[14px] font-semibold text-gray-700 mb-2">Description</h3>
                    <p id="viewProjectTaskDescription" class="text-[14px] text-gray-500 leading-relaxed bg-gray-50 border border-gray-100 rounded-xl p-4">
                        Task description
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="border border-gray-100 rounded-xl p-4 bg-white">
                        <p class="text-[13px] text-gray-400 mb-1">Project</p>
                        <h4 class="text-[15px] font-semibold text-gray-800">
                            {{ $project->name }}
                        </h4>
                    </div>

                    <div class="border border-gray-100 rounded-xl p-4 bg-white">
                        <p class="text-[13px] text-gray-400 mb-1">Due Date</p>
                        <h4 id="viewProjectTaskDueDate" class="text-[15px] font-semibold text-gray-800">-</h4>
                    </div>

                    <div class="border border-gray-100 rounded-xl p-4 bg-white">
                        <p class="text-[13px] text-gray-400 mb-2">Status</p>
                        <span id="viewProjectTaskStatus" class="inline-flex px-3 py-1 rounded-lg text-[13px] font-medium">
                            Pending
                        </span>
                    </div>

                    <div class="border border-gray-100 rounded-xl p-4 bg-white">
                        <p class="text-[13px] text-gray-400 mb-2">Priority</p>
                        <span id="viewProjectTaskPriority" class="inline-flex px-3 py-1 rounded-lg text-[13px] font-medium">
                            Medium
                        </span>
                    </div>

                    <div class="border border-gray-100 rounded-xl p-4 bg-white">
                        <p class="text-[13px] text-gray-400 mb-1">Created At</p>
                        <h4 id="viewProjectTaskCreatedAt" class="text-[15px] font-semibold text-gray-800">-</h4>
                    </div>

                    <div class="border border-gray-100 rounded-xl p-4 bg-white">
                        <p class="text-[13px] text-gray-400 mb-1">Updated At</p>
                        <h4 id="viewProjectTaskUpdatedAt" class="text-[15px] font-semibold text-gray-800">-</h4>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 px-7 py-5 bg-gray-50 border-t border-gray-100 rounded-b-2xl">
                <button 
                    type="button"
                    id="cancelViewProjectTaskModal"
                    class="tf-btn-cancel"
                >
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- edit task modal -->
    <div 
        id="editProjectTaskModal" 
        class="fixed inset-0 z-[1000] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm px-4"
    >
        <div class="w-full max-w-2xl bg-white rounded-2xl shadow-2xl overflow-visible">
            <div class="flex items-start justify-between gap-4 px-7 py-6 border-b border-gray-100 rounded-t-2xl">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-green-50 text-green-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M5 19h1.4l8.625-8.625l-1.4-1.4L5 17.6zm-2 2v-4.25L15.025 4.725q.3-.3.675-.462T16.5 4.1q.425 0 .813.163t.687.462l1.275 1.275q.3.3.462.688t.163.812q0 .4-.15.775t-.45.675L7.25 21z"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-[24px] font-bold text-gray-900">Edit Task</h2>
                        <p class="text-[14px] text-gray-500 mt-1">
                            Update task details for <span class="font-semibold text-blue-600">{{ $project->name }}</span>.
                        </p>
                    </div>
                </div>

                <button 
                    type="button" 
                    id="closeEditProjectTaskModal"
                    class="w-10 h-10 rounded-xl text-gray-400 bg-gray-50 border border-gray-200 hover:text-red-500 hover:bg-red-50 hover:border-red-200 flex items-center justify-center transition"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                        <path fill="currentColor" d="m12 10.6l4.95-4.95l1.4 1.4L13.4 12l4.95 4.95l-1.4 1.4L12 13.4l-4.95 4.95l-1.4-1.4L10.6 12L5.65 7.05l1.4-1.4z"/>
                    </svg>
                </button>
            </div>

            <form id="editProjectTaskForm" method="POST">
                @csrf
                @method('PUT')

                <input type="hidden" name="project_id" value="{{ $project->id }}">
                <input type="hidden" name="redirect_to" value="project_detail">

                <div class="px-7 py-6 space-y-5">
                    <div>
                        <label class="block text-[14px] font-semibold text-gray-700 mb-2">Task Title</label>
                        <input 
                            type="text" 
                            name="title"
                            id="editProjectTaskTitle"
                            class="w-full h-12 border border-gray-200 rounded-xl px-4 text-[14px] text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    <div>
                        <label class="block text-[14px] font-semibold text-gray-700 mb-2">Description</label>
                        <textarea 
                            name="description"
                            id="editProjectTaskDescription"
                            rows="4"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-[14px] text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                        ></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[14px] font-semibold text-gray-700 mb-2">Project</label>
                            <div class="w-full h-12 border border-gray-200 rounded-xl px-4 bg-gray-50 text-[14px] text-gray-700 flex items-center justify-between">
                                <span class="font-semibold truncate">{{ $project->name }}</span>
                                <span class="text-[12px] text-blue-500 font-semibold">Locked</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[14px] font-semibold text-gray-700 mb-2">Status</label>

                            <div class="tf-dropdown" data-dropdown>
                                <input type="hidden" name="status" id="editProjectTaskStatus" value="pending" data-dropdown-input>

                                <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                                    <span data-dropdown-label>Pending</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                                        <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                                    </svg>
                                </button>

                                <div class="tf-dropdown-menu" data-dropdown-menu>
                                    <button type="button" class="tf-dropdown-option selected" data-dropdown-option data-value="pending" data-label="Pending">
                                        <span class="tf-option-indicator">✓</span>
                                        <span class="tf-option-label">Pending</span>
                                        <span class="tf-option-badge tf-badge-pending"><span class="tf-badge-dot tf-dot-pending"></span>Pending</span>
                                    </button>

                                    <button type="button" class="tf-dropdown-option" data-dropdown-option data-value="in_progress" data-label="In Progress">
                                        <span class="tf-option-indicator">✓</span>
                                        <span class="tf-option-label">In Progress</span>
                                        <span class="tf-option-badge tf-badge-in-progress"><span class="tf-badge-dot tf-dot-in-progress"></span>In Progress</span>
                                    </button>

                                    <button type="button" class="tf-dropdown-option" data-dropdown-option data-value="completed" data-label="Completed">
                                        <span class="tf-option-indicator">✓</span>
                                        <span class="tf-option-label">Completed</span>
                                        <span class="tf-option-badge tf-badge-completed"><span class="tf-badge-dot tf-dot-completed"></span>Completed</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[14px] font-semibold text-gray-700 mb-2">Priority</label>

                        <div class="tf-dropdown" data-dropdown>
                            <input type="hidden" name="priority" id="editProjectTaskPriority" value="medium" data-dropdown-input>

                            <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                                <span data-dropdown-label>Medium</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                                </svg>
                            </button>

                            <div class="tf-dropdown-menu" data-dropdown-menu>
                                <button type="button" class="tf-dropdown-option" data-dropdown-option data-value="low" data-label="Low">
                                    <span class="tf-option-indicator">✓</span>
                                    <span class="tf-option-label">Low</span>
                                    <span class="tf-option-badge tf-badge-low"><span class="tf-badge-dot tf-dot-low"></span>Low</span>
                                </button>

                                <button type="button" class="tf-dropdown-option selected" data-dropdown-option data-value="medium" data-label="Medium">
                                    <span class="tf-option-indicator">✓</span>
                                    <span class="tf-option-label">Medium</span>
                                    <span class="tf-option-badge tf-badge-medium"><span class="tf-badge-dot tf-dot-medium"></span>Medium</span>
                                </button>

                                <button type="button" class="tf-dropdown-option" data-dropdown-option data-value="high" data-label="High">
                                    <span class="tf-option-indicator">✓</span>
                                    <span class="tf-option-label">High</span>
                                    <span class="tf-option-badge tf-badge-high"><span class="tf-badge-dot tf-dot-high"></span>High</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[14px] font-semibold text-gray-700 mb-2">Due Date</label>
                        <input 
                            type="date" 
                            name="due_date"
                            id="editProjectTaskDueDate"
                            class="w-full h-12 border border-gray-200 rounded-xl px-4 text-[14px] text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>
                </div>

                <div class="flex items-center justify-end gap-4 px-7 py-5 bg-gray-50 border-t border-gray-100 rounded-b-2xl">
                    <button 
                        type="button"
                        id="cancelEditProjectTaskModal"
                        class="tf-btn-cancel"
                    >
                        Cancel
                    </button>

                    <button 
                        type="submit"
                        class="px-7 py-3 rounded-xl bg-green-500 text-white font-semibold hover:bg-green-600 transition"
                    >
                        Update Task
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- delete task modal -->
    <div 
        id="deleteProjectTaskModal" 
        class="fixed inset-0 z-[1000] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm px-4"
    >
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="px-7 pt-7 pb-5 text-center">
                <div class="mx-auto w-16 h-16 rounded-full bg-red-50 text-red-500 flex items-center justify-center mb-5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M7 21q-.825 0-1.412-.587T5 19V6H4V4h5V3h6v1h5v2h-1v13q0 .825-.587 1.413T17 21zm2-4h2V8H9zm4 0h2V8h-2z"/>
                    </svg>
                </div>

                <h2 class="text-[24px] font-bold text-gray-900">
                    Delete Task?
                </h2>

                <p class="text-[14px] text-gray-500 mt-3 leading-relaxed">
                    Are you sure you want to delete this task? This action cannot be undone.
                </p>

                <div class="mt-4 bg-gray-50 border border-gray-100 rounded-xl px-4 py-3">
                    <p id="deleteProjectTaskTitle" class="text-[14px] font-semibold text-gray-700 truncate">
                        Task title
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3 px-7 py-5 bg-gray-50 border-t border-gray-100 rounded-b-2xl">
                <button 
                    type="button"
                    id="cancelDeleteProjectTaskModal"
                    class="tf-btn-cancel-danger"
                >
                    Cancel
                </button>

                <form id="deleteProjectTaskForm" method="POST" class="w-full">
                    @csrf
                    @method('DELETE')

                    <input type="hidden" name="project_id" value="{{ $project->id }}">
                    <input type="hidden" name="redirect_to" value="project_detail">

                    <button 
                        type="submit"
                        class="w-full px-5 py-3 rounded-xl bg-red-500 text-white font-semibold hover:bg-red-600 transition"
                    >
                        Delete Task
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const openAddTaskModalButtons = document.querySelectorAll('.openAddTaskModalButton');
        const addTaskModal = document.getElementById('addTaskModal');
        const closeAddTaskModal = document.getElementById('closeAddTaskModal');
        const cancelAddTaskModal = document.getElementById('cancelAddTaskModal');
        const addTaskTitle = document.getElementById('addTaskTitle');

        const viewProjectTaskModal = document.getElementById('viewProjectTaskModal');
        const closeViewProjectTaskModal = document.getElementById('closeViewProjectTaskModal');
        const cancelViewProjectTaskModal = document.getElementById('cancelViewProjectTaskModal');

        const editProjectTaskModal = document.getElementById('editProjectTaskModal');
        const closeEditProjectTaskModal = document.getElementById('closeEditProjectTaskModal');
        const cancelEditProjectTaskModal = document.getElementById('cancelEditProjectTaskModal');
        const editProjectTaskForm = document.getElementById('editProjectTaskForm');

        const deleteProjectTaskModal = document.getElementById('deleteProjectTaskModal');
        const cancelDeleteProjectTaskModal = document.getElementById('cancelDeleteProjectTaskModal');
        const deleteProjectTaskForm = document.getElementById('deleteProjectTaskForm');

        function showModal(modal) {
            modal?.classList.remove('hidden');
            modal?.classList.add('flex');
        }

        function hideModal(modal) {
            modal?.classList.add('hidden');
            modal?.classList.remove('flex');
        }

        function setDropdownValue(inputElement, value) {
            if (!inputElement) return;

            const dropdown = inputElement.closest('[data-dropdown]');
            if (!dropdown) return;

            const label = dropdown.querySelector('[data-dropdown-label]');
            const options = dropdown.querySelectorAll('[data-dropdown-option]');

            let selectedOption = null;

            options.forEach(function (option) {
                option.classList.remove('selected');

                if (option.dataset.value === value) {
                    selectedOption = option;
                }
            });

            if (selectedOption) {
                selectedOption.classList.add('selected');
                inputElement.value = selectedOption.dataset.value;

                if (label) {
                    label.textContent = selectedOption.dataset.label;
                }
            }
        }

        function closeTaskActionMenus() {
            document.querySelectorAll('.task-action-details[open]').forEach(function (details) {
                details.removeAttribute('open');
            });
        }

        openAddTaskModalButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                showModal(addTaskModal);

                setTimeout(function () {
                    addTaskTitle?.focus();
                }, 100);
            });
        });

        closeAddTaskModal?.addEventListener('click', function () {
            hideModal(addTaskModal);
        });

        cancelAddTaskModal?.addEventListener('click', function () {
            hideModal(addTaskModal);
        });

        addTaskModal?.addEventListener('click', function (event) {
            if (event.target === addTaskModal) {
                hideModal(addTaskModal);
            }
        });

        const projectDetailUrlParams = new URLSearchParams(window.location.search);
        if (projectDetailUrlParams.get('open') === 'add') {
            showModal(addTaskModal);

            setTimeout(function () {
                addTaskTitle?.focus();
            }, 100);

            projectDetailUrlParams.delete('open');

            const cleanQuery = projectDetailUrlParams.toString();
            const cleanUrl = window.location.pathname + (cleanQuery ? '?' + cleanQuery : '');

            window.history.replaceState({}, '', cleanUrl);
        }

        document.querySelectorAll('.viewProjectTaskButton').forEach(function (button) {
            button.addEventListener('click', function () {
                document.getElementById('viewProjectTaskTitle').textContent = button.dataset.title;
                document.getElementById('viewProjectTaskDescription').textContent = button.dataset.description;
                document.getElementById('viewProjectTaskDueDate').textContent = button.dataset.dueDate;
                document.getElementById('viewProjectTaskCreatedAt').textContent = button.dataset.createdAt;
                document.getElementById('viewProjectTaskUpdatedAt').textContent = button.dataset.updatedAt;

                const statusElement = document.getElementById('viewProjectTaskStatus');
                const priorityElement = document.getElementById('viewProjectTaskPriority');

                statusElement.className = 'inline-flex px-3 py-1 rounded-lg text-[13px] font-medium';
                priorityElement.className = 'inline-flex px-3 py-1 rounded-lg text-[13px] font-medium';

                if (button.dataset.status === 'completed') {
                    statusElement.textContent = 'Completed';
                    statusElement.classList.add('bg-green-50', 'text-green-600');
                } else if (button.dataset.status === 'in_progress') {
                    statusElement.textContent = 'In Progress';
                    statusElement.classList.add('bg-blue-50', 'text-blue-600');
                } else {
                    statusElement.textContent = 'Pending';
                    statusElement.classList.add('bg-gray-100', 'text-gray-600');
                }

                if (button.dataset.priority === 'high') {
                    priorityElement.textContent = 'High';
                    priorityElement.classList.add('bg-red-50', 'text-red-600');
                } else if (button.dataset.priority === 'medium') {
                    priorityElement.textContent = 'Medium';
                    priorityElement.classList.add('bg-orange-50', 'text-orange-600');
                } else {
                    priorityElement.textContent = 'Low';
                    priorityElement.classList.add('bg-green-50', 'text-green-600');
                }

                showModal(viewProjectTaskModal);
            });
        });

        closeViewProjectTaskModal?.addEventListener('click', function () {
            hideModal(viewProjectTaskModal);
        });

        cancelViewProjectTaskModal?.addEventListener('click', function () {
            hideModal(viewProjectTaskModal);
        });

        viewProjectTaskModal?.addEventListener('click', function (event) {
            if (event.target === viewProjectTaskModal) {
                hideModal(viewProjectTaskModal);
            }
        });

        document.querySelectorAll('.editProjectTaskButton').forEach(function (button) {
            button.addEventListener('click', function () {
                closeTaskActionMenus();

                editProjectTaskForm.action = button.dataset.action;

                document.getElementById('editProjectTaskTitle').value = button.dataset.title || '';
                document.getElementById('editProjectTaskDescription').value = button.dataset.description || '';
                document.getElementById('editProjectTaskDueDate').value = button.dataset.dueDate || '';

                setDropdownValue(document.getElementById('editProjectTaskStatus'), button.dataset.status || 'pending');
                setDropdownValue(document.getElementById('editProjectTaskPriority'), button.dataset.priority || 'medium');

                showModal(editProjectTaskModal);
            });
        });

        closeEditProjectTaskModal?.addEventListener('click', function () {
            hideModal(editProjectTaskModal);
        });

        cancelEditProjectTaskModal?.addEventListener('click', function () {
            hideModal(editProjectTaskModal);
        });

        editProjectTaskModal?.addEventListener('click', function (event) {
            if (event.target === editProjectTaskModal) {
                hideModal(editProjectTaskModal);
            }
        });

        document.querySelectorAll('.deleteProjectTaskButton').forEach(function (button) {
            button.addEventListener('click', function () {
                closeTaskActionMenus();

                deleteProjectTaskForm.action = button.dataset.action;
                document.getElementById('deleteProjectTaskTitle').textContent = button.dataset.title;

                showModal(deleteProjectTaskModal);
            });
        });

        cancelDeleteProjectTaskModal?.addEventListener('click', function () {
            hideModal(deleteProjectTaskModal);
        });

        deleteProjectTaskModal?.addEventListener('click', function (event) {
            if (event.target === deleteProjectTaskModal) {
                hideModal(deleteProjectTaskModal);
            }
        });

        document.addEventListener('click', function (event) {
            const clickedSummary = event.target.closest('.task-action-details > summary');
            const clickedInsideMenu = event.target.closest('.task-action-details');

            // kalau klik titik 3
            if (clickedSummary) {
                const currentDetails = clickedSummary.closest('.task-action-details');

                // tutup menu titik 3 lain
                document.querySelectorAll('.task-action-details[open]').forEach(function (details) {
                    if (details !== currentDetails) {
                        details.removeAttribute('open');
                    }
                });

                return;
            }

            // kalau klik di dalam menu Edit/Delete, jangan langsung tutup dari sini
            if (clickedInsideMenu) {
                return;
            }

            // kalau klik di luar menu, tutup semua
            closeTaskActionMenus();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeTaskActionMenus();
            }
        });

    </script>

    <style>
        summary::-webkit-details-marker {
            display: none;
        }
    </style>

</x-layouts.dashboard>