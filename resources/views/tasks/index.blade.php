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
            @include('tasks.components.task-stats')

            <!-- filters -->
            @include('tasks.components.task-filters')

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
            @include('tasks.components.task-table')

        </div>

        <!-- right panel -->
        <div class="min-w-0 space-y-6">

        <!-- upcoming deadlines -->
        @include('tasks.components.upcoming-deadlines')


        <!-- productivity progress -->
        @include('tasks.components.productivity-progress')


        </div>

    </section>

<!-- advance filter -->
@include('tasks.components.advanced-filter')

<x-tasks.add-modal
    :projects="$projects"
/>

<x-tasks.delete-modal />

<x-tasks.edit-modal
    :projects="$projects"
/>

<!-- view task modal -->
<div 
    id="viewTaskModal" 
    class="fixed inset-0 z-[1000] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm px-4">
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