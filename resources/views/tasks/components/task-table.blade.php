<!-- task table -->
<div class="border border-gray-200 rounded-2xl overflow-visible">
    <div class="overflow-x-auto tf-table-scroll">
        <table class="w-full min-w-[720px] table-fixed">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="w-[30%] px-4 py-4 text-left text-[14px] font-semibold text-gray-600">Task</th>
                    <th class="w-[18%] px-4 py-4 text-left text-[14px] font-semibold text-gray-600">Project</th>
                    <th class="w-[13%] px-4 py-4 text-left text-[14px] font-semibold text-gray-600">Priority</th>
                    <th class="w-[15%] px-4 py-4 text-left text-[14px] font-semibold text-gray-600">Status</th>
                    <th class="w-[14%] px-4 py-4 text-left text-[14px] font-semibold text-gray-600">Due Date</th>
                    <th class="w-[13%] px-4 py-4 text-center text-[14px] font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse ($tasks as $task)
                    <tr class="hover:bg-gray-50 transition">

                        <td class="px-4 py-4">
                            <a
                                href="{{ route('tasks.show', $task) }}"
                                class="block group">
                                <h3 class="text-[15px] font-semibold text-gray-900 truncate group-hover:text-blue-600 transition">
                                    {{ $task->title }}
                                </h3>

                                <p class="text-[13px] text-gray-500 mt-1 truncate">
                                    {{ $task->description ?? 'No description' }}
                                </p>
                            </a>
                        </td>

                        <td class="px-4 py-4 text-[14px] text-gray-600">
                            {{ $task->project->name ?? 'No project' }}
                        </td>

                        <td class="px-4 py-4">
                            @if ($task->priority === 'high')
                                <span class="px-3 py-1 rounded-lg bg-red-50 text-red-500 text-[13px] font-medium">
                                    High
                                </span>
                            @elseif ($task->priority === 'medium')
                                <span class="px-3 py-1 rounded-lg bg-orange-50 text-orange-500 text-[13px] font-medium">
                                    Medium
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-lg bg-green-50 text-green-500 text-[13px] font-medium">
                                    Low
                                </span>
                            @endif
                        </td>

                        <td class="px-4 py-4">
                            @if ($task->status === 'completed')
                                <span class="px-3 py-1 rounded-lg bg-green-50 text-green-500 text-[13px] font-medium">
                                    Completed
                                </span>
                            @elseif ($task->status === 'in_progress')
                                <span class="px-3 py-1 rounded-lg bg-blue-50 text-blue-500 text-[13px] font-medium whitespace-nowrap">
                                    In Progress
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-lg bg-gray-100 text-gray-500 text-[13px] font-medium">
                                    Pending
                                </span>
                            @endif
                        </td>

                        <td class="px-4 py-4 text-[14px] text-gray-500">
                            {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y') : '-' }}
                        </td>

                        <td class="px-4 py-4">
                            <div class="flex items-center justify-center gap-1 text-gray-400 relative">
                                <!-- view task -->
                                <button
                                    type="button"
                                    class="viewTaskButton
                                        w-8 h-8 rounded-lg
                                        flex items-center justify-center
                                        hover:bg-blue-50
                                        hover:text-blue-500
                                        transition"

                                    data-title="{{ $task->title }}"
                                    data-description="{{ $task->description }}"
                                    data-project="{{ $task->project->name ?? 'No Project' }}"
                                    data-priority="{{ ucfirst($task->priority) }}"
                                    data-status="{{ str_replace('_',' ', ucfirst($task->status)) }}"
                                    data-due-date="{{ $task->due_date?->format('M d, Y') ?? '-' }}"
                                    data-created-at="{{ $task->created_at->format('M d, Y H:i') }}"
                                    data-updated-at="{{ $task->updated_at->format('M d, Y H:i') }}"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                            d="M12 5c5.5 0 9.5 5 9.5 7s-4 7-9.5 7S2.5 14 2.5 12s4-7 9.5-7m0 2c-4.2 0-7.1 3.4-7.5 5c.4 1.6 3.3 5 7.5 5s7.1-3.4 7.5-5C19.1 10.4 16.2 7 12 7m0 2.5a2.5 2.5 0 1 1 0 5a2.5 2.5 0 0 1 0-5"/>
                                    </svg>
                                </button>

                                <!-- more actions -->
                                <x-tasks.task-action-menu
                                    :task="$task"
                                />
                            </div>
                        </td> 
                    </tr>
                @empty
                    @php
                    $hasActiveTaskFilters = request()->filled('search')
                        || request()->filled('status')
                        || request()->filled('priority')
                        || request()->filled('project_id')
                        || request()->filled('due_date_from')
                        || request()->filled('due_date_to')
                        || request()->filled('quick_filter')
                        || (request()->filled('sort') && request('sort') !== 'latest');
                    @endphp

                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 rounded-full {{ $hasActiveTaskFilters ? 'bg-orange-50 text-orange-500' : 'bg-blue-50 text-blue-500' }} flex items-center justify-center mb-4">
                                    @if ($hasActiveTaskFilters)
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 24 24">
                                            <path fill="currentColor" d="M9.5 3a6.5 6.5 0 0 1 5.17 10.44l4.45 4.44l-1.41 1.41l-4.44-4.45A6.5 6.5 0 1 1 9.5 3m0 2a4.5 4.5 0 1 0 0 9a4.5 4.5 0 0 0 0-9"/>
                                        </svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 24 24">
                                            <path fill="currentColor" d="M19 3h-4.18C14.4 1.84 13.3 1 12 1S9.6 1.84 9.18 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2m-7 0c.55 0 1 .45 1 1s-.45 1-1 1s-1-.45-1-1s.45-1 1-1m7 16H5V5h2v3h10V5h2z"/>
                                        </svg>
                                    @endif
                                </div>

                                <h3 class="text-[18px] font-semibold text-gray-900">
                                    {{ $hasActiveTaskFilters ? 'No matching tasks found' : 'No tasks yet' }}
                                </h3>

                                <p class="text-[14px] text-gray-500 mt-2 max-w-md">
                                    {{ $hasActiveTaskFilters 
                                        ? 'Try changing your search keyword or clearing some filters to see more tasks.' 
                                        : 'Create your first task to start organizing your work.' 
                                    }}
                                </p>

                                @if ($hasActiveTaskFilters)
                                    <a 
                                        href="{{ route('tasks.index') }}"
                                        class="mt-5 inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-blue-500 text-white text-[14px] font-semibold hover:bg-blue-600 transition"
                                    >
                                        Clear Filters
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    <!-- pagination -->
    <div class="tf-pagination-wrapper">

        <p class="tf-pagination-info">
            Showing
            <span>{{ $tasks->firstItem() ?? 0 }}</span>
            to
            <span>{{ $tasks->lastItem() ?? 0 }}</span>
            of
            <span>{{ $tasks->total() }}</span>
            tasks
        </p>

        {{ $tasks->onEachSide(1)->withQueryString()->links('vendor.pagination.tailwind') }}
    </div>                  
</div>