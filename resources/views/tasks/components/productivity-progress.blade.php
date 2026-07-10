<!-- productivity progress -->
<div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm overflow-hidden">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-[18px] font-bold text-gray-900 truncate">Productivity Progress</h2>

        <button class="border border-gray-200 rounded-lg px-4 py-2 text-[14px] text-gray-600">
            This Week
        </button>
    </div>

    <div class="flex flex-col items-center">
        <div class="tf-progress-chart">
            <svg class="tf-progress-ring" viewBox="0 0 120 120">
                <circle 
                    class="tf-progress-track" 
                    cx="60" 
                    cy="60" 
                    r="45"
                />

                <circle
                    class="tf-progress-segment tf-progress-completed"
                    cx="60"
                    cy="60"
                    r="45"
                    pathLength="100"
                    stroke-dasharray="{{ $completedPercentage }} 100"
                    stroke-dashoffset="0"
                />

                <circle
                    class="tf-progress-segment tf-progress-in-progress"
                    cx="60"
                    cy="60"
                    r="45"
                    pathLength="100"
                    stroke-dasharray="{{ $inProgressPercentage }} 100"
                    stroke-dashoffset="-{{ $completedPercentage }}"
                />

                <circle
                    class="tf-progress-segment tf-progress-pending"
                    cx="60"
                    cy="60"
                    r="45"
                    pathLength="100"
                    stroke-dasharray="{{ $pendingPercentage }} 100"
                    stroke-dashoffset="-{{ $completedPercentage + $inProgressPercentage }}"
                />
            </svg>

            <div class="tf-progress-center">
                <h3 class="text-[28px] font-bold text-gray-900">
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
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                    <span class="text-[15px] text-gray-700">Completed</span>
                </div>
                <span class="text-[15px] text-gray-600">
                    {{ $completedTasks }} tasks
                </span>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="w-3 h-3 bg-blue-500 rounded-full"></span>
                    <span class="text-[15px] text-gray-700">In Progress</span>
                </div>
                <span class="text-[15px] text-gray-600">
                    {{ $inProgressTasks }} tasks
                </span>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="w-3 h-3 bg-gray-300 rounded-full"></span>
                    <span class="text-[15px] text-gray-700">Pending</span>
                </div>
                <span class="text-[15px] text-gray-600">
                    {{ $pendingTasks }} tasks
                </span>
            </div>
        </div>

        <p class="text-[15px] text-green-500 mt-6">
            {{ $completedPercentage }}% of all tasks completed
        </p>
    </div>
</div>