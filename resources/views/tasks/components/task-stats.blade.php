<!-- task summary cards inside main card -->
<section class="grid grid-cols-1 sm:grid-cols-2 2xl:grid-cols-4 gap-4">

    <!-- total tasks -->
    <a 
        href="{{ route('tasks.index') }}"
        class="block border border-gray-200 rounded-2xl p-4 bg-white overflow-hidden hover:border-blue-200 hover:shadow-md hover:-translate-y-0.5 transition duration-200"
    >
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-11 h-11 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M19 3h-4.18C14.4 1.84 13.3 1 12 1S9.6 1.84 9.18 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2m-7 0c.55 0 1 .45 1 1s-.45 1-1 1s-1-.45-1-1s.45-1 1-1m7 16H5V5h2v3h10V5h2z"/>
                </svg>
            </div>

            <div class="min-w-0">
                <p class="text-gray-500 text-[13px] truncate">Total Tasks</p>
                <h2 class="text-[24px] leading-tight font-bold text-gray-900">{{ $totalTasks }}</h2>
                <p class="text-[12px] {{ $totalTrend['color'] }} truncate max-w-full">
                    {{ $totalTrend['text'] }}
                </p>
            </div>
        </div>
    </a>

    <!-- completed -->
    <a 
        href="{{ route('tasks.index', ['status' => 'completed']) }}"
        class="block border border-gray-200 rounded-2xl p-4 bg-white overflow-hidden hover:border-green-200 hover:shadow-md hover:-translate-y-0.5 transition duration-200"
    >
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-11 h-11 rounded-full bg-green-50 text-green-500 flex items-center justify-center flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24">
                    <path fill="currentColor" d="m9 16.17l-3.88-3.88L3.7 13.7L9 19L21 7l-1.41-1.41z"/>
                </svg>
            </div>

            <div class="min-w-0">
                <p class="text-gray-500 text-[13px] truncate">Completed</p>
                <h2 class="text-[24px] leading-tight font-bold text-gray-900">{{ $completedTasks }}</h2>
                <p class="text-[12px] {{ $completedTrend['color'] }} truncate max-w-full">
                    {{ $completedTrend['text'] }}
                </p>
            </div>
        </div>
    </a>

    <!-- in progress -->
    <a 
        href="{{ route('tasks.index', ['status' => 'in_progress']) }}"
        class="block border border-gray-200 rounded-2xl p-4 bg-white overflow-hidden hover:border-blue-200 hover:shadow-md hover:-translate-y-0.5 transition duration-200"
    >
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-11 h-11 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M12 2a10 10 0 1 0 10 10h-2a8 8 0 1 1-8-8z"/>
                </svg>
            </div>

            <div class="min-w-0">
                <p class="text-gray-500 text-[13px] truncate">In Progress</p>
                <h2 class="text-[24px] leading-tight font-bold text-gray-900">{{ $inProgressTasks }}</h2>
                <p class="text-[12px] text-blue-500 truncate max-w-full">
                    {{ $inProgressInfo }}
                </p>
            </div>
        </div>
    </a>

    <!-- pending -->
    <a 
        href="{{ route('tasks.index', ['status' => 'pending']) }}"
        class="block border border-gray-200 rounded-2xl p-4 bg-white overflow-hidden hover:border-orange-200 hover:shadow-md hover:-translate-y-0.5 transition duration-200"
    >
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-11 h-11 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M6 2v6h.01L10 12l-3.99 4H6v6h12v-6h-.01L14 12l3.99-4H18V2zm10 15.5V20H8v-2.5l4-4zm-4-7L8 6.5V4h8v2.5z"/>
                </svg>
            </div>

            <div class="min-w-0">
                <p class="text-gray-500 text-[13px] truncate">Pending</p>
                <h2 class="text-[24px] leading-tight font-bold text-gray-900">{{ $pendingTasks }}</h2>
                <p class="text-[12px] text-orange-500 truncate max-w-full">
                    {{ $pendingInfo }}
                </p>
            </div>
        </div>
    </a>

</section>