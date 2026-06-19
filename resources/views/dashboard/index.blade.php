<x-layouts.dashboard>
    @php
        $hour = now()->hour;

        $greeting = match (true) {
            $hour < 12 => 'Good Morning',
            $hour < 17 => 'Good Afternoon',
            default => 'Good Evening',
        };
    @endphp
    @php
        $completedPercentage = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0;
        $inProgressPercentage = $totalTasks > 0 ? round(($inProgressTasks / $totalTasks) * 100, 1) : 0;
        $pendingPercentage = $totalTasks > 0 ? round(($pendingTasks / $totalTasks) * 100, 1) : 0;
    @endphp

    @php
        $completionMessage = match(true) {
            $completionPercentage >= 80 => 'Excellent progress',
            $completionPercentage >= 50 => 'Good progress',
            $completionPercentage >= 25 => 'Keep going',
            default => 'Just getting started',
        };

        $deadlineMessage = match(true) {
            $upcomingDeadlines === 0 => 'Everything on track',
            $upcomingDeadlines <= 3 => 'Few deadlines ahead',
            default => 'Need attention',
        };
    @endphp

    <!-- welcome card -->
    <section class="bg-blue-50 border border-blue-100 rounded-2xl px-8 py-8 mb-7 relative overflow-hidden">
        <div class="relative z-10 max-w-full lg:max-w-[calc(100%-300px)]">
            @if (Auth::check())

                @php
                    $firstName = explode(' ', Auth::user()->name)[0];
                @endphp

                <h1 class="text-[32px] font-bold text-gray-900 leading-tight">
                    Welcome back, {{ $firstName }}
                </h1>

                <div class="flex flex-wrap gap-3 mt-5">

                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-xl text-sm text-gray-700 border">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-500" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M19 3H5c-1.1 0-2 .9-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5c0-1.1-.9-2-2-2m-9 14H7v-2h3zm7-4H7v-2h10zm0-4H7V7h10z"/>
                        </svg>
                        {{ $totalTasks }} Tasks
                    </span>

                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-xl text-sm text-gray-700 border">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-500" viewBox="0 0 24 24">
                            <path fill="currentColor" d="m10 15.17l9.19-9.19l1.41 1.42L10 18L3.4 11.4l1.42-1.41z"/>
                        </svg>
                        {{ $completedTasks }} Completed
                    </span>

                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-xl text-sm text-gray-700 border">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-500" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M10 4H2v16h20V6H12zm0 2l2 2h8v10H4V6z"/>
                        </svg>
                        {{ $totalProjects }} Projects
                    </span>

                </div>

            @endif

            <p class="text-[17px] text-gray-500 mt-3">
                {{ $greeting }}. Here's what's happening with your projects today.
            </p>
        </div>

        <div class="hidden lg:flex absolute right-2 inset-y-[2px] items-center">
            <img 
                src="{{ asset('img/decoration/potpaper.png') }}" 
                alt="pot paper" 
                class="h-full max-h-[1000px] object-contain"
            >
        </div>
    </section>

    <!-- stat cards -->
    <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-7">

        <a 
            href="{{ route('tasks.index') }}"
            class="group block bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-blue-200 transition duration-200"
        >
            <div class="flex items-center gap-5">
                <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-8 h-8"
                        viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="M19 3H5c-1.1 0-2 .9-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5c0-1.1-.9-2-2-2m-9 14H7v-2h3zm7-4H7v-2h10zm0-4H7V7h10z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-gray-500 text-[15px]">Total Tasks</p>
                    <h2 class="text-[32px] font-bold text-gray-900">{{ $totalTasks }}</h2>
                    <p class="text-[14px] text-gray-400">
                        Track all your tasks
                    </p>
                </div>
            </div>
        </a>

        <a 
            href="{{ route('tasks.index', ['status' => 'completed']) }}"
            class="group block bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-green-200 transition duration-200"
        >
            <div class="flex items-center gap-5">
                <div class="w-16 h-16 rounded-2xl bg-green-50 text-green-500 flex items-center justify-center group-hover:scale-110 transition">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-8 h-8"
                        viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="m10 15.17l9.19-9.19l1.41 1.42L10 18L3.4 11.4l1.42-1.41z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-gray-500 text-[15px]">Completed Tasks</p>
                    <h2 class="text-[32px] font-bold text-gray-900">{{ $completedTasks }}</h2>
                    <p class="text-[14px] text-green-500">
                        {{ $completionMessage }}
                    </p>
                </div>
            </div>
        </a>

        <a 
            href="{{ route('projects.index') }}"
            class="group block bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-blue-200 transition duration-200"
        >
            <div class="flex items-center gap-5">
                <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-500 flex items-center justify-center group-hover:scale-110 transition">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-8 h-8"
                        viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="M10 4H4v16h16V6h-8zm0 2h2l2 2h4v10H6V6z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-gray-500 text-[15px]">Active Projects</p>
                    <h2 class="text-[32px] font-bold text-gray-900">{{ $totalProjects }}</h2>
                    <p class="text-[14px] text-gray-400">
                        Manage your projects
                    </p>
                </div>
            </div>
        </a>

        <a 
            href="{{ route('tasks.index', ['quick_filter' => 'upcoming', 'sort' => 'due_date']) }}"
            class="group  block bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-orange-200 transition duration-200"
        >
            <div class="flex items-center gap-5">
                <div class="w-16 h-16 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center group-hover:scale-110 transition">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-8 h-8"
                        viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2m0 16H5V9h14z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-gray-500 text-[15px]">Upcoming Deadlines</p>
                    <h2 class="text-[32px] font-bold text-gray-900">{{ $upcomingDeadlines }}</h2>
                    <p class="text-[14px] text-orange-500">
                        {{ $deadlineMessage }}
                    </p>
                </div>
            </div>
        </a>

    </section>

    <!-- lower content -->
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-stretch">

        <!-- task progress -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm h-full xl:min-h-[520px] flex flex-col">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-[20px] font-bold text-gray-900">Task Progress</h2>

                <button class="border border-gray-200 rounded-lg px-4 py-2 text-[14px] text-gray-600">
                    This Week
                </button>
            </div>

            <div class="flex-1 flex flex-col items-center justify-center">
                <!-- fake donut chart -->
                <div class="tf-progress-chart tf-progress-chart-dashboard">
                    <svg class="tf-progress-ring" viewBox="0 0 120 120">
                        <circle class="tf-progress-track" cx="60" cy="60" r="45"/>

                        <circle
                            class="tf-progress-segment tf-progress-completed"
                            cx="60" cy="60" r="45" pathLength="100"
                            stroke-dasharray="{{ $completedPercentage }} 100"
                            stroke-dashoffset="0"
                        />

                        <circle
                            class="tf-progress-segment tf-progress-in-progress"
                            cx="60" cy="60" r="45" pathLength="100"
                            stroke-dasharray="{{ $inProgressPercentage }} 100"
                            stroke-dashoffset="-{{ $completedPercentage }}"
                        />

                        <circle
                            class="tf-progress-segment tf-progress-pending"
                            cx="60" cy="60" r="45" pathLength="100"
                            stroke-dasharray="{{ $pendingPercentage }} 100"
                            stroke-dashoffset="-{{ $completedPercentage + $inProgressPercentage }}"
                        />
                    </svg>

                    <div class="tf-progress-center">
                        <h3 class="text-[34px] font-bold text-gray-900">
                            {{ $completedPercentage }}%
                        </h3>
                        <p class="text-[13px] text-gray-500">Completed</p>
                    </div>

                    <div class="tf-progress-tooltip tf-tooltip-completed">
                        Completed: {{ $completedPercentage }}%
                    </div>

                    <div class="tf-progress-tooltip tf-tooltip-in-progress">
                        In Progress: {{ $inProgressPercentage }}%
                    </div>

                    <div class="tf-progress-tooltip tf-tooltip-pending">
                        Pending: {{ $pendingPercentage }}%
                    </div>
                </div>

                <div class="w-full mt-8 space-y-4">
                    <a
                        href="{{ route('tasks.index', ['status' => 'completed']) }}"
                        class="flex items-center justify-between hover:text-green-600 transition"
                    >
                        <div class="flex items-center gap-3">
                            <span class="w-3 h-3 bg-green-500 rounded-full"></span> 
                            <span class="text-[15px] text-gray-700">Completed</span>
                        </div>
                        <span class="text-[15px] font-medium text-gray-800">{{ $completedPercentage }}%</span>
                    </a>

                    <a
                        href="{{ route('tasks.index', ['status' => 'in_progress']) }}"
                        class="flex items-center justify-between hover:text-blue-600 transition"
                    >
                        <div class="flex items-center gap-3">
                            <span class="w-3 h-3 bg-blue-500 rounded-full"></span>
                            <span class="text-[15px] text-gray-700">In Progress</span>
                        </div>
                        <span class="text-[15px] font-medium text-gray-800">{{ $inProgressPercentage }}%</span>
                    </a>

                    <a
                        href="{{ route('tasks.index', ['status' => 'pending']) }}"
                        class="flex items-center justify-between hover:text-gray-700 transition"
                    >
                        <div class="flex items-center gap-3">
                            <span class="w-3 h-3 bg-gray-300 rounded-full"></span>
                            <span class="text-[15px] text-gray-700">Pending</span>
                        </div>
                        <span class="text-[15px] font-medium text-gray-800">{{ $pendingPercentage }}%</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- recent tasks -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm h-full xl:min-h-[520px] flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-[20px] font-bold text-gray-900">Recent Tasks</h2>

                <a 
                    href="{{ route('tasks.index', ['quick_filter' => 'recent', 'sort' => 'latest']) }}" 
                    class="text-[14px] text-blue-500 font-medium hover:text-blue-600 transition"
                >
                    View All
                </a>
            </div>

            <div class="flex flex-1 flex-col justify-center divide-y divide-gray-100">
                @forelse ($recentTasks as $task)
                    @php
                        $priorityClass = match($task->priority) {
                            'high' => 'bg-red-50 text-red-500',
                            'medium' => 'bg-orange-50 text-orange-500',
                            default => 'bg-green-50 text-green-500',
                        };

                        $priorityLabel = ucfirst($task->priority);

                        $taskIconClass = match($task->status) {
                            'completed' => 'bg-green-50 text-green-500',
                            'in_progress' => 'bg-blue-50 text-blue-500',
                            default => 'bg-gray-100 text-gray-500',
                        };

                    @endphp

                    <div class="flex min-h-[76px] items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                        <div class="flex items-center gap-4 min-w-0">
                            <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl {{ $taskIconClass }}">

                                @if ($task->status === 'completed')
                                    <svg class="h-6 w-6" viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                            d="m10 15.17l9.19-9.19l1.41 1.42L10 18L3.4 11.4l1.42-1.41z"/>
                                    </svg>

                                @elseif ($task->status === 'in_progress')
                                    <svg class="h-6 w-6" viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                            d="M12 2a10 10 0 1 0 10 10h-2a8 8 0 1 1-8-8z"/>
                                    </svg>

                                @else
                                    <svg class="h-6 w-6" viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                            d="M19 3H5c-1.1 0-2 .9-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5c0-1.1-.9-2-2-2m-9 14H7v-2h3zm7-4H7v-2h10zm0-4H7V7h10z"/>
                                    </svg>
                                @endif

                            </div>

                            <div class="min-w-0">
                                <h3 class="text-[15px] font-semibold text-gray-900 truncate">
                                    {{ $task->title }}
                                </h3>

                                <p class="text-[13px] text-gray-500 truncate">
                                    {{ $task->project->name ?? 'No project' }}
                                </p>
                            </div>
                        </div>

                        <span class="{{ $priorityClass }} px-3 py-1 rounded-lg text-[13px] flex-shrink-0">
                            {{ $priorityLabel }}
                        </span>
                    </div>
                @empty
                    <div class="flex flex-1 flex-col items-center justify-center text-center py-8">
                        <p class="text-[14px] text-gray-500">
                            No recent tasks yet.
                        </p>

                        <a 
                            href="{{ route('tasks.index') }}"
                            class="inline-flex mt-4 px-5 py-2.5 rounded-xl bg-blue-500 text-white text-[14px] font-semibold hover:bg-blue-600 transition"
                        >
                            Create Task
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- upcoming deadlines -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm h-full xl:min-h-[520px] flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-[20px] font-bold text-gray-900">Upcoming Deadlines</h2>

                <a 
                    href="{{ route('tasks.index', ['quick_filter' => 'upcoming', 'sort' => 'due_date']) }}" 
                    class="text-[14px] text-blue-500 font-medium hover:text-blue-600 transition"
                >
                    View All
                </a>
            </div>

            <div class="flex flex-1 flex-col justify-center divide-y divide-gray-100">
                @forelse ($upcomingTasks as $task)
                    @php

                        $daysLeft = (int) now()->diffInDays($task->due_date, false);

                        $deadlineText = match (true) {
                            $daysLeft < 0 => 'Overdue',
                            $daysLeft === 0 => 'Today',
                            $daysLeft === 1 => 'Tomorrow',
                            default => $daysLeft . ' days left',
                        };

                        $deadlineColor = match (true) {
                            $daysLeft < 0 => 'text-red-600',
                            $daysLeft <= 2 => 'text-orange-500',
                            default => 'text-gray-500',
                        };

                        $iconClass = match($task->priority) {
                            'high' => 'bg-red-50 text-red-500',
                            'medium' => 'bg-orange-50 text-orange-500',
                            default => 'bg-blue-50 text-blue-500',
                        };
                    @endphp

                        <div class="flex min-h-[108px] flex-col justify-center py-4 first:pt-0 last:pb-0">

                            <div class="flex items-start justify-between gap-4">

                                <div class="flex gap-3 min-w-0">

                                    <div class="w-12 h-12 {{ $iconClass }} rounded-xl flex items-center justify-center flex-shrink-0">

                                        @if($task->priority === 'high')
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="w-6 h-6"
                                                viewBox="0 0 24 24">
                                                <path fill="currentColor"
                                                    d="M13 3L4 14h6l-1 7l9-11h-6z"/>
                                            </svg>
                                        @elseif($task->priority === 'medium')
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="w-6 h-6"
                                                viewBox="0 0 24 24">
                                                <path fill="currentColor"
                                                    d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2m0 16H5V9h14z"/>
                                            </svg>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="w-6 h-6"
                                                viewBox="0 0 24 24">
                                                <path fill="currentColor"
                                                    d="m10 15.17l9.19-9.19l1.41 1.42L10 18L3.4 11.4l1.42-1.41z"/>
                                            </svg>
                                        @endif

                                    </div>

                                    <div class="min-w-0">

                                        <h3 class="font-semibold text-gray-900 truncate">
                                            {{ $task->title }}
                                        </h3>

                                        <p class="text-sm text-gray-500">
                                            {{ $task->project->name ?? 'No Project' }}
                                        </p>

                                        <div class="flex items-center gap-2 mt-2">

                                            <span class="px-2 py-1 rounded-lg text-xs {{ $iconClass }}">
                                                {{ ucfirst($task->priority) }}
                                            </span>

                                            <span class="px-2 py-1 rounded-lg text-xs bg-gray-100 text-gray-600">
                                                {{ ucfirst(str_replace('_',' ',$task->status)) }}
                                            </span>

                                        </div>

                                        <p class="text-sm text-gray-400 mt-2">
                                            Due:
                                            {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}
                                        </p>

                                    </div>

                                </div>

                                <div class="text-right flex-shrink-0">

                                    <p class="font-semibold {{ $deadlineColor }}">
                                        {{ $deadlineText }}
                                    </p>

                                </div>

                            </div>

                        </div>
                @empty
                    <div class="text-center py-8">
                        <p class="text-[14px] text-gray-500">
                            No upcoming deadlines.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>

    </section>

    <section class="grid grid-cols-1 xl:grid-cols-2 gap-6 mt-6">
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-[20px] font-bold text-gray-900">Recent Projects</h2>

                <a href="{{ route('projects.index') }}" class="text-[14px] text-blue-500 font-medium hover:text-blue-600 transition">
                    View All
                </a>
            </div>

            <!-- recent projects -->
            <div class="space-y-3">
                @forelse ($recentProjects as $project)
                    @php
                        $projectStatusClass = match($project->status) {
                            'completed' => 'bg-green-50 text-green-600',
                            'in_progress' => 'bg-blue-50 text-blue-600',
                            default => 'bg-gray-100 text-gray-600',
                        };
                    @endphp

                    <a
                        href="{{ route('projects.show', $project) }}"
                        class="flex items-center justify-between gap-4 rounded-xl border border-gray-100 px-4 py-3 hover:border-blue-200 hover:bg-blue-50/40 transition"
                    >
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-500">
                                <svg class="h-6 w-6" viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="M10 4l2 2h8a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/>
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <h3 class="text-[15px] font-semibold text-gray-900 truncate">
                                    {{ $project->name }}
                                </h3>

                                <p class="text-[13px] text-gray-500 truncate">
                                    {{ $project->description ?: 'No description' }}
                                </p>
                            </div>
                        </div>

                        <span class="{{ $projectStatusClass }} px-3 py-1 rounded-lg text-[12px] flex-shrink-0">
                            {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                        </span>
                    </a>
                @empty
                    <div class="text-center py-8">
                        <p class="text-[14px] text-gray-500">No recent projects yet.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
            <h2 class="text-[20px] font-bold text-gray-900 mb-6">Activity Timeline</h2>
            <!-- Activity Timeline -->
            <div class="space-y-5">
                @forelse ($recentTasks->take(4) as $task)
                    @php
                        $activityIconClass = match($task->status) {
                            'completed' => 'bg-green-50 text-green-500',
                            'in_progress' => 'bg-blue-50 text-blue-500',
                            default => 'bg-gray-100 text-gray-500',
                        };

                        $activityText = match($task->status) {
                            'completed' => 'completed a task',
                            'in_progress' => 'is working on a task',
                            default => 'created a task',
                        };
                    @endphp

                    <div class="relative flex gap-3">
                        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl {{ $activityIconClass }}">
                            @if ($task->status === 'completed')
                                <svg class="h-5 w-5" viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="m10 15.17l9.19-9.19l1.41 1.42L10 18L3.4 11.4l1.42-1.41z"/>
                                </svg>
                            @elseif ($task->status === 'in_progress')
                                <svg class="h-5 w-5" viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="M12 2a10 10 0 1 0 10 10h-2a8 8 0 1 1-8-8z"/>
                                </svg>
                            @else
                                <svg class="h-5 w-5" viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="M19 3H5c-1.1 0-2 .9-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5c0-1.1-.9-2-2-2m-9 14H7v-2h3zm7-4H7v-2h10zm0-4H7V7h10z"/>
                                </svg>
                            @endif
                        </div>

                        <div class="min-w-0">
                            <p class="text-[14px] text-gray-700">
                                You {{ $activityText }}
                            </p>

                            <p class="text-[15px] font-semibold text-gray-900 truncate">
                                {{ $task->title }}
                            </p>

                            <p class="text-[13px] text-gray-400">
                                {{ $task->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <p class="text-[14px] text-gray-500">No recent activity yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

</x-layouts.dashboard>
