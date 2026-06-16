<x-layouts.dashboard>
    @php
        $completedPercentage = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0;
        $inProgressPercentage = $totalTasks > 0 ? round(($inProgressTasks / $totalTasks) * 100, 1) : 0;
        $pendingPercentage = $totalTasks > 0 ? round(($pendingTasks / $totalTasks) * 100, 1) : 0;

        $completedEnd = $completedPercentage;
        $inProgressEnd = $completedPercentage + $inProgressPercentage;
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
                <h1 class="text-[32px] font-bold text-gray-900 leading-tight break-words">
                    Welcome back, {{ Auth::user()->name }} 👋
                </h1>
            @else
                <h1 class="text-[32px] font-bold text-gray-900 leading-tight break-words">
                    Welcome to TaskFlow 👋
                </h1>
            @endif

            <p class="text-[17px] text-gray-500 mt-3">
                Here's what's happening with your projects today.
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
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <!-- task progress -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-[20px] font-bold text-gray-900">Task Progress</h2>

                <button class="border border-gray-200 rounded-lg px-4 py-2 text-[14px] text-gray-600">
                    This Week
                </button>
            </div>

            <div class="flex flex-col items-center justify-center">
                <!-- fake donut chart -->
                <div
                    class="group w-56 h-56 rounded-full relative flex items-center justify-center transition duration-300 hover:scale-105"
                    style="
                        background:
                        conic-gradient(
                            #22c55e 0 {{ $completedEnd }}%,
                            #3b82f6 {{ $completedEnd }}% {{ $inProgressEnd }}%,
                            #d1d5db {{ $inProgressEnd }}% 100%
                        );
                    "
                >
                    <div class="w-32 h-32 bg-white rounded-full flex flex-col items-center justify-center shadow-inner">
                        <h3 class="text-[34px] font-bold text-gray-900">
                            {{ $completionPercentage }}%
                        </h3>

                        <p class="text-[13px] text-gray-500">
                            Completion
                        </p>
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
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-[20px] font-bold text-gray-900">Recent Tasks</h2>

                <a 
                    href="{{ route('tasks.index', ['quick_filter' => 'recent', 'sort' => 'latest']) }}" 
                    class="text-[14px] text-blue-500 font-medium hover:text-blue-600 transition"
                >
                    View All
                </a>
            </div>

            <div class="space-y-5">
                @forelse ($recentTasks as $task)
                    @php
                        $priorityClass = match($task->priority) {
                            'high' => 'bg-red-50 text-red-500',
                            'medium' => 'bg-orange-50 text-orange-500',
                            default => 'bg-green-50 text-green-500',
                        };

                        $priorityLabel = ucfirst($task->priority);

                        $statusIconClass = match($task->status) {
                            'completed' => 'border-green-300 bg-green-50 text-green-500',
                            'in_progress' => 'border-blue-300 bg-blue-50 text-blue-500',
                            default => 'border-gray-300 text-gray-300',
                        };
                    @endphp

                    <div class="flex items-center justify-between gap-4 border-b border-gray-100 pb-4 last:border-b-0 last:pb-0">
                        <div class="flex items-center gap-4 min-w-0">
                            <div class="w-16 h-16 rounded-2xl bg-green-50 text-green-500 flex items-center justify-center group-hover:scale-110 transition">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-8 h-8"
                                    viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="m10 15.17l9.19-9.19l1.41 1.42L10 18L3.4 11.4l1.42-1.41z"/>
                                </svg>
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
                    <div class="text-center py-8">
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

            <div class="text-center mt-6">
                <a 
                    href="{{ route('tasks.index', ['quick_filter' => 'recent', 'sort' => 'latest']) }}" 
                    class="text-blue-500 font-medium text-[15px] hover:text-blue-600 transition"
                >
                    View All Tasks
                </a>
            </div>
        </div>

        <!-- upcoming deadlines -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-[20px] font-bold text-gray-900">Upcoming Deadlines</h2>

                <a 
                    href="{{ route('tasks.index', ['quick_filter' => 'upcoming', 'sort' => 'due_date']) }}" 
                    class="text-[14px] text-blue-500 font-medium hover:text-blue-600 transition"
                >
                    View All
                </a>
            </div>

            <div class="space-y-6">
                @forelse ($upcomingTasks as $task)
                    @php
                        $progress = match($task->status) {
                            'completed' => 100,
                            'in_progress' => 60,
                            default => 25,
                        };

                        $icon = match($task->priority) {
                            'high' => '🔥',
                            'medium' => '📅',
                            default => '✅',
                        };

                        $iconClass = match($task->priority) {
                            'high' => 'bg-red-50 text-red-500',
                            'medium' => 'bg-orange-50 text-orange-500',
                            default => 'bg-blue-50 text-blue-500',
                        };

                        $barClass = match($task->priority) {
                            'high' => 'bg-red-500',
                            'medium' => 'bg-orange-500',
                            default => 'bg-blue-500',
                        };
                    @endphp

                    <div>
                        <div class="flex items-center justify-between mb-2 gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-12 h-12 {{ $iconClass }} rounded-xl flex items-center justify-center text-[24px] flex-shrink-0">
                                    {{ $icon }}
                                </div>

                                <div class="min-w-0">
                                    <h3 class="text-[15px] font-semibold text-gray-900 truncate">
                                        {{ $task->title }}
                                    </h3>

                                    <p class="text-[13px] text-red-500">
                                        {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y') : '-' }}
                                    </p>
                                </div>
                            </div>

                            <span class="text-[14px] text-gray-700 flex-shrink-0">
                                {{ $progress }}%
                            </span>
                        </div>

                        <div class="w-full h-2 bg-gray-200 rounded-full">
                            <div 
                                class="h-2 {{ $barClass }} rounded-full" 
                                style="width: {{ $progress }}%;"
                            ></div>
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

</x-layouts.dashboard>