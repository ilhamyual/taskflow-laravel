<!-- upcoming deadlines -->
<div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm overflow-hidden">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-[18px] font-bold text-gray-900 truncate">Upcoming Deadlines</h2>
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
                    default => 20,
                };

                $progressColor = match($task->priority) {
                    'high' => 'bg-red-500',
                    'medium' => 'bg-orange-500',
                    default => 'bg-blue-500',
                };
            @endphp

            <div>
                <div class="flex items-center justify-between mb-2 gap-4">
                    <div class="min-w-0">
                        <h3 class="text-[15px] font-semibold text-gray-900 truncate">
                            {{ $task->title }}
                        </h3>

                        <p class="text-[13px] text-red-500 mt-1">
                            {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}
                        </p>
                    </div>

                    <span class="text-[14px] text-gray-600 flex-shrink-0">
                        {{ $progress }}%
                    </span>
                </div>

                <div class="w-full h-2 bg-gray-200 rounded-full">
                    <div 
                        class="h-2 {{ $progressColor }} rounded-full" 
                        style="width: {{ $progress }}%;"
                    ></div>
                </div>
            </div>
        @empty
            <div class="text-center py-6">
                <p class="text-[14px] text-gray-500">
                    No upcoming deadlines.
                </p>
            </div>
        @endforelse
    </div>
</div>