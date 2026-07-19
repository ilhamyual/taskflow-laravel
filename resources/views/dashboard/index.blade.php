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

    @php
        $taskGrowthColor = $taskGrowth >= 0
            ? 'text-green-500'
            : 'text-red-500';

        $taskGrowthIcon = $taskGrowth >= 0
            ? '↑'
            : '↓';
    @endphp

    @php
    $completedGrowthColor = $completedGrowth >= 0
        ? 'text-green-500'
        : 'text-red-500';

    $completedGrowthIcon =
        $completedGrowth >= 0
            ? '↑'
            : '↓';
    @endphp

    @php
    $projectGrowthColor = $projectGrowth >= 0
        ? 'text-green-500'
        : 'text-red-500';

    $projectGrowthIcon =
        $projectGrowth >= 0
            ? '↑'
            : '↓';
    @endphp

    @php
    $deadlineGrowthColor =
        $deadlineGrowth >= 0
            ? 'text-red-500'
            : 'text-green-500';

    $deadlineGrowthIcon =
        $deadlineGrowth >= 0
            ? '↑'
            : '↓';
    @endphp

    <!-- welcome card -->
    <section class="bg-blue-50 border border-blue-100 rounded-2xl p-6 mb-7 relative overflow-hidden shadow-sm">
        <div class="relative z-10 max-w-full lg:max-w-[calc(100%-300px)]">
            @if (Auth::check())

                @php
                    $firstName = explode(' ', Auth::user()->name)[0];
                @endphp

                <h1 class="text-[32px] font-bold text-gray-900 leading-tight">
                    Welcome back, {{ $firstName }}
                </h1>

                <div class="flex flex-wrap gap-3 mt-5">

                    <span class="inline-flex items-center gap-2 px-3.5 py-2 bg-gray-50 rounded-xl text-[13px] font-medium text-gray-700 border border-gray-100">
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

            <p class="text-[15px] text-gray-500 mt-2">
                {{ $greeting }}, {{ $firstName }}. Here's an overview of your work and projects today.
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

    <!-- stat cards percobaan -->
    <section class="w-full mb-7">
        <div class="grid w-full grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

            <!-- total task -->
            <a
                href="{{ route('tasks.index') }}"
                class="group block bg-white border border-gray-200 rounded-2xl p-4 shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-blue-200 transition duration-200">

                <!-- HEADER -->
                <div class="flex items-center justify-between">

                    <!-- kiri -->
                    <div class="flex items-start gap-4">

                        <div
                            class="w-14 h-14 rounded-2xl
                            bg-blue-50 text-blue-500
                            flex items-center justify-center p-3">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-full" viewBox="0 0 24 24">
                                <path d="M0 0h24v24H0z" fill="none" />
                                <g fill="none">
                                    <path d="m12.593 23.258l-.011.002l-.071.035l-.02.004l-.014-.004l-.071-.035q-.016-.005-.024.005l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.017-.018m.265-.113l-.013.002l-.185.093l-.01.01l-.003.011l.018.43l.005.012l.008.007l.201.093q.019.005.029-.008l.004-.014l-.034-.614q-.005-.018-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.004-.011l.017-.43l-.003-.012l-.01-.01z" />
                                    <path fill="currentColor" d="M16 3a3 3 0 0 1 2.995 2.824L19 6v10h.75c.647 0 1.18.492 1.244 1.122l.006.128V19a3 3 0 0 1-2.824 2.995L18 22H8a3 3 0 0 1-2.995-2.824L5 19V9H3.25a1.25 1.25 0 0 1-1.244-1.122L2 7.75V6a3 3 0 0 1 2.824-2.995L5 3zm0 2H7v14a1 1 0 1 0 2 0v-1.75c0-.69.56-1.25 1.25-1.25H17V6a1 1 0 0 0-1-1m3 13h-8v1c0 .35-.06.687-.17 1H18a1 1 0 0 0 1-1zm-7-6a1 1 0 1 1 0 2h-2a1 1 0 1 1 0-2zm2-4a1 1 0 1 1 0 2h-4a1 1 0 0 1 0-2zM5 5a1 1 0 0 0-.993.883L4 6v1h1z" />
                                </g>
                            </svg>

                        </div>

                        <div>

                            <p class="text-sm text-gray-500">
                                Total Tasks
                            </p>

                            <h2 class="text-4xl font-bold mt-1">
                                {{ $totalTasks }}
                            </h2>

                        </div>

                    </div>

                    <!-- kanan -->
                    <div class="h-full flex items-center justify-center ">
                        <svg
                            id="taskSparkline"
                            class="w-28 h-10 text-blue-500"
                            viewBox="0 0 120 44">

                            <path
                                id="taskSparklinePath"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="3"
                                stroke-linecap="round"
                            />

                        </svg>
                    </div>


                </div>

                <!-- FOOTER -->
                <div class="flex items-center gap-3 mt-7">

                    <span class="{{ $taskGrowthColor }} font-semibold text-sm">

                        {{ $taskGrowth >= 0 ? '↑' : '↓' }}
                        {{ abs($taskGrowth) }}%

                    </span>

                    <span class="text-gray-400 text-sm">

                        from last month

                    </span>

                </div>

            </a>
            
            <!--Completed Tasks -->
            <a href="{{ route('tasks.index', ['status' => 'completed']) }}" class="group block bg-white border border-gray-200 rounded-2xl p-4 shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-green-200 transition duration-200">

                <!-- HEADER -->
                <div class="flex items-center justify-between">

                    <!-- kiri -->
                    <div class="flex items-start gap-4">

                        <div
                            class="w-14 h-14 rounded-2xl
                            bg-green-50 text-green-500
                            flex items-center justify-center p-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-full" viewBox="0 0 24 24">
                                    <path d="M0 0h24v24H0z" fill="none" />
                                    <path fill="currentColor" d="M19 9.09V6c0-.55-.45-1-1-1h-3.09L12.7 2.79a.996.996 0 0 0-1.41 0L9.08 5H5.99c-.55 0-1 .45-1 1v3.09L2.78 11.3a.996.996 0 0 0 0 1.41l2.21 2.21v3.09c0 .55.45 1 1 1h3.09l2.21 2.21c.2.2.45.29.71.29s.51-.1.71-.29l2.21-2.21h3.09c.55 0 1-.45 1-1v-3.09l2.21-2.21a.996.996 0 0 0 0-1.41l-2.21-2.21Zm-1.71 4.71a1 1 0 0 0-.29.71v2.5h-2.5c-.27 0-.52.11-.71.29L12 19.09l-1.79-1.79a1 1 0 0 0-.71-.29H7v-2.5c0-.27-.11-.52-.29-.71l-1.79-1.79l1.79-1.79A1 1 0 0 0 7 9.51v-2.5h2.5c.27 0 .52-.11.71-.29L12 4.93l1.79 1.79c.19.19.44.29.71.29H17v2.5c0 .27.11.52.29.71l1.79 1.79z" />
                                    <path fill="currentColor" d="m11 12.59l-1.29-1.3l-1.42 1.42l2.71 2.7l4.71-4.7l-1.42-1.42z" />
                                </svg>
                        </div>

                        <div>

                            <p class="text-sm text-gray-500">
                                Completed Tasks
                            </p>

                            <h2 class="text-4xl font-bold mt-1">
                                {{ $completedTasks }}
                            </h2>

                        </div>

                    </div>

                    <!-- kanan -->
                    <div class="h-full flex items-center justify-center ">
                        <svg
                            class="w-28 h-10 text-green-500"
                            viewBox="0 0 120 44">

                            <path
                                id="completedSparklinePath"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="3"
                                stroke-linecap="round"
                            />

                        </svg>

                    </div>

                </div>

                <!-- FOOTER -->
                <div class="flex items-center gap-3 mt-7">

                    <span class="{{ $completedGrowthColor }} font-semibold text-sm">

                        {{ $completedGrowth >= 0 ? '↑' : '↓' }}

                        {{ abs($completedGrowth) }}%

                    </span>

                    <span class="text-gray-400 text-sm">

                        from last month

                    </span>

                </div>

            </a>
            
            <!-- Active Projects -->
            <a href="{{ route('projects.index') }}" class="group block bg-white border border-gray-200 rounded-2xl p-4 shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-indigo-200 transition duration-200">

                <!-- HEADER -->
                <div class="flex items-center justify-between">

                    <!-- kiri -->
                    <div class="flex items-start gap-4">

                        <div
                            class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-500 flex items-center justify-center p-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-full" viewBox="0 0 24 24">
                                    <path d="M0 0h24v24H0z" fill="none" />
                                    <path fill="currentColor" d="M2 20V4h8l2 2h10v14zm2-2h16V8h-8.825l-2-2H4zm0 0V6z" />
                                </svg>
                        </div>

                        <div>

                            <p class="text-sm text-gray-500">
                                Active Projects
                            </p>

                            <h2 class="text-4xl font-bold mt-1">
                                {{ $totalProjects }}
                            </h2>

                        </div>

                    </div>

                    <!-- kanan -->
                    <div class="h-full flex items-center justify-center ">
                        <svg
                            class="w-28 h-10 text-indigo-500"
                            viewBox="0 0 120 44">

                            <path
                                id="projectSparklinePath"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="3"
                                stroke-linecap="round"
                            />

                        </svg>
                    </div>

                </div>

                <!-- FOOTER -->
                <div class="flex items-center gap-3 mt-7">

                    <span class="{{ $projectGrowthColor }} font-semibold text-sm">

                        {{ $projectGrowth >= 0 ? '↑' : '↓' }}

                        {{ abs($projectGrowth) }}%

                    </span>

                    <span class="text-gray-400 text-sm">

                        from last month

                    </span>

                </div>

            </a>
            
            <!-- Upcoming Deadlines -->
            <a href="{{ route('tasks.index', ['quick_filter' => 'upcoming', 'sort' => 'due_date']) }}" class="group  block bg-white border border-gray-200 rounded-2xl p-4 shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-orange-200 transition duration-200">

                <!-- HEADER -->
                <div class="flex items-center justify-between">

                    <!-- kiri -->
                    <div class="flex items-start gap-4">

                        <div
                            class="w-14 h-14 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center p-3">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-full" viewBox="0 0 24 24">
                                <path d="M0 0h24v24H0z" fill="none" />
                                <path fill="currentColor" d="M19 4h-2V3a1 1 0 0 0-2 0v1H9V3a1 1 0 0 0-2 0v1H5a3 3 0 0 0-3 3v12a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3m1 15a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-7h16Zm0-9H4V7a1 1 0 0 1 1-1h2v1a1 1 0 0 0 2 0V6h6v1a1 1 0 0 0 2 0V6h2a1 1 0 0 1 1 1Z" />
                            </svg>


                        </div>

                        <div>

                            <p class="text-sm text-gray-500">
                                Upcoming Deadlines
                            </p>

                            <h2 class="text-4xl font-bold mt-1">
                                {{ $upcomingDeadlines }}
                            </h2>

                        </div>

                    </div>

                    <!-- kanan -->
                    <div class="h-full flex items-center justify-center ">
                        <svg
                            class="w-28 h-10 text-orange-500"
                            viewBox="0 0 120 44">

                            <path
                                id="deadlineSparklinePath"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="3"
                                stroke-linecap="round"
                            />

                        </svg>
                    </div>

                </div>

                <!-- FOOTER -->
                <div class="flex items-center gap-3 mt-7">

                    <span class="{{ $deadlineGrowthColor }} font-semibold text-sm">

                        {{ $deadlineGrowthIcon >= 0 ? '↑' : '↓' }}

                        {{ abs($deadlineGrowth) }}%

                    </span>

                    <span class="text-gray-400 text-sm">

                        from last month

                    </span>

                </div>

            </a>
        </div>

    </section>


    <!-- premium dashboard content -->
    <section class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-stretch">

        <!-- task progress -->
        <div class="order-1 bg-white border border-gray-200 rounded-lg p-6 shadow-sm h-full xl:col-span-4 xl:min-h-[430px] flex flex-col">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-[20px] font-bold text-gray-900">Task Progress</h2>

                <button class="border border-gray-200 rounded-lg px-4 py-2 text-[14px] text-gray-600">
                    This Week
                </button>
            </div>

            <div class="flex-1 flex flex-col items-center justify-center">
                <!-- interactive donut chart -->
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

        <!-- recent projects -->
        <div class="order-4 bg-white border border-gray-200 rounded-lg p-6 shadow-sm h-full xl:col-span-6 xl:min-h-[430px] flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-[20px] font-bold text-gray-900">Active Projects</h2>

                <a href="{{ route('projects.index') }}" class="text-[14px] text-blue-500 font-medium hover:text-blue-600 transition">
                    View All
                </a>
            </div>

            <div class="flex flex-1 flex-col">
                @forelse ($recentProjects as $project)
                    @php
                        $projectProgress = $project->tasks_count > 0
                            ? round(($project->completed_tasks_count / $project->tasks_count) * 100)
                            : 0;
                        $projectStatusClass = match($project->status) {
                            'completed' => 'bg-green-50 text-green-600',
                            'in_progress' => 'bg-blue-50 text-blue-600',
                            default => 'bg-gray-100 text-gray-600',
                        };

                        $projectStatusLabel = match ($project->status) {
                            'completed' => 'Completed',
                            'in_progress' => 'In Progress',
                            'pending' => 'Pending',
                            default => ucfirst(str_replace('_', ' ', $project->status)),
                        };

                        $projectIconClass = match($project->status) {
                            'completed' => 'bg-green-50 text-green-600',
                            'in_progress' => 'bg-blue-50 text-blue-600',
                            default => 'bg-orange-50 text-orange-500',
                        };

                        $projectProgressClass = match (true) {
                            $project->tasks_count === 0 => 'bg-gray-300',
                            $projectProgress >= 70 => 'bg-green-500',
                            $projectProgress >= 40 => 'bg-blue-500',
                            $projectProgress >= 20 => 'bg-orange-400',
                            default => 'bg-red-500',
                        };

                    @endphp

                    <a
                        href="{{ route('projects.show', $project) }}"
                        class="group flex flex-col gap-3 border-b border-gray-100 py-4
                            first:pt-0 last:border-b-0 last:pb-0
                            md:grid md:grid-cols-[minmax(0,1.35fr)_minmax(150px,0.9fr)_auto_auto]
                            md:items-center md:gap-4"
                    >
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center
                                        rounded-lg {{ $projectIconClass }}">

                                @if ($project->status === 'completed')
                                    <svg class="h-6 w-6" viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                            d="m9 16.17l-4.17-4.17l-1.42 1.41L9 19L21 7l-1.41-1.41z"/>
                                    </svg>

                                @elseif ($project->status === 'in_progress')
                                    <svg class="h-6 w-6" viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                            d="M12 2a10 10 0 1 0 10 10h-2a8 8 0 1 1-8-8z"/>
                                    </svg>

                                @else
                                    <svg class="h-6 w-6" viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                            d="M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2m-9 14H7v-2h3zm7-4H7v-2h10zm0-4H7V7h10z"/>
                                    </svg>
                                @endif
                            </div>

                            <div class="min-w-0">
                                <h3 class="truncate text-[15px] font-semibold text-gray-900
                                        transition-colors group-hover:text-blue-600">
                                    {{ $project->name }}
                                </h3>

                                <div class="mt-1 flex min-w-0 items-center gap-2 text-[12px] text-gray-500">
                                    <span class="truncate">
                                        {{ $project->description ?: 'No description' }}
                                    </span>

                                    <span class="h-1 w-1 flex-shrink-0 rounded-full bg-gray-300"></span>

                                    <span class="flex-shrink-0">
                                        {{ $project->tasks_count }} tasks
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-gray-100">
                                <div
                                    class="h-full rounded-full transition-all duration-500 {{ $projectProgressClass }}"
                                    style="width: {{ $projectProgress }}%"
                                ></div>
                            </div>

                            <span class="w-10 text-right text-[13px] font-medium text-gray-700">
                                {{ $projectProgress }}%
                            </span>
                        </div>
                        <span class="{{ $projectStatusClass }} inline-flex min-w-[88px]
                                    flex-shrink-0 items-center justify-center rounded-md
                                    px-3 py-1.5 text-[12px] font-medium whitespace-nowrap">
                            {{ $projectStatusLabel }}
                        </span>

                        <span
                            class="hidden h-8 w-8 items-center justify-center text-gray-400
                                transition-all group-hover:translate-x-0.5
                                group-hover:text-blue-500 lg:flex"
                            title="Open project"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="m9.29 6.71l1.42-1.42L17.41 12l-6.7 6.71l-1.42-1.42L14.59 12z"/>
                            </svg>
                        </span>
                    </a>
                @empty
                    <div class="text-center py-8">
                        <p class="text-[14px] text-gray-500">No recent projects yet.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- recent tasks -->
        <div class="order-2 bg-white border border-gray-200 rounded-lg p-6 shadow-sm h-full xl:col-span-4 xl:min-h-[430px] flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-[20px] font-bold text-gray-900">Recent Tasks</h2>

                <a 
                    href="{{ route('tasks.index', ['quick_filter' => 'recent', 'sort' => 'latest']) }}" 
                    class="text-[14px] text-blue-500 font-medium hover:text-blue-600 transition"
                >
                    View All
                </a>
            </div>

            <div class="flex flex-1 flex-col divide-y divide-gray-100">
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

                        $statusClass = match($task->status) {
                            'completed' => 'bg-green-50 text-green-600',
                            'in_progress' => 'bg-blue-50 text-blue-600',
                            default => 'bg-gray-100 text-gray-600',
                        };

                        $statusLabel = ucfirst(str_replace('_', ' ', $task->status));

                    @endphp

                    <div class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-3 -mx-2 rounded-xl px-2 py-3.5 transition hover:bg-gray-50 first:pt-0 last:pb-0">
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

                        <div class="flex flex-col items-end gap-2 flex-shrink-0">
                            <span class="{{ $priorityClass }} min-w-[72px] text-center px-3 py-1 rounded-lg text-[12px] font-medium">
                                {{ $priorityLabel }}
                            </span>

                            <span class="{{ $statusClass }} min-w-[72px] text-center px-3 py-1 rounded-lg text-[12px] font-medium">
                                {{ $statusLabel }}
                            </span>
                        </div>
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

        <div class="order-3 bg-white border border-gray-200 rounded-lg
            shadow-sm overflow-hidden h-full xl:col-span-4
            xl:min-h-[430px] flex flex-col">
            <div class="flex items-center justify-between px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-gray-900">Activity Timeline</h2>

                <span class="text-[12px] text-gray-400">
                    Latest updates
                </span>
            </div>

            <!-- Activity Timeline -->
            <div class="relative mx-6 flex-1 space-y-1 pb-5
            before:absolute before:left-5 before:top-3
            before:bottom-3 before:w-px before:bg-gray-100">
                @forelse ($recentActivities->take(5) as $activity)
                    @php
                        $activityIconClass = match (true) {
                            $activity['type'] === 'project' => 'bg-indigo-50 text-indigo-500',
                            $activity['status'] === 'completed' => 'bg-green-50 text-green-500',
                            $activity['status'] === 'in_progress' => 'bg-blue-50 text-blue-500',
                            default => 'bg-gray-100 text-gray-500',
                        };

                        $activityText = match (true) {
                            $activity['type'] === 'project' => 'created a project',
                            $activity['status'] === 'completed' => 'completed a task',
                            $activity['status'] === 'in_progress' => 'is working on a task',
                            default => 'created a task',
                        };
                    @endphp

                    <div class="relative flex gap-3 rounded-lg px-2 py-3 transition hover:bg-gray-50">
                        <div class="relative z-10 flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl ring-4 ring-white {{ $activityIconClass }}">
                            @if ($activity['type'] === 'project')
                                <svg class="h-5 w-5" viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="M10 4l2 2h8a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/>
                                </svg>
                            @elseif ($activity['status'] === 'completed')
                                <svg class="h-5 w-5" viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="m10 15.17l9.19-9.19l1.41 1.42L10 18L3.4 11.4l1.42-1.41z"/>
                                </svg>
                            @elseif ($activity['status'] === 'in_progress')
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

                        <div class="min-w-0 flex-1">
                            <p class="truncate text-[14px] font-medium text-gray-900">
                                You {{ $activityText }}
                            </p>

                            <div class="mt-1 flex min-w-0 items-center gap-2 text-[12px] text-gray-400">
                                <span class="truncate">{{ $activity['title'] }}</span>
                                <span class="h-1 w-1 flex-shrink-0 rounded-full bg-gray-300"></span>
                                <span class="flex-shrink-0">
                                    {{ $activity['time']->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <p class="text-[14px] text-gray-500">No recent activity yet.</p>
                    </div>
                @endforelse
            </div>
            <div class="mt-auto border-t border-gray-100 px-6 py-4 text-center">
                <a href="{{ route('tasks.index') }}" class="text-[14px] font-medium text-blue-500 hover:text-blue-600 transition">
                    View all activity
                </a>
            </div>
        </div>

        <!-- upcoming deadlines -->
        <div class="order-5 bg-white border border-gray-200 rounded-lg p-6 shadow-sm h-full xl:col-span-6 xl:min-h-[430px] flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-[20px] font-bold text-gray-900">Upcoming Deadlines</h2>

                <a 
                    href="{{ route('tasks.index', ['quick_filter' => 'upcoming', 'sort' => 'due_date']) }}" 
                    class="text-[14px] text-blue-500 font-medium hover:text-blue-600 transition"
                >
                    View All
                </a>
            </div>

            <div class="flex flex-1 flex-col divide-y divide-gray-100">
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

                        $deadlineDotClass = match (true) {
                            $daysLeft < 0 => 'bg-red-500',
                            $daysLeft <= 2 => 'bg-orange-400',
                            default => 'bg-gray-300',
                        };

                        $iconClass = match($task->priority) {
                            'high' => 'bg-red-50 text-red-500',
                            'medium' => 'bg-orange-50 text-orange-500',
                            default => 'bg-blue-50 text-blue-500',
                        };
                    @endphp
                    <a
                        href="{{ route('tasks.index', ['search' => $task->title]) }}"
                        aria-label="Open task {{ $task->title }}"
                        class="group -mx-2 grid grid-cols-[auto_minmax(0,1fr)_auto]
                            items-center gap-3 rounded-lg px-2 py-3.5 transition
                            first:pt-0 last:pb-0 hover:bg-gray-50
                            focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500
                            lg:grid-cols-[auto_minmax(0,1fr)_110px_84px] lg:gap-4"
                    >
                        <span class="h-2.5 w-2.5 rounded-full {{ $deadlineDotClass }}"></span>

                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-11 h-11 {{ $iconClass }} rounded-lg flex items-center justify-center flex-shrink-0">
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
                                <h3 class="truncate text-[15px] font-semibold text-gray-900 transition-colors group-hover:text-blue-600">
                                    {{ $task->title }}
                                </h3>

                                <p class="text-[13px] text-gray-500 truncate">
                                    {{ $task->project->name ?? 'No Project' }}
                                </p>

                                <p class="lg:hidden text-[12px] text-gray-400 mt-1">
                                    {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}
                                </p>
                            </div>
                        </div>

                        <span
                            class="hidden whitespace-nowrap text-right text-[13px]
                                font-medium lg:block {{ $deadlineColor }}"
                            title="{{ $deadlineText }}"
                        >
                            {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}
                        </span>

                        <span class="{{ $iconClass }} w-[84px] rounded-md px-3 py-1.5
                                    text-center text-[12px] font-medium">
                            {{ ucfirst($task->priority) }}
                        </span>
                    </a>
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

        <div class="flex h-full flex-col overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
            <div class="mb-4 flex items-center justify-between px-6 pt-6">
                <h2 class="text-[20px] font-bold text-gray-900">Recent Activity</h2>

                <span class="text-[12px] text-gray-400">
                    Latest updates
                </span>
            </div>

            <!-- Recent Activity -->
            <div class="relative mx-6 flex-1 space-y-0 pb-5 before:absolute before:left-5 before:top-3 before:bottom-3 before:w-px before:bg-gray-100">
                @forelse ($recentActivities->take(3) as $activity)
                    @php
                        $activityIconClass = match (true) {
                            $activity['type'] === 'project' => 'bg-indigo-50 text-indigo-500',
                            $activity['status'] === 'completed' => 'bg-green-50 text-green-500',
                            $activity['status'] === 'in_progress' => 'bg-blue-50 text-blue-500',
                            default => 'bg-gray-100 text-gray-500',
                        };

                        $activityText = match (true) {
                            $activity['type'] === 'project' => 'created a project',
                            $activity['status'] === 'completed' => 'completed a task',
                            $activity['status'] === 'in_progress' => 'is working on a task',
                            default => 'created a task',
                        };
                    @endphp

                    <div class="relative -mx-2 flex gap-4 border-b border-gray-100 px-2 py-4 transition first:pt-0 last:border-b-0 last:pb-0 hover:bg-gray-50">
                        <div class="relative z-10 flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg ring-4 ring-white {{ $activityIconClass }}">
                            @if ($activity['type'] === 'project')
                                <svg class="h-5 w-5" viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="M10 4l2 2h8a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/>
                                </svg>
                            @elseif ($activity['status'] === 'completed')
                                <svg class="h-5 w-5" viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="m10 15.17l9.19-9.19l1.41 1.42L10 18L3.4 11.4l1.42-1.41z"/>
                                </svg>
                            @elseif ($activity['status'] === 'in_progress')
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

                        <div class="min-w-0 flex-1">
                            <p class="truncate text-[14px] text-gray-600">
                                <span class="font-semibold text-gray-900">You</span>
                                {{ $activityText }}
                                <span class="font-medium text-gray-800">&ldquo;{{ $activity['title'] }}&rdquo;</span>
                            </p>

                            <div class="mt-1.5 flex min-w-0 items-center gap-2 text-[12px]">
                                <span class="truncate font-medium text-blue-500">
                                    {{ $activity['subtitle'] }}
                                </span>

                                <span class="h-1 w-1 flex-shrink-0 rounded-full bg-gray-300"></span>

                                <span class="flex-shrink-0 text-gray-400">
                                    {{ $activity['time']->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <p class="text-[14px] text-gray-500">No recent activity yet.</p>
                    </div>
                @endforelse
            </div>
            <div class="mt-auto border-t border-gray-100 px-6 py-4 text-center">
                <a href="{{ route('tasks.index') }}" class="text-[14px] font-medium text-blue-500 hover:text-blue-600 transition">
                    View all activity
                </a>
            </div>
        </div>

        <!-- Project Health -->
        <div class="flex h-full flex-col rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-[20px] font-bold text-gray-900">Project Health</h2>

                <a href="{{ route('projects.index') }}" class="text-[14px] text-blue-500 font-medium hover:text-blue-600 transition">
                    View full report
                </a>
            </div>

            <div class="flex flex-1 flex-col gap-3">
                @forelse ($recentProjects as $project)
                    @php
                        $healthProgress = $project->tasks_count > 0
                            ? round(($project->completed_tasks_count / $project->tasks_count) * 100)
                            : 0;

                        $healthColorClass = match (true) {
                            $project->tasks_count === 0 => 'bg-gray-300',
                            $healthProgress >= 50 => 'bg-green-500',
                            $healthProgress >= 35 => 'bg-orange-400',
                            default => 'bg-red-500',
                        };
                    @endphp

                    <a
                        href="{{ route('projects.show', $project) }}"
                        class="group -mx-2 grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-3 gap-y-2 rounded-lg px-2 py-1.5 transition hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 md:grid-cols-[minmax(130px,0.8fr)_minmax(180px,2fr)_44px] md:gap-4"
                    >
                        <p class="col-start-1 row-start-1 truncate text-[14px] font-medium text-gray-700 transition-colors group-hover:text-blue-600">
                            {{ $project->name }}
                        </p>

                        <div class="col-span-2 row-start-2 h-2 overflow-hidden rounded-full bg-gray-100 md:col-span-1 md:col-start-2 md:row-start-1">
                            <div
                                class="h-full rounded-full transition-all duration-500 {{ $healthColorClass }}"
                                style="width: {{ $healthProgress }}%"
                            ></div>
                        </div>

                        <span class="col-start-2 row-start-1 text-right text-[13px] font-medium text-gray-500 md:col-start-3">
                            {{ $healthProgress }}%
                        </span>
                    </a>
                @empty
                    <div class="flex flex-1 items-center justify-center py-8 text-center">
                        <p class="text-[14px] text-gray-500">No project health data yet.</p>
                    </div>
                @endforelse
            </div>

            @if ($recentProjects->isNotEmpty())
                <div class="mt-5 hidden grid-cols-[minmax(130px,0.8fr)_minmax(180px,2fr)_44px] gap-4 border-t border-gray-100 pt-4 md:grid">
                    <span></span>
                    <div class="flex justify-between text-[11px] text-gray-400">
                        <span>0%</span>
                        <span>25%</span>
                        <span>50%</span>
                        <span>75%</span>
                        <span>100%</span>
                    </div>
                    <span></span>
                </div>
            @endif
        </div>
    </section>

    <script>

    function drawSparkline(pathId, data) {

        const path = document.getElementById(pathId);

        if (!path) return;

        const width = 120;
        const height = 44;

        const max = Math.max(...data, 1);

        const step = width / (data.length - 1);

        let d = "";

        data.forEach((value, index) => {

            const x = index * step;

            const y = height - ((value / max) * (height - 4)) - 2;

            d += index === 0
                ? `M ${x} ${y}`
                : ` L ${x} ${y}`;

        });

        path.setAttribute("d", d);

    }

    drawSparkline(
        "taskSparklinePath",
        @json($taskChart)
    );

    drawSparkline(
        "completedSparklinePath",
        @json($completedTaskChart)
    );

    drawSparkline(
        "projectSparklinePath",
        @json($projectChart)
    );

    drawSparkline(
        "deadlineSparklinePath",
        @json($deadlineChart)
    );

    </script>

</x-layouts.dashboard>
