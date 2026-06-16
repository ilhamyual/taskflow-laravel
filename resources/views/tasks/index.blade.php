<x-layouts.dashboard>
    @if (session('success'))
        <div 
            id="successToast"
            class="fixed top-6 right-6 z-[1100] flex items-center gap-4 bg-white border border-green-100 shadow-xl rounded-2xl px-5 py-4
                opacity-0 translate-x-8 scale-95 transition-all duration-500 ease-out"
        >
            <div class="w-10 h-10 rounded-full bg-green-50 text-green-500 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24">
                    <path fill="currentColor" d="m9 16.17l-3.88-3.88L3.7 13.7L9 19L21 7l-1.41-1.41z"/>
                </svg>
            </div>

            <div>
                <h3 class="text-[15px] font-semibold text-gray-900">
                    Success
                </h3>
                <p class="text-[14px] text-gray-500">
                    {{ session('success') }}
                </p>
            </div>

            <button 
                type="button"
                id="closeSuccessToast"
                class="ml-3 text-gray-400 hover:text-gray-700"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                    <path fill="currentColor" d="m12 10.6l4.95-4.95l1.4 1.4L13.4 12l4.95 4.95l-1.4 1.4L12 13.4l-4.95 4.95l-1.4-1.4L10.6 12L5.65 7.05l1.4-1.4z"/>
                </svg>
            </button>
        </div>
    @endif

    <!-- main tasks layout -->
    <section class="grid grid-cols-1 xl:grid-cols-[minmax(0,2.3fr)_minmax(280px,0.8fr)] gap-4 items-start">

        <!-- left content -->
        <div class="min-w-0 bg-white border border-gray-200 rounded-2xl p-6 shadow-sm space-y-6 overflow-hidden">

            <!-- page header inside main card -->
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                <div>
                    <h1 class="text-[32px] font-bold text-gray-900">
                        My Tasks
                    </h1>
                    <p class="text-[16px] text-gray-500 mt-2">
                        Manage and track all your tasks in one place.
                    </p>
                </div>

                <button 
                    type="button"
                    id="openAddTaskModal"
                    class="inline-flex items-center justify-center gap-2 bg-blue-500 text-white px-6 py-3 rounded-xl text-[15px] font-semibold hover:bg-blue-600 hover:-translate-y-0.5 transition duration-200"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M19 11h-6V5h-2v6H5v2h6v6h2v-6h6z"/>
                    </svg>
                    Add New Task
                </button>
            </div>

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
                            <p class="text-[12px] {{ $inProgressTrend['color'] }} truncate max-w-full">
                                {{ $inProgressTrend['text'] }}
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
                            <p class="text-[12px] {{ $pendingTrend['color'] }} truncate max-w-full">
                                {{ $pendingTrend['text'] }}
                            </p>
                        </div>
                    </div>
                </a>

            </section>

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

            @php
                $hasActiveTaskFilters = request()->filled('search')
                    || request()->filled('status')
                    || request()->filled('priority')
                    || request()->filled('project_id')
                    || request()->filled('due_date_from')
                    || request()->filled('due_date_to')
                    || request()->filled('quick_filter')
                    || (request()->filled('sort') && request('sort') !== 'latest');

                $activeProject = $projects->firstWhere('id', (int) request('project_id'));
            @endphp

            @if ($hasActiveTaskFilters)
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 bg-blue-50/60 border border-blue-100 rounded-2xl px-4 py-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[13px] font-semibold text-gray-600 mr-1">
                            Active filters:
                        </span>

                        @if (request('quick_filter') === 'upcoming')
                            <a 
                                href="{{ route('tasks.index', request()->except('quick_filter')) }}"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-blue-100 text-[13px] font-medium text-gray-600 hover:text-red-500 transition"
                            >
                                Upcoming Deadlines
                                <span class="text-gray-400">×</span>
                            </a>
                        @endif

                        @if (request('quick_filter') === 'recent')
                            <a 
                                href="{{ route('tasks.index', request()->except('quick_filter')) }}"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-blue-100 text-[13px] font-medium text-gray-600 hover:text-red-500 transition"
                            >
                                Recent Tasks
                                <span class="text-gray-400">×</span>
                            </a>
                        @endif

                        @if (request()->filled('search'))
                            <a 
                                href="{{ route('tasks.index', request()->except('search')) }}"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-blue-100 text-[13px] font-medium text-gray-600 hover:text-red-500 transition"
                            >
                                Search: {{ request('search') }}
                                <span class="text-gray-400">×</span>
                            </a>
                        @endif

                        @if (request()->filled('status'))
                            <a 
                                href="{{ route('tasks.index', request()->except('status')) }}"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-blue-100 text-[13px] font-medium text-gray-600 hover:text-red-500 transition"
                            >
                                Status: {{ str_replace('_', ' ', ucfirst(request('status'))) }}
                                <span class="text-gray-400">×</span>
                            </a>
                        @endif

                        @if (request()->filled('priority'))
                            <a 
                                href="{{ route('tasks.index', request()->except('priority')) }}"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-blue-100 text-[13px] font-medium text-gray-600 hover:text-red-500 transition"
                            >
                                Priority: {{ ucfirst(request('priority')) }}
                                <span class="text-gray-400">×</span>
                            </a>
                        @endif

                        @if (request()->filled('project_id'))
                            <a 
                                href="{{ route('tasks.index', request()->except('project_id')) }}"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-blue-100 text-[13px] font-medium text-gray-600 hover:text-red-500 transition"
                            >
                                Project: {{ $activeProject->name ?? 'Selected project' }}
                                <span class="text-gray-400">×</span>
                            </a>
                        @endif

                        @if (request()->filled('due_date_from'))
                            <a 
                                href="{{ route('tasks.index', request()->except('due_date_from')) }}"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-blue-100 text-[13px] font-medium text-gray-600 hover:text-red-500 transition"
                            >
                                From: {{ request('due_date_from') }}
                                <span class="text-gray-400">×</span>
                            </a>
                        @endif

                        @if (request()->filled('due_date_to'))
                            <a 
                                href="{{ route('tasks.index', request()->except('due_date_to')) }}"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-blue-100 text-[13px] font-medium text-gray-600 hover:text-red-500 transition"
                            >
                                To: {{ request('due_date_to') }}
                                <span class="text-gray-400">×</span>
                            </a>
                        @endif

                        @if (request()->filled('sort') && request('sort') !== 'latest')
                            <a 
                                href="{{ route('tasks.index', request()->except('sort')) }}"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-blue-100 text-[13px] font-medium text-gray-600 hover:text-red-500 transition"
                            >
                                Sort: {{ request('sort') === 'due_date' ? 'Due Date' : ucfirst(request('sort')) }}
                                <span class="text-gray-400">×</span>
                            </a>
                        @endif
                    </div>

                    <a 
                        href="{{ route('tasks.index') }}"
                        class="text-[13px] font-semibold text-blue-600 hover:text-blue-700 transition"
                    >
                        Clear All
                    </a>
    </div>
