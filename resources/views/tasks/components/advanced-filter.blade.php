<!-- advanced filter overlay -->
<div 
    id="advancedFilterOverlay"
    class="fixed inset-0 z-[1200] hidden bg-slate-900/50 backdrop-blur-sm"
></div>

<!-- advanced filter drawer -->
<div 
    id="advancedFilterDrawer"
    class="fixed top-0 right-0 z-[1300] h-screen w-full max-w-md translate-x-full bg-white shadow-2xl transition-transform duration-300 ease-out flex flex-col"
>
    <!-- drawer header -->
    <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">
        <div>
            <h2 class="text-[22px] font-bold text-gray-900">
                Advanced Filters
            </h2>
            <p class="text-[14px] text-gray-500 mt-1">
                Refine your task list with detailed filters.
            </p>
        </div>

        <button 
            type="button"
            id="closeAdvancedFilter"
            class="w-10 h-10 rounded-xl text-gray-400 bg-gray-50 border border-gray-200 hover:text-red-500 hover:bg-red-50 hover:border-red-200 hover:scale-105 active:scale-95 flex items-center justify-center transition duration-200"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                <path fill="currentColor" d="m12 10.6l4.95-4.95l1.4 1.4L13.4 12l4.95 4.95l-1.4 1.4L12 13.4l-4.95 4.95l-1.4-1.4L10.6 12L5.65 7.05l1.4-1.4z"/>
            </svg>
        </button>
    </div>

    <!-- drawer form -->
    <form method="GET" action="{{ route('tasks.index') }}" class="flex flex-col flex-1 min-h-0 overflow-visible">
        <div class="flex-1 min-h-0 overflow-y-auto px-6 py-6 space-y-5 pb-10">

            <!-- search -->
            <div>
                <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                    Search Task
                </label>
                <input 
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by task title or description..."
                    class="w-full h-12 border border-gray-200 rounded-xl px-4 text-[14px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <!-- status -->
            <div>
                <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                    Status
                </label>

                @php
                    $advancedStatusLabel = match(request('status')) {
                        'pending' => 'Pending',
                        'in_progress' => 'In Progress',
                        'completed' => 'Completed',
                        default => 'All Status',
                    };
                @endphp

                <div class="tf-dropdown" data-dropdown>
                    <input type="hidden" name="status" value="{{ request('status') }}" data-dropdown-input>

                    <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                        <span data-dropdown-label>{{ $advancedStatusLabel }}</span>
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

            <!-- priority -->
            <div>
                <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                    Priority
                </label>

                @php
                    $advancedPriorityLabel = match(request('priority')) {
                        'low' => 'Low',
                        'medium' => 'Medium',
                        'high' => 'High',
                        default => 'All Priorities',
                    };
                @endphp

                <div class="tf-dropdown" data-dropdown>
                    <input type="hidden" name="priority" value="{{ request('priority') }}" data-dropdown-input>

                    <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                        <span data-dropdown-label>{{ $advancedPriorityLabel }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                            <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                        </svg>
                    </button>

                    <div class="tf-dropdown-menu" data-dropdown-menu>
                        <button type="button" class="tf-dropdown-option {{ request('priority') == '' ? 'selected' : '' }}" data-dropdown-option data-value="" data-label="All Priorities">
                            <span class="tf-option-indicator">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                                </svg>
                            </span>
                            <span class="tf-option-label">All Priorities</span>
                        </button>

                        <button type="button" class="tf-dropdown-option {{ request('priority') === 'low' ? 'selected' : '' }}" data-dropdown-option data-value="low" data-label="Low">
                            <span class="tf-option-indicator">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                                </svg>
                            </span>
                            <span class="tf-option-label">Low</span>
                            <span class="tf-option-badge tf-badge-low"><span class="tf-badge-dot tf-dot-low"></span>Low</span>
                        </button>

                        <button type="button" class="tf-dropdown-option {{ request('priority') === 'medium' ? 'selected' : '' }}" data-dropdown-option data-value="medium" data-label="Medium">
                            <span class="tf-option-indicator">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                                </svg>
                            </span>
                            <span class="tf-option-label">Medium</span>
                            <span class="tf-option-badge tf-badge-medium"><span class="tf-badge-dot tf-dot-medium"></span>Medium</span>
                        </button>

                        <button type="button" class="tf-dropdown-option {{ request('priority') === 'high' ? 'selected' : '' }}" data-dropdown-option data-value="high" data-label="High">
                            <span class="tf-option-indicator">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                                </svg>
                            </span>
                            <span class="tf-option-label">High</span>
                            <span class="tf-option-badge tf-badge-high"><span class="tf-badge-dot tf-dot-high"></span>High</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- project -->
            <div>
                <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                    Project
                </label>

                @php
                    $advancedSelectedProject = $projects->firstWhere('id', (int) request('project_id'));
                    $advancedProjectLabel = $advancedSelectedProject ? $advancedSelectedProject->name : 'All Projects';
                @endphp

                <div class="tf-dropdown" data-dropdown>
                    <input type="hidden" name="project_id" value="{{ request('project_id') }}" data-dropdown-input>

                    <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                        <span data-dropdown-label>{{ $advancedProjectLabel }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                            <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                        </svg>
                    </button>

                    <div class="tf-dropdown-menu" data-dropdown-menu>
                        <button type="button" class="tf-dropdown-option {{ request('project_id') == '' ? 'selected' : '' }}" data-dropdown-option data-value="" data-label="All Projects">
                            <span class="tf-option-indicator">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                                </svg>
                            </span>
                            <span class="tf-option-label">All Projects</span>
                        </button>

                        @foreach ($projects as $project)
                            <button 
                                type="button"
                                class="tf-dropdown-option {{ request('project_id') == $project->id ? 'selected' : '' }}"
                                data-dropdown-option
                                data-value="{{ $project->id }}"
                                data-label="{{ $project->name }}"
                            >
                                <span class="tf-option-indicator">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                        <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                                    </svg>
                                </span>
                                <span class="tf-option-label">{{ $project->name }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- due date range -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                        Due Date From
                    </label>
                    <input 
                        type="date"
                        name="due_date_from"
                        value="{{ request('due_date_from') }}"
                        class="w-full h-12 border border-gray-200 rounded-xl px-4 text-[14px] text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <div>
                    <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                        Due Date To
                    </label>
                    <input 
                        type="date"
                        name="due_date_to"
                        value="{{ request('due_date_to') }}"
                        class="w-full h-12 border border-gray-200 rounded-xl px-4 text-[14px] text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>
            </div>

            <!-- sort -->
            <div>
                <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                    Sort By
                </label>

                @php
                    $advancedSortLabel = match(request('sort', 'latest')) {
                        'oldest' => 'Oldest',
                        'due_date' => 'Due Date',
                        default => 'Latest',
                    };
                @endphp

                <div class="tf-dropdown tf-dropdown-up" data-dropdown>
                    <input type="hidden" name="sort" value="{{ request('sort', 'latest') }}" data-dropdown-input>

                    <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                        <span data-dropdown-label>{{ $advancedSortLabel }}</span>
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
        </div>

        <!-- drawer footer -->
        <div class="flex items-center gap-3 px-6 py-5 border-t border-gray-100 bg-gray-50">
            <a 
                href="{{ route('tasks.index') }}"
                class="w-full h-12 rounded-xl border border-gray-200 bg-white text-gray-600 text-[14px] font-semibold hover:bg-gray-100 transition flex items-center justify-center"
            >
                Reset
            </a>

            <button 
                type="submit"
                class="w-full h-12 rounded-xl bg-blue-500 text-white text-[14px] font-semibold hover:bg-blue-600 transition"
            >
                Apply Filters
            </button>
        </div>
    </form>
</div>