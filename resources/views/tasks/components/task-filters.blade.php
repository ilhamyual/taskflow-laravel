<!-- filters -->
<form id="mainFilterForm" method="GET" action="{{ route('tasks.index') }}" class="border border-gray-200 rounded-2xl p-4 overflow-visible">
    <div class="grid grid-cols-1 md:grid-cols-[minmax(260px,1.5fr)_minmax(180px,0.7fr)_minmax(180px,0.7fr)_48px] gap-4 items-end">
        <input type="hidden" name="priority" value="{{ request('priority') }}">
        <input type="hidden" name="project_id" value="{{ request('project_id') }}">
        <input type="hidden" name="due_date_from" value="{{ request('due_date_from') }}">
        <input type="hidden" name="due_date_to" value="{{ request('due_date_to') }}">
        <input type="hidden" name="quick_filter" value="{{ request('quick_filter') }}">

        <!-- search -->
        <div class="min-w-0">
            <label class="block text-[14px] font-medium text-gray-600 mb-2">
                Search
            </label>

            <div class="relative">
                <input 
                    id="taskSearchInput"
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search tasks..."
                    autocomplete="off"
                    class="w-full h-12 border border-gray-200 rounded-xl pl-11 pr-4 text-[14px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >

                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2" viewBox="0 0 24 24">
                    <path fill="currentColor" d="m19.6 21l-6.3-6.3q-.75.6-1.725.95T9.5 16q-2.725 0-4.612-1.887T3 9.5t1.888-4.612T9.5 3t4.613 1.888T16 9.5q0 1.1-.35 2.075T14.7 13.3L21 19.6zM9.5 14q1.875 0 3.188-1.312T14 9.5t-1.312-3.187T9.5 5T6.313 6.313T5 9.5t1.313 3.188T9.5 14"/>
                </svg>
            </div>
        </div>

        <!-- status -->
        <div class="min-w-0">
            <label class="block text-[14px] font-medium text-gray-600 mb-2">Status</label>

            @php
                $statusLabel = match(request('status')) {
                    'pending' => 'Pending',
                    'in_progress' => 'In Progress',
                    'completed' => 'Completed',
                    default => 'All Status',
                };
            @endphp

            <div class="tf-dropdown" data-dropdown data-auto-submit="true">
                <input type="hidden" name="status" value="{{ request('status') }}" data-dropdown-input>

                <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                    <span data-dropdown-label>{{ $statusLabel }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                        <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                    </svg>
                </button>

                <div class="tf-dropdown-menu" data-dropdown-menu>
                    <button type="button" class="tf-dropdown-option {{ request('status') == '' ? 'selected' : '' }}" data-dropdown-option data-value="" data-label="All Status">
                        <span class="tf-option-indicator">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                            </svg>
                        </span>
                        <span class="tf-option-label">All Status</span>
                    </button>

                    <button type="button" class="tf-dropdown-option {{ request('status') === 'pending' ? 'selected' : '' }}" data-dropdown-option data-value="pending" data-label="Pending">
                        <span class="tf-option-indicator">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                            </svg>
                        </span>
                        <span class="tf-option-label">Pending</span>
                        <span class="tf-option-badge tf-badge-pending"><span class="tf-badge-dot tf-dot-pending"></span>Pending</span>
                    </button>

                    <button type="button" class="tf-dropdown-option {{ request('status') === 'in_progress' ? 'selected' : '' }}" data-dropdown-option data-value="in_progress" data-label="In Progress">
                        <span class="tf-option-indicator">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                            </svg>
                        </span>
                        <span class="tf-option-label">In Progress</span>
                        <span class="tf-option-badge tf-badge-in-progress"><span class="tf-badge-dot tf-dot-in-progress"></span>In Progress</span>
                    </button>

                    <button type="button" class="tf-dropdown-option {{ request('status') === 'completed' ? 'selected' : '' }}" data-dropdown-option data-value="completed" data-label="Completed">
                        <span class="tf-option-indicator">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                            </svg>
                        </span>
                        <span class="tf-option-label">Completed</span>
                        <span class="tf-option-badge tf-badge-completed"><span class="tf-badge-dot tf-dot-completed"></span>Completed</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- sort -->
        <div class="min-w-0">
            <label class="block text-[14px] font-medium text-gray-600 mb-2">Sort By</label>

            @php
                $sortLabel = match(request('sort', 'latest')) {
                    'oldest' => 'Oldest',
                    'due_date' => 'Due Date',
                    default => 'Latest',
                };
            @endphp

            <div class="tf-dropdown" data-dropdown data-auto-submit="true">
                <input type="hidden" name="sort" value="{{ request('sort', 'latest') }}" data-dropdown-input>

                <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                    <span data-dropdown-label>{{ $sortLabel }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                        <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                    </svg>
                </button>

                <div class="tf-dropdown-menu" data-dropdown-menu>
                    <button type="button" class="tf-dropdown-option {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}" data-dropdown-option data-value="latest" data-label="Latest">
                        <span class="tf-option-indicator">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                            </svg>
                        </span>
                        <span class="tf-option-label">Latest</span>
                    </button>

                    <button type="button" class="tf-dropdown-option {{ request('sort') === 'oldest' ? 'selected' : '' }}" data-dropdown-option data-value="oldest" data-label="Oldest">
                        <span class="tf-option-indicator">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                            </svg>
                        </span>
                        <span class="tf-option-label">Oldest</span>
                    </button>

                    <button type="button" class="tf-dropdown-option {{ request('sort') === 'due_date' ? 'selected' : '' }}" data-dropdown-option data-value="due_date" data-label="Due Date">
                        <span class="tf-option-indicator">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                            </svg>
                        </span>
                        <span class="tf-option-label">Due Date</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- advanced filter button -->
        <div class="min-w-0 flex flex-col">
            <label class="block text-[14px] font-medium text-transparent mb-2 select-none">Filter</label>

            <button 
                type="button"
                id="openAdvancedFilter"
                class="w-12 h-12 rounded-xl border border-gray-200 bg-white text-gray-500 hover:text-blue-500 hover:border-blue-300 hover:bg-blue-50 flex items-center justify-center transition"
                title="Advanced Filters"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M7 6h10v2H7zm-3 5h16v2H4zm6 5h4v2h-4z"/>
                </svg>
            </button>
        </div>

    </div>
</form>