@endif

            <!-- task table -->
            <div class="border border-gray-200 rounded-2xl overflow-hidden">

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
                                        <h3 class="text-[15px] font-semibold text-gray-900 truncate">
                                            {{ $task->title }}
                                        </h3>

                                        <p class="text-[13px] text-gray-500 mt-1 truncate">
                                            {{ $task->description ?? 'No description' }}
                                        </p>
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
                                                title="View task"
                                                class="viewTaskButton w-8 h-8 rounded-lg flex items-center justify-center hover:bg-blue-50 hover:text-blue-500 transition"
                                                data-title="{{ e($task->title) }}"
                                                data-description="{{ e($task->description ?? 'No description') }}"
                                                data-project="{{ e($task->project->name ?? 'No project') }}"
                                                data-status="{{ e($task->status) }}"
                                                data-priority="{{ e($task->priority) }}"
                                                data-due-date="{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y') : '-' }}"
                                                data-created-at="{{ $task->created_at ? $task->created_at->format('M d, Y H:i') : '-' }}"
                                                data-updated-at="{{ $task->updated_at ? $task->updated_at->format('M d, Y H:i') : '-' }}"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                                    <path fill="currentColor" d="M12 5c5.5 0 9.5 5 9.5 7s-4 7-9.5 7S2.5 14 2.5 12s4-7 9.5-7m0 2c-4.2 0-7.1 3.4-7.5 5c.4 1.6 3.3 5 7.5 5s7.1-3.4 7.5-5C19.1 10.4 16.2 7 12 7m0 2.5a2.5 2.5 0 1 1 0 5a2.5 2.5 0 0 1 0-5"/>
                                                </svg>
                                            </button>

                                            <!-- more actions -->
                                            <div class="relative task-action-wrapper">
                                                <button
                                                    type="button"
                                                    title="More actions"
                                                    class="taskActionButton w-8 h-8 rounded-lg flex items-center justify-center hover:bg-gray-100 hover:text-gray-700 transition"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                                        <path fill="currentColor" d="M12 8q.825 0 1.413-.587T14 6t-.587-1.412T12 4t-1.412.588T10 6t.588 1.413T12 8m0 6q.825 0 1.413-.587T14 12t-.587-1.412T12 10t-1.412.588T10 12t.588 1.413T12 14m0 6q.825 0 1.413-.587T14 18t-.587-1.412T12 16t-1.412.588T10 18t.588 1.413T12 20"/>
                                                    </svg>
                                                </button>

                                                <div class="taskActionMenu hidden absolute right-0 top-10 z-[999] w-44 bg-white border border-gray-100 rounded-2xl shadow-xl p-2">
                                                    <!-- edit task -->
                                                    <button
                                                        type="button"
                                                        class="editTaskButton w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-[14px] font-medium text-gray-600 hover:bg-green-50 hover:text-green-600 transition"
                                                        data-action="{{ route('tasks.update', $task) }}"
                                                        data-title="{{ $task->title }}"
                                                        data-description="{{ $task->description }}"
                                                        data-status="{{ $task->status }}"
                                                        data-priority="{{ $task->priority }}"
                                                        data-due-date="{{ $task->due_date }}"
                                                        data-project-id="{{ $task->project_id }}"
                                                    >
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" viewBox="0 0 24 24">
                                                            <path fill="currentColor" d="M5 19h1.4l8.625-8.625l-1.4-1.4L5 17.6zm-2 2v-4.25L15.025 4.725q.3-.3.675-.462T16.5 4.1q.425 0 .813.163t.687.462l1.275 1.275q.3.3.462.688t.163.812q0 .4-.15.775t-.45.675L7.25 21z"/>
                                                        </svg>
                                                        Edit Task
                                                    </button>

                                                    <!-- delete task -->
                                                    <button
                                                        type="button"
                                                        class="deleteTaskButton w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-[14px] font-medium text-gray-600 hover:bg-red-50 hover:text-red-600 transition"
                                                        data-action="{{ route('tasks.destroy', $task) }}"
                                                        data-title="{{ $task->title }}"
                                                    >
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" viewBox="0 0 24 24">
                                                            <path fill="currentColor" d="M7 21q-.825 0-1.412-.587T5 19V6H4V4h5V3h6v1h5v2h-1v13q0 .825-.587 1.413T17 21zm2-4h2V8H9zm4 0h2V8h-2z"/>
                                                        </svg>
                                                        Delete Task
                                                    </button>
                                                </div>
                                            </div>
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

                    @if ($tasks->hasPages())
                        <div class="tf-pagination-list">
                            @if ($tasks->onFirstPage())
                                <span class="tf-page-disabled">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                        <path fill="currentColor" d="m14 7l-5 5l5 5z"/>
                                    </svg>
                                </span>
                            @else
                                <a href="{{ $tasks->previousPageUrl() }}" class="tf-page-link">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                        <path fill="currentColor" d="m14 7l-5 5l5 5z"/>
                                    </svg>
                                </a>
                            @endif

                            @foreach ($tasks->getUrlRange(1, $tasks->lastPage()) as $page => $url)
                                @if ($page == $tasks->currentPage())
                                    <span class="tf-page-active">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="tf-page-link">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if ($tasks->hasMorePages())
                                <a href="{{ $tasks->nextPageUrl() }}" class="tf-page-link">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                        <path fill="currentColor" d="m10 17l5-5l-5-5z"/>
                                    </svg>
                                </a>
                            @else
                                <span class="tf-page-disabled">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                        <path fill="currentColor" d="m10 17l5-5l-5-5z"/>
                                    </svg>
                                </span>
                            @endif
                        </div>
                    @endif
                </div>                  
            </div>

        </div>

        <!-- right panel -->
        <div class="min-w-0 space-y-6">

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

        </div>

    </section>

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
                        Create a new task and add details to get started.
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
                        id="addTaskDescription"
                        placeholder="Add more details about this task, its purpose, and any important notes..."
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-[14px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                    ></textarea>
                </div>

                <!-- project and status -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                            Project
                        </label>
                        <div class="tf-dropdown" data-dropdown>
                            <input 
                                type="hidden" 
                                name="project_id" 
                                id="addTaskProject" 
                                value="{{ request('project_id') }}" 
                                data-dropdown-input
                            >

                            <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                                <span data-dropdown-label>No project</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                                </svg>
                            </button>

                            <div class="tf-dropdown-menu" data-dropdown-menu>
                                <button 
                                    type="button" 
                                    class="tf-dropdown-option selected" 
                                    data-dropdown-option 
                                    data-value="" 
                                    data-label="No project"
                                >
                                    <span class="tf-option-indicator">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                            <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                                        </svg>
                                    </span>
                                    <span class="tf-option-label">No project</span>
                                </button>

                                @foreach ($projects as $project)
                                    <button 
                                        type="button" 
                                        class="tf-dropdown-option" 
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
                                    <span class="tf-option-indicator"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/></svg></span>
                                    <span class="tf-option-label">Pending</span>
                                    <span class="tf-option-badge tf-badge-pending"><span class="tf-badge-dot tf-dot-pending"></span>Pending</span>
                                </button>

                                <button type="button" class="tf-dropdown-option" data-dropdown-option data-value="in_progress" data-label="In Progress">
                                    <span class="tf-option-indicator"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/></svg></span>
                                    <span class="tf-option-label">In Progress</span>
                                    <span class="tf-option-badge tf-badge-in-progress"><span class="tf-badge-dot tf-dot-in-progress"></span>In Progress</span>
                                </button>

                                <button type="button" class="tf-dropdown-option" data-dropdown-option data-value="completed" data-label="Completed">
                                    <span class="tf-option-indicator"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/></svg></span>
                                    <span class="tf-option-label">Completed</span>
                                    <span class="tf-option-badge tf-badge-completed"><span class="tf-badge-dot tf-dot-completed"></span>Completed</span>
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
                                <span class="tf-option-indicator"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/></svg></span>
                                <span class="tf-option-label">Low</span>
                                <span class="tf-option-badge tf-badge-low"><span class="tf-badge-dot tf-dot-low"></span>Low</span>
                            </button>

                            <button type="button" class="tf-dropdown-option selected" data-dropdown-option data-value="medium" data-label="Medium">
                                <span class="tf-option-indicator"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/></svg></span>
                                <span class="tf-option-label">Medium</span>
                                <span class="tf-option-badge tf-badge-medium"><span class="tf-badge-dot tf-dot-medium"></span>Medium</span>
                            </button>

                            <button type="button" class="tf-dropdown-option" data-dropdown-option data-value="high" data-label="High">
                                <span class="tf-option-indicator"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/></svg></span>
                                <span class="tf-option-label">High</span>
                                <span class="tf-option-badge tf-badge-high"><span class="tf-badge-dot tf-dot-high"></span>High</span>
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
                    class="tf-btn-cancel">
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

<!-- delete task modal -->
<div 
    id="deleteTaskModal" 
    class="fixed inset-0 z-[1000] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm px-4"
>
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden">
        
        <!-- modal header -->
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
                <p id="deleteTaskTitle" class="text-[14px] font-semibold text-gray-700 truncate">
                    Task title
                </p>
            </div>
        </div>

        <!-- modal footer -->
        <div class="flex items-center gap-3 px-7 py-5 bg-gray-50 border-t border-gray-100 rounded-b-2xl">
            <button 
                type="button"
                id="cancelDeleteTaskModal"
                class="tf-btn-cancel-danger"
                >
                Cancel
            </button>

            <form id="deleteTaskForm" method="POST" class="w-full">
                @csrf
                @method('DELETE')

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

<!-- edit task modal -->
<div 
    id="editTaskModal" 
    class="fixed inset-0 z-[999] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm px-4"
>
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-2xl overflow-visible">
        
        <!-- modal header -->
        <div class="flex items-start justify-between gap-4 px-7 py-6 border-b border-gray-100 rounded-t-2xl">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-green-50 text-green-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M5 19h1.4l8.625-8.625l-1.4-1.4L5 17.6zm-2 2v-4.25L15.025 4.725q.3-.3.675-.462T16.5 4.1q.425 0 .813.163t.687.462l1.275 1.275q.3.3.462.688t.163.812q0 .4-.15.775t-.45.675L7.25 21z"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-[24px] font-bold text-gray-900">
                        Edit Task
                    </h2>
                    <p class="text-[14px] text-gray-500 mt-1">
                        Update task details, status, priority, and due date.
                    </p>
                </div>
            </div>

            <button 
                type="button" 
                id="closeEditTaskModal"
                class="w-10 h-10 rounded-xl text-gray-400 bg-gray-50 border border-gray-200 hover:text-red-500 hover:bg-red-50 hover:border-red-200 hover:scale-105 active:scale-95 flex items-center justify-center transition duration-200"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                    <path fill="currentColor" d="m12 10.6l4.95-4.95l1.4 1.4L13.4 12l4.95 4.95l-1.4 1.4L12 13.4l-4.95 4.95l-1.4-1.4L10.6 12L5.65 7.05l1.4-1.4z"/>
                </svg>
            </button>
        </div>

        <!-- modal body -->
        <form id="editTaskForm" method="POST">
            @csrf
            @method('PUT')

            <div class="px-7 py-6 space-y-5">
                
                <!-- task title -->
                <div>
                    <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                        Task Title
                    </label>
                    <input 
                        type="text" 
                        name="title"
                        id="editTaskTitle"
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
                        id="editTaskDescription"
                        rows="4"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-[14px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                    ></textarea>
                </div>

                <!-- project and status -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                            Project
                        </label>
                        <div class="tf-dropdown" data-dropdown id="editTaskProjectDropdown">
                            <input type="hidden" name="project_id" id="editTaskProject" value="" data-dropdown-input>

                            <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                                <span data-dropdown-label>No project</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                                </svg>
                            </button>

                            <div class="tf-dropdown-menu" data-dropdown-menu>
                                <button 
                                    type="button" 
                                    class="tf-dropdown-option selected" 
                                    data-dropdown-option 
                                    data-value="" 
                                    data-label="No project"
                                >
                                    <span class="tf-option-indicator">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                            <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                                        </svg>
                                    </span>
                                    <span class="tf-option-label">No project</span>
                                </button>

                                @foreach ($projects as $project)
                                    <button 
                                        type="button" 
                                        class="tf-dropdown-option" 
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

                    <div>
                        <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                            Status
                        </label>

                        <div class="tf-dropdown" data-dropdown>
                            <input type="hidden" name="status" id="editTaskStatus" value="pending" data-dropdown-input>

                            <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                                <span data-dropdown-label>Pending</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                                </svg>
                            </button>

                            <div class="tf-dropdown-menu" data-dropdown-menu>
                                <button type="button" class="tf-dropdown-option selected" data-dropdown-option data-value="pending" data-label="Pending">
                                    <span class="tf-option-indicator"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/></svg></span>
                                    <span class="tf-option-label">Pending</span>
                                    <span class="tf-option-badge tf-badge-pending"><span class="tf-badge-dot tf-dot-pending"></span>Pending</span>
                                </button>

                                <button type="button" class="tf-dropdown-option" data-dropdown-option data-value="in_progress" data-label="In Progress">
                                    <span class="tf-option-indicator"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/></svg></span>
                                    <span class="tf-option-label">In Progress</span>
                                    <span class="tf-option-badge tf-badge-in-progress"><span class="tf-badge-dot tf-dot-in-progress"></span>In Progress</span>
                                </button>

                                <button type="button" class="tf-dropdown-option" data-dropdown-option data-value="completed" data-label="Completed">
                                    <span class="tf-option-indicator"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/></svg></span>
                                    <span class="tf-option-label">Completed</span>
                                    <span class="tf-option-badge tf-badge-completed"><span class="tf-badge-dot tf-dot-completed"></span>Completed</span>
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
                        <input type="hidden" name="priority" id="editTaskPriority" value="medium" data-dropdown-input>

                        <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                            <span data-dropdown-label>Medium</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                                <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                            </svg>
                        </button>

                        <div class="tf-dropdown-menu" data-dropdown-menu>
                            <button type="button" class="tf-dropdown-option" data-dropdown-option data-value="low" data-label="Low">
                                <span class="tf-option-indicator"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/></svg></span>
                                <span class="tf-option-label">Low</span>
                                <span class="tf-option-badge tf-badge-low"><span class="tf-badge-dot tf-dot-low"></span>Low</span>
                            </button>

                            <button type="button" class="tf-dropdown-option selected" data-dropdown-option data-value="medium" data-label="Medium">
                                <span class="tf-option-indicator"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/></svg></span>
                                <span class="tf-option-label">Medium</span>
                                <span class="tf-option-badge tf-badge-medium"><span class="tf-badge-dot tf-dot-medium"></span>Medium</span>
                            </button>

                            <button type="button" class="tf-dropdown-option" data-dropdown-option data-value="high" data-label="High">
                                <span class="tf-option-indicator"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/></svg></span>
                                <span class="tf-option-label">High</span>
                                <span class="tf-option-badge tf-badge-high"><span class="tf-badge-dot tf-dot-high"></span>High</span>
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
                        id="editTaskDueDate"
                        class="w-full h-12 border border-gray-200 rounded-xl px-4 text-[14px] text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

            </div>

            <!-- modal footer -->
            <div class="flex items-center justify-end gap-4 px-7 py-5 bg-gray-50 border-t border-gray-100 rounded-b-2xl">
                <button 
                    type="button"
                    id="cancelEditTaskModal"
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

<!-- view task modal -->
<div 
    id="viewTaskModal" 
    class="fixed inset-0 z-[1000] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm px-4"
>
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-2xl overflow-hidden">
        
        <!-- modal header -->
        <div class="flex items-start justify-between gap-4 px-7 py-6 border-b border-gray-100">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M12 5c5.5 0 9.5 5 9.5 7s-4 7-9.5 7S2.5 14 2.5 12s4-7 9.5-7m0 2c-4.2 0-7.1 3.4-7.5 5c.4 1.6 3.3 5 7.5 5s7.1-3.4 7.5-5C19.1 10.4 16.2 7 12 7m0 2.5a2.5 2.5 0 1 1 0 5a2.5 2.5 0 0 1 0-5"/>
                    </svg>
                </div>

                <div class="min-w-0">
                    <h2 id="viewTaskTitle" class="text-[24px] font-bold text-gray-900 truncate">
                        Task Title
                    </h2>
                    <p class="text-[14px] text-gray-500 mt-1">
                        Full task details and information.
                    </p>
                </div>
            </div>

            <button 
                type="button" 
                id="closeViewTaskModal"
                class="w-10 h-10 rounded-xl text-gray-400 bg-gray-50 border border-gray-200 hover:text-red-500 hover:bg-red-50 hover:border-red-200 hover:scale-105 active:scale-95 flex items-center justify-center transition duration-200"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                    <path fill="currentColor" d="m12 10.6l4.95-4.95l1.4 1.4L13.4 12l4.95 4.95l-1.4 1.4L12 13.4l-4.95 4.95l-1.4-1.4L10.6 12L5.65 7.05l1.4-1.4z"/>
                </svg>
            </button>
        </div>

        <!-- modal body -->
        <div class="px-7 py-6 space-y-6">
            
            <!-- description -->
            <div>
                <h3 class="text-[14px] font-semibold text-gray-700 mb-2">
                    Description
                </h3>
                <p id="viewTaskDescription" class="text-[14px] text-gray-500 leading-relaxed bg-gray-50 border border-gray-100 rounded-xl p-4">
                    Task description
                </p>
            </div>

            <!-- details grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="border border-gray-100 rounded-xl p-4 bg-white">
                    <p class="text-[13px] text-gray-400 mb-1">Project</p>
                    <h4 id="viewTaskProject" class="text-[15px] font-semibold text-gray-800">
                        No project
                    </h4>
                </div>

                <div class="border border-gray-100 rounded-xl p-4 bg-white">
                    <p class="text-[13px] text-gray-400 mb-1">Due Date</p>
                    <h4 id="viewTaskDueDate" class="text-[15px] font-semibold text-gray-800">
                        -
                    </h4>
                </div>

                <div class="border border-gray-100 rounded-xl p-4 bg-white">
                    <p class="text-[13px] text-gray-400 mb-2">Status</p>
                    <span id="viewTaskStatus" class="inline-flex px-3 py-1 rounded-lg text-[13px] font-medium">
                        Pending
                    </span>
                </div>

                <div class="border border-gray-100 rounded-xl p-4 bg-white">
                    <p class="text-[13px] text-gray-400 mb-2">Priority</p>
                    <span id="viewTaskPriority" class="inline-flex px-3 py-1 rounded-lg text-[13px] font-medium">
                        Medium
                    </span>
                </div>

                <div class="border border-gray-100 rounded-xl p-4 bg-white">
                    <p class="text-[13px] text-gray-400 mb-1">Created At</p>
                    <h4 id="viewTaskCreatedAt" class="text-[15px] font-semibold text-gray-800">
                        -
                    </h4>
                </div>

                <div class="border border-gray-100 rounded-xl p-4 bg-white">
                    <p class="text-[13px] text-gray-400 mb-1">Updated At</p>
                    <h4 id="viewTaskUpdatedAt" class="text-[15px] font-semibold text-gray-800">
                        -
                    </h4>
                </div>
            </div>
        </div>

        <!-- modal footer -->
        <div class="flex items-center justify-end gap-4 px-7 py-5 bg-gray-50 border-t border-gray-100 rounded-b-2xl">
            <button 
                type="button"
                id="cancelViewTaskModal"
                class="tf-btn-cancel">
                Close
            </button>
        </div>
    </div>
</div>

</x-layouts.dashboard>