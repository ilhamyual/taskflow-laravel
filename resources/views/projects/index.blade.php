<x-layouts.dashboard>
    @if (session('success'))
        <div 
            id="successToast"
            class="fixed top-6 right-6 z-[1100] flex items-center gap-4 bg-white border border-green-100 shadow-xl rounded-2xl px-5 py-4"
        >
            <div class="w-10 h-10 rounded-full bg-green-50 text-green-500 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24">
                    <path fill="currentColor" d="m9 16.17l-3.88-3.88L3.7 13.7L9 19L21 7l-1.41-1.41z"/>
                </svg>
            </div>

            <div>
                <h3 class="text-[15px] font-semibold text-gray-900">Success</h3>
                <p class="text-[14px] text-gray-500">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <section class="space-y-6">

        <!-- page header -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                <div>
                    <h1 class="text-[32px] font-bold text-gray-900">
                        Projects
                    </h1>

                    <p class="text-[16px] text-gray-500 mt-2">
                        Organize your work by grouping tasks into focused projects.
                    </p>
                </div>

                <button 
                    type="button"
                    id="openAddProjectModal"
                    class="inline-flex items-center justify-center gap-2 bg-blue-500 text-white px-6 py-3 rounded-xl text-[15px] font-semibold hover:bg-blue-600 hover:-translate-y-0.5 transition duration-200"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M19 11h-6V5h-2v6H5v2h6v6h2v-6h6z"/>
                    </svg>
                    Add New Project
                </button>
            </div>
        </div>

        <!-- summary cards -->
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <!-- total projects -->
            <a 
                href="{{ route('projects.index', ['view' => request('view', 'grid')]) }}"
                class="block bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-blue-200 transition duration-200"
            >
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M10 4H2v16h20V6H12z"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-[14px] text-gray-500">Total Projects</p>
                        <h2 class="text-[28px] font-bold text-gray-900">{{ $totalProjects }}</h2>
                        <p class="text-[12px] text-gray-400">All projects you created</p>
                    </div>
                </div>
            </a>

            <!-- active projects -->
            <a 
                href="{{ route('projects.index', ['status' => 'active', 'view' => request('view', 'grid')]) }}"
                class="block bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-green-200 transition duration-200"
            >
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-green-50 text-green-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M12 2a10 10 0 1 0 10 10h-2a8 8 0 1 1-8-8zm-1 14.5l6-4.5l-6-4.5z"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-[14px] text-gray-500">Active Projects</p>
                        <h2 class="text-[28px] font-bold text-gray-900">{{ $activeProjects }}</h2>
                        <p class="text-[12px] text-gray-400">Currently in progress</p>
                    </div>
                </div>
            </a>

            <!-- completed projects -->
            <a 
                href="{{ route('projects.index', ['status' => 'completed', 'view' => request('view', 'grid')]) }}"
                class="block bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-purple-200 transition duration-200"
            >
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24">
                            <path fill="currentColor" d="m9 16.17l-3.88-3.88L3.7 13.7L9 19L21 7l-1.41-1.41z"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-[14px] text-gray-500">Completed Projects</p>
                        <h2 class="text-[28px] font-bold text-gray-900">{{ $completedProjects }}</h2>
                        <p class="text-[12px] text-gray-400">Finished projects</p>
                    </div>
                </div>
            </a>

            <!-- archived projects -->
            <a 
                href="{{ route('projects.index', ['status' => 'archived', 'view' => request('view', 'grid')]) }}"
                class="block bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-gray-300 transition duration-200"
            >
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-gray-100 text-gray-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M20.54 5.23L19.15 3.55C18.88 3.21 18.47 3 18 3H6c-.47 0-.88.21-1.16.55L3.46 5.23C3.17 5.57 3 6 3 6.45V19c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V6.45c0-.45-.17-.88-.46-1.22M12 17.5L6.5 12H10v-2h4v2h3.5zM5.12 5l.81-1h12.14l.94 1z"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-[14px] text-gray-500">Archived Projects</p>
                        <h2 class="text-[28px] font-bold text-gray-900">{{ $archivedProjects }}</h2>
                        <p class="text-[12px] text-gray-400">Stored projects</p>
                    </div>
                </div>
            </a>

        </section>

        <!-- projects grid -->
        <section class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">

            <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-[22px] font-bold text-gray-900">
                        Project List
                    </h2>
                    <p class="text-[14px] text-gray-500 mt-1">
                        Track each project and monitor its task progress.
                    </p>
                </div>

                <form 
                    id="projectFilterForm"
                    method="GET" 
                    action="{{ route('projects.index') }}" 
                    class="flex flex-col lg:flex-row gap-3 w-full xl:w-auto"
                >
                    <input type="hidden" name="view" value="{{ request('view', 'grid') }}">
                    
                    <!-- search -->
                    <div class="relative w-full lg:w-[360px]">
                        <input 
                            id="projectSearchInput"
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search projects..."
                            autocomplete="off"
                            class="w-full h-12 border border-gray-200 rounded-xl pl-11 pr-4 text-[14px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2" viewBox="0 0 24 24">
                            <path fill="currentColor" d="m19.6 21l-6.3-6.3q-.75.6-1.725.95T9.5 16q-2.725 0-4.612-1.887T3 9.5t1.888-4.612T9.5 3t4.613 1.888T16 9.5q0 1.1-.35 2.075T14.7 13.3L21 19.6zM9.5 14q1.875 0 3.188-1.312T14 9.5t-1.312-3.187T9.5 5T6.313 6.313T5 9.5t1.313 3.188T9.5 14"/>
                        </svg>
                    </div>

                    <!-- status -->
                    @php
                        $projectStatusLabel = match(request('status')) {
                            'active' => 'Active',
                            'completed' => 'Completed',
                            'archived' => 'Archived',
                            default => 'All Statuses',
                        };
                    @endphp

                    <div class="tf-dropdown w-full lg:w-[220px]" data-dropdown data-auto-submit="true">
                        <input type="hidden" name="status" value="{{ request('status') }}" data-dropdown-input>

                        <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                            <span class="text-gray-500 mr-2">Status</span>
                            <span data-dropdown-label>{{ $projectStatusLabel }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                                <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                            </svg>
                        </button>

                        <div class="tf-dropdown-menu" data-dropdown-menu>
                            <button type="button" class="tf-dropdown-option {{ request('status') == '' ? 'selected' : '' }}" data-dropdown-option data-value="" data-label="All Statuses">
                                <span class="tf-option-indicator">✓</span>
                                <span class="tf-option-label">All Statuses</span>
                            </button>

                            <button type="button" class="tf-dropdown-option {{ request('status') === 'active' ? 'selected' : '' }}" data-dropdown-option data-value="active" data-label="Active">
                                <span class="tf-option-indicator">✓</span>
                                <span class="tf-option-label">Active</span>
                            </button>

                            <button type="button" class="tf-dropdown-option {{ request('status') === 'completed' ? 'selected' : '' }}" data-dropdown-option data-value="completed" data-label="Completed">
                                <span class="tf-option-indicator">✓</span>
                                <span class="tf-option-label">Completed</span>
                            </button>

                            <button type="button" class="tf-dropdown-option {{ request('status') === 'archived' ? 'selected' : '' }}" data-dropdown-option data-value="archived" data-label="Archived">
                                <span class="tf-option-indicator">✓</span>
                                <span class="tf-option-label">Archived</span>
                            </button>
                        </div>
                    </div>

                    <!-- sort -->
                    @php
                        $projectSortLabel = match(request('sort', 'recent')) {
                            'latest' => 'Newest',
                            'oldest' => 'Oldest',
                            'name' => 'Name A-Z',
                            default => 'Recently Updated',
                        };
                    @endphp

                    <div class="tf-dropdown w-full lg:w-[260px]" data-dropdown data-auto-submit="true">
                        <input type="hidden" name="sort" value="{{ request('sort', 'recent') }}" data-dropdown-input>

                        <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                            <span class="text-gray-500 mr-2">Sort by</span>
                            <span data-dropdown-label>{{ $projectSortLabel }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                                <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                            </svg>
                        </button>

                        <div class="tf-dropdown-menu" data-dropdown-menu>
                            <button type="button" class="tf-dropdown-option {{ request('sort', 'recent') === 'recent' ? 'selected' : '' }}" data-dropdown-option data-value="recent" data-label="Recently Updated">
                                <span class="tf-option-indicator">✓</span>
                                <span class="tf-option-label">Recently Updated</span>
                            </button>

                            <button type="button" class="tf-dropdown-option {{ request('sort') === 'latest' ? 'selected' : '' }}" data-dropdown-option data-value="latest" data-label="Newest">
                                <span class="tf-option-indicator">✓</span>
                                <span class="tf-option-label">Newest</span>
                            </button>

                            <button type="button" class="tf-dropdown-option {{ request('sort') === 'oldest' ? 'selected' : '' }}" data-dropdown-option data-value="oldest" data-label="Oldest">
                                <span class="tf-option-indicator">✓</span>
                                <span class="tf-option-label">Oldest</span>
                            </button>

                            <button type="button" class="tf-dropdown-option {{ request('sort') === 'name' ? 'selected' : '' }}" data-dropdown-option data-value="name" data-label="Name A-Z">
                                <span class="tf-option-indicator">✓</span>
                                <span class="tf-option-label">Name A-Z</span>
                            </button>
                        </div>
                    </div>
                    
                    <!-- view mode toggle -->
                    <div class="h-12 inline-flex rounded-xl border border-gray-200 bg-white overflow-hidden">
                        <a 
                            href="{{ request()->fullUrlWithQuery(['view' => 'grid']) }}"
                            class="w-12 h-12 flex items-center justify-center transition
                                {{ request('view', 'grid') === 'grid' 
                                    ? 'bg-blue-50 text-blue-500' 
                                    : 'text-gray-400 hover:bg-gray-50 hover:text-gray-600' 
                                }}"
                            title="Grid view"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M4 4h6v6H4zm10 0h6v6h-6zM4 14h6v6H4zm10 0h6v6h-6z"/>
                            </svg>
                        </a>

                        <a 
                            href="{{ request()->fullUrlWithQuery(['view' => 'list']) }}"
                            class="w-12 h-12 flex items-center justify-center border-l border-gray-200 transition
                                {{ request('view') === 'list' 
                                    ? 'bg-blue-50 text-blue-500' 
                                    : 'text-gray-400 hover:bg-gray-50 hover:text-gray-600' 
                                }}"
                            title="List view"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M4 6h3v3H4zm5 .5h11v2H9zM4 10.5h3v3H4zm5 .5h11v2H9zM4 15h3v3H4zm5 .5h11v2H9z"/>
                            </svg>
                        </a>
                    </div>

                    <!-- hidden search submit -->
                    <button type="submit" class="hidden">
                        Search
                    </button>
                </form>
            </div>

            @if ($projects->count() > 0)
                @php
                    $viewMode = request('view', 'grid');
                @endphp

                @if ($viewMode === 'list')
                    <!-- list view -->
                    <div class="border border-gray-200 rounded-2xl overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[900px]">
                                <thead class="bg-gray-50 border-b border-gray-200">
                                    <tr>
                                        <th class="px-5 py-4 text-left text-[14px] font-semibold text-gray-600">
                                            Project
                                        </th>
                                        <th class="px-5 py-4 text-left text-[14px] font-semibold text-gray-600">
                                            Status
                                        </th>
                                        <th class="px-5 py-4 text-left text-[14px] font-semibold text-gray-600">
                                            Tasks
                                        </th>
                                        <th class="px-5 py-4 text-left text-[14px] font-semibold text-gray-600">
                                            Progress
                                        </th>
                                        <th class="px-5 py-4 text-left text-[14px] font-semibold text-gray-600">
                                            Created
                                        </th>
                                        <th class="px-5 py-4 text-center text-[14px] font-semibold text-gray-600">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($projects as $project)
                                        @php
                                            $progress = $project->tasks_count > 0
                                                ? round(($project->completed_tasks_count / $project->tasks_count) * 100)
                                                : 0;

                                            $statusClass = match($project->status) {
                                                'completed' => 'bg-green-50 text-green-600',
                                                'archived' => 'bg-gray-100 text-gray-600',
                                                default => 'bg-blue-50 text-blue-600',
                                            };

                                            $statusLabel = ucfirst($project->status);
                                        @endphp

                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-5 py-4">
                                                <div class="flex items-center gap-4">
                                                    @php
                                                        $projectIconClass = match($project->status) {
                                                            'active' => 'bg-green-50 text-green-500',
                                                            'completed' => 'bg-purple-50 text-purple-500',
                                                            'archived' => 'bg-gray-100 text-gray-500',
                                                            default => 'bg-blue-50 text-blue-500',
                                                        };
                                                    @endphp

                                                    <div class="w-11 h-11 rounded-xl {{ $projectIconClass }} flex items-center justify-center flex-shrink-0">

                                                        @if ($project->status === 'active')
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24">
                                                                <path fill="currentColor" d="M12 2a10 10 0 1 0 10 10h-2a8 8 0 1 1-8-8zm1 1v10l7-4z"/>
                                                            </svg>

                                                        @elseif ($project->status === 'completed')
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24">
                                                                <path fill="currentColor" d="m9 16.17l-3.88-3.88L3.7 13.7L9 19L21 7l-1.41-1.41z"/>
                                                            </svg>

                                                        @elseif ($project->status === 'archived')
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24">
                                                                <path fill="currentColor" d="M20.54 5.23L19.15 3.55C18.88 3.21 18.47 3 18 3H6c-.47 0-.88.21-1.16.55L3.46 5.23C3.17 5.57 3 6.02 3 6.5V19c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V6.5c0-.48-.17-.93-.46-1.27M12 17.5L6.5 12H10v-2h4v2h3.5zM5.12 5l.81-1h12l.94 1z"/>
                                                            </svg>

                                                        @else
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24">
                                                                <path fill="currentColor" d="M10 4H2v16h20V6H12zm0 2l2 2h8v10H4V6z"/>
                                                            </svg>
                                                        @endif

                                                    </div>

                                                    <div class="min-w-0">
                                                        <a 
                                                            href="{{ route('projects.show', $project) }}"
                                                            class="hover:text-blue-500 transition"
                                                        >
                                                            {{ $project->name }}
                                                        </a>
                                                        <p class="text-[13px] text-gray-500 truncate max-w-[300px]">
                                                            {{ $project->description ?? 'No description available.' }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="px-5 py-4">
                                                <span class="px-3 py-1 rounded-lg text-[12px] font-semibold {{ $statusClass }}">
                                                    {{ $statusLabel }}
                                                </span>
                                            </td>

                                            <td class="px-5 py-4 text-[14px] text-gray-600">
                                                {{ $project->completed_tasks_count }} / {{ $project->tasks_count }} tasks
                                            </td>

                                            <td class="px-5 py-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-32 h-2 bg-gray-200 rounded-full overflow-hidden">
                                                        <div 
                                                            class="h-2 bg-blue-500 rounded-full"
                                                            style="width: {{ $progress }}%;"
                                                        ></div>
                                                    </div>

                                                    <span class="text-[13px] text-gray-500">
                                                        {{ $progress }}%
                                                    </span>
                                                </div>
                                            </td>

                                            <td class="px-5 py-4 text-[14px] text-gray-500">
                                                {{ $project->created_at->format('M d, Y') }}
                                            </td>

                                                <td class="px-5 py-4">
                                                    <div class="flex items-center justify-end gap-1 text-gray-400 relative">

                                                        <!-- view project detail -->
                                                        <a 
                                                            href="{{ route('projects.show', $project) }}"
                                                            title="View project details"
                                                            class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-blue-50 hover:text-blue-500 transition"
                                                        >
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                                                <path fill="currentColor" d="M12 5c5.5 0 9.5 5 9.5 7s-4 7-9.5 7S2.5 14 2.5 12s4-7 9.5-7m0 2c-4.2 0-7.1 3.4-7.5 5c.4 1.6 3.3 5 7.5 5s7.1-3.4 7.5-5C19.1 10.4 16.2 7 12 7m0 2.5a2.5 2.5 0 1 1 0 5a2.5 2.5 0 0 1 0-5"/>
                                                            </svg>
                                                        </a>

                                                        <!-- view project tasks -->
                                                        <a 
                                                            href="{{ route('tasks.index', ['project_id' => $project->id]) }}"
                                                            title="View project tasks"
                                                            class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-blue-50 hover:text-blue-500 transition"
                                                        >
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                                                <path fill="currentColor" d="M19 3h-4.18C14.4 1.84 13.3 1 12 1S9.6 1.84 9.18 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2m-7 0c.55 0 1 .45 1 1s-.45 1-1 1s-1-.45-1-1s.45-1 1-1m7 16H5V5h2v3h10V5h2z"/>
                                                            </svg>
                                                        </a>

                                                        <!-- more actions -->
                                                        <div class="relative project-action-wrapper">
                                                            <button 
                                                                type="button"
                                                                class="projectActionButton w-8 h-8 rounded-lg flex items-center justify-center hover:bg-gray-100 hover:text-gray-700 transition"
                                                                title="More actions"
                                                            >
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                                                    <path fill="currentColor" d="M12 8q.825 0 1.413-.587T14 6t-.587-1.412T12 4t-1.412.588T10 6t.588 1.413T12 8m0 6q.825 0 1.413-.587T14 12t-.587-1.412T12 10t-1.412.588T10 12t.588 1.413T12 14m0 6q.825 0 1.413-.587T14 18t-.587-1.412T12 16t-1.412.588T10 18t.588 1.413T12 20"/>
                                                                </svg>
                                                            </button>

                                                            <div class="projectActionMenu hidden absolute right-0 top-10 z-[999] w-44 bg-white border border-gray-100 rounded-2xl shadow-xl p-2">

                                                                <!-- edit project -->
                                                                <button 
                                                                    type="button"
                                                                    class="editProjectButton w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-[14px] font-medium text-gray-600 hover:bg-green-50 hover:text-green-600 transition"
                                                                    data-action="{{ route('projects.update', $project) }}"
                                                                    data-name="{{ $project->name }}"
                                                                    data-description="{{ $project->description }}"
                                                                    data-status="{{ $project->status }}"
                                                                >
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" viewBox="0 0 24 24">
                                                                        <path fill="currentColor" d="M5 19h1.4l8.625-8.625l-1.4-1.4L5 17.6zm-2 2v-4.25L15.025 4.725q.3-.3.675-.462T16.5 4.1q.425 0 .813.163t.687.462l1.275 1.275q.3.3.462.688t.163.812q0 .4-.15.775t-.45.675L7.25 21z"/>
                                                                    </svg>
                                                                    Edit Project
                                                                </button>

                                                                <!-- delete project -->
                                                                <button 
                                                                    type="button"
                                                                    class="deleteProjectButton w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-[14px] font-medium text-gray-600 hover:bg-red-50 hover:text-red-600 transition"
                                                                    data-action="{{ route('projects.destroy', $project) }}"
                                                                    data-name="{{ $project->name }}"
                                                                >
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" viewBox="0 0 24 24">
                                                                        <path fill="currentColor" d="M7 21q-.825 0-1.412-.587T5 19V6H4V4h5V3h6v1h5v2h-1v13q0 .825-.587 1.413T17 21zm2-4h2V8H9zm4 0h2V8h-2z"/>
                                                                    </svg>
                                                                    Delete Project
                                                                </button>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </td> 
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @else

                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                        @foreach ($projects as $project)
                        @php
                            $progress = $project->tasks_count > 0
                                ? round(($project->completed_tasks_count / $project->tasks_count) * 100)
                                : 0;

                            $statusClass = match($project->status) {
                                'completed' => 'bg-green-50 text-green-600',
                                'archived' => 'bg-gray-100 text-gray-600',
                                default => 'bg-blue-50 text-blue-600',
                            };

                            $statusLabel = ucfirst($project->status);
                        @endphp

                        <div class="border border-gray-200 rounded-2xl p-5 bg-white hover:shadow-lg hover:-translate-y-1 transition duration-200">
                            
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex items-start gap-4 min-w-0">
                                    @php
                                        $projectIconClass = match($project->status) {
                                            'active' => 'bg-green-50 text-green-500',
                                            'completed' => 'bg-purple-50 text-purple-500',
                                            'archived' => 'bg-gray-100 text-gray-500',
                                            default => 'bg-blue-50 text-blue-500',
                                        };
                                    @endphp

                                    <div class="w-14 h-14 rounded-xl {{ $projectIconClass }} flex items-center justify-center flex-shrink-0">

                                        @if ($project->status === 'active')
                                            <!-- active icon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24">
                                                <path fill="currentColor" d="M12 2a10 10 0 1 0 10 10h-2a8 8 0 1 1-8-8zm1 1v10l7-4z"/>
                                            </svg>

                                        @elseif ($project->status === 'completed')
                                            <!-- completed icon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24">
                                                <path fill="currentColor" d="m9 16.17l-3.88-3.88L3.7 13.7L9 19L21 7l-1.41-1.41z"/>
                                            </svg>

                                        @elseif ($project->status === 'archived')
                                            <!-- archived icon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24">
                                                <path fill="currentColor" d="M20.54 5.23L19.15 3.55C18.88 3.21 18.47 3 18 3H6c-.47 0-.88.21-1.16.55L3.46 5.23C3.17 5.57 3 6.02 3 6.5V19c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V6.5c0-.48-.17-.93-.46-1.27M12 17.5L6.5 12H10v-2h4v2h3.5zM5.12 5l.81-1h12l.94 1z"/>
                                            </svg>

                                        @else
                                            <!-- default folder icon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24">
                                                <path fill="currentColor" d="M10 4H2v16h20V6H12zm0 2l2 2h8v10H4V6z"/>
                                            </svg>
                                        @endif

                                    </div>

                                    <div class="min-w-0">
                                        <h3 class="text-[17px] font-bold text-gray-900 truncate">
                                            <a 
                                                href="{{ route('projects.show', $project) }}"
                                                class="hover:text-blue-500 transition"
                                            >
                                                {{ $project->name }}
                                            </a>
                                        </h3>

                                        <p class="text-[14px] text-gray-500 mt-1 line-clamp-2">
                                            {{ $project->description ?? 'No description available.' }}
                                        </p>
                                    </div>
                                </div>

                                <span class="px-3 py-1 rounded-lg text-[12px] font-semibold {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </div>

                            <div class="mt-5 flex items-center justify-between text-[14px] text-gray-500">
                                <span>
                                    {{ $project->completed_tasks_count }} / {{ $project->tasks_count }} tasks
                                </span>

                                <span>
                                    {{ $progress }}%
                                </span>
                            </div>

                            <div class="mt-3 w-full h-2 bg-gray-200 rounded-full overflow-hidden">
                                <div 
                                    class="h-2 bg-blue-500 rounded-full"
                                    style="width: {{ $progress }}%;"
                                ></div>
                            </div>

                            <div class="mt-5 flex items-center justify-between text-[13px] text-gray-500">
                                <span>
                                    Created {{ $project->created_at->format('M d, Y') }}
                                </span>

                                <span>
                                    {{ $project->tasks_count }} total tasks
                                </span>
                            </div>

                            <div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2">
                                    <a 
                                        href="{{ route('projects.show', $project) }}"
                                        class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-gray-900 text-white text-[14px] font-semibold hover:bg-gray-800 transition"
                                    >
                                        Details
                                    </a>

                                    <a 
                                        href="{{ route('tasks.index', ['project_id' => $project->id]) }}"
                                        class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-50 text-blue-600 text-[14px] font-semibold hover:bg-blue-100 transition"
                                    >
                                        Tasks
                                    </a>
                                </div>

                                <div class="relative project-action-wrapper">
                                    <button 
                                        type="button"
                                        class="projectActionButton w-10 h-10 rounded-xl flex items-center justify-center text-gray-400 hover:bg-gray-50 hover:text-gray-700 transition"
                                        title="More actions"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                            <path fill="currentColor" d="M12 8q.825 0 1.413-.587T14 6t-.587-1.412T12 4t-1.412.588T10 6t.588 1.413T12 8m0 6q.825 0 1.413-.587T14 12t-.587-1.412T12 10t-1.412.588T10 12t.588 1.413T12 14m0 6q.825 0 1.413-.587T14 18t-.587-1.412T12 16t-1.412.588T10 18t.588 1.413T12 20"/>
                                        </svg>
                                    </button>

                                    <div class="projectActionMenu hidden absolute right-0 bottom-12 z-50 w-44 bg-white border border-gray-100 rounded-2xl shadow-xl p-2">
                                        <button 
                                            type="button"
                                            class="editProjectButton w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-[14px] font-medium text-gray-600 hover:bg-green-50 hover:text-green-600 transition"
                                            data-action="{{ route('projects.update', $project) }}"
                                            data-name="{{ $project->name }}"
                                            data-description="{{ $project->description }}"
                                            data-status="{{ $project->status }}"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" viewBox="0 0 24 24">
                                                <path fill="currentColor" d="M5 19h1.4l8.625-8.625l-1.4-1.4L5 17.6zm-2 2v-4.25L15.025 4.725q.3-.3.675-.462T16.5 4.1q.425 0 .813.163t.687.462l1.275 1.275q.3.3.462.688t.163.812q0 .4-.15.775t-.45.675L7.25 21z"/>
                                            </svg>
                                            Edit Project
                                        </button>

                                        <button 
                                            type="button"
                                            class="deleteProjectButton w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-[14px] font-medium text-gray-600 hover:bg-red-50 hover:text-red-600 transition"
                                            data-action="{{ route('projects.destroy', $project) }}"
                                            data-name="{{ $project->name }}"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" viewBox="0 0 24 24">
                                                <path fill="currentColor" d="M7 21q-.825 0-1.412-.587T5 19V6H4V4h5V3h6v1h5v2h-1v13q0 .825-.587 1.413T17 21zm2-4h2V8H9zm4 0h2V8h-2z"/>
                                            </svg>
                                            Delete Project
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @endif

                <!-- pagination project taruh di sini -->
                @if ($projects->hasPages())
                    <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-t border-gray-100 pt-5">
                        <p class="text-[14px] text-gray-500">
                            Showing
                            <span class="font-semibold text-gray-700">{{ $projects->firstItem() }}</span>
                            to
                            <span class="font-semibold text-gray-700">{{ $projects->lastItem() }}</span>
                            of
                            <span class="font-semibold text-gray-700">{{ $projects->total() }}</span>
                            projects
                        </p>

                        <div class="flex items-center gap-2">
                            @if ($projects->onFirstPage())
                                <span class="px-4 py-2 rounded-xl border border-gray-200 bg-gray-50 text-gray-300 text-[14px] font-semibold cursor-not-allowed">
                                    Previous
                                </span>
                            @else
                                <a 
                                    href="{{ $projects->previousPageUrl() }}"
                                    class="px-4 py-2 rounded-xl border border-gray-200 bg-white text-gray-600 text-[14px] font-semibold hover:bg-blue-50 hover:border-blue-200 hover:text-blue-600 transition"
                                >
                                    Previous
                                </a>
                            @endif

                            <span class="px-4 py-2 rounded-xl bg-blue-50 text-blue-600 text-[14px] font-semibold">
                                Page {{ $projects->currentPage() }} of {{ $projects->lastPage() }}
                            </span>

                            @if ($projects->hasMorePages())
                                <a 
                                    href="{{ $projects->nextPageUrl() }}"
                                    class="px-4 py-2 rounded-xl border border-gray-200 bg-white text-gray-600 text-[14px] font-semibold hover:bg-blue-50 hover:border-blue-200 hover:text-blue-600 transition"
                                >
                                    Next
                                </a>
                            @else
                                <span class="px-4 py-2 rounded-xl border border-gray-200 bg-gray-50 text-gray-300 text-[14px] font-semibold cursor-not-allowed">
                                    Next
                                </span>
                            @endif
                        </div>
                    </div>
                @endif
            @else
                <div class="text-center py-16">
                    <div class="w-20 h-20 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center mx-auto mb-5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M10 4H2v16h20V6H12z"/>
                        </svg>
                    </div>

                    <h3 class="text-[22px] font-bold text-gray-900">
                        No projects yet
                    </h3>

                    <p class="text-[15px] text-gray-500 mt-2">
                        Create your first project to organize your tasks better.
                    </p>
                </div>
            @endif

        </section>

    </section>

    <!-- add project modal -->
    <div 
        id="addProjectModal" 
        class="fixed inset-0 z-[999] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm px-4"
    >
        <div class="w-full max-w-xl bg-white rounded-2xl shadow-2xl overflow-visible">
            
            <!-- modal header -->
            <div class="flex items-start justify-between gap-4 px-7 py-6 border-b border-gray-100 rounded-t-2xl">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M10 4H2v16h20V6H12z"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-[24px] font-bold text-gray-900">
                            Add New Project
                        </h2>
                        <p class="text-[14px] text-gray-500 mt-1">
                            Create a project to organize related tasks.
                        </p>
                    </div>
                </div>

                <button 
                    type="button" 
                    id="closeAddProjectModal"
                    class="w-10 h-10 rounded-xl text-gray-400 bg-gray-50 border border-gray-200 hover:text-red-500 hover:bg-red-50 hover:border-red-200 hover:scale-105 active:scale-95 flex items-center justify-center transition duration-200"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                        <path fill="currentColor" d="m12 10.6l4.95-4.95l1.4 1.4L13.4 12l4.95 4.95l-1.4 1.4L12 13.4l-4.95 4.95l-1.4-1.4L10.6 12L5.65 7.05l1.4-1.4z"/>
                    </svg>
                </button>
            </div>

            <!-- modal body -->
            <form action="{{ route('projects.store') }}" method="POST">
                @csrf

                <div class="px-7 py-6 space-y-5">
                    <div>
                        <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                            Project Name
                        </label>
                        <input 
                            type="text" 
                            name="name"
                            id="addProjectName"
                            placeholder="Example: Portfolio Website"
                            class="w-full h-12 border border-gray-200 rounded-xl px-4 text-[14px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    <div>
                        <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                            Description
                        </label>
                        <textarea 
                            name="description"
                            rows="4"
                            placeholder="Write a short description about this project..."
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-[14px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                        ></textarea>
                    </div>

                    <div>
                        <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                            Status
                        </label>

                        <div class="tf-dropdown" data-dropdown>
                            <input type="hidden" name="status" value="active" data-dropdown-input>

                            <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                                <span data-dropdown-label>Active</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                                </svg>
                            </button>

                            <div class="tf-dropdown-menu" data-dropdown-menu>
                                <button 
                                    type="button" 
                                    class="tf-dropdown-option selected" 
                                    data-dropdown-option 
                                    data-value="active" 
                                    data-label="Active"
                                >
                                    <span class="tf-option-indicator">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                            <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                                        </svg>
                                    </span>

                                    <span class="tf-option-label">Active</span>

                                    <span class="tf-option-badge tf-badge-in-progress">
                                        <span class="tf-badge-dot tf-dot-in-progress"></span>
                                        Active
                                    </span>
                                </button>

                                <button 
                                    type="button" 
                                    class="tf-dropdown-option" 
                                    data-dropdown-option 
                                    data-value="completed" 
                                    data-label="Completed"
                                >
                                    <span class="tf-option-indicator">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                            <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                                        </svg>
                                    </span>

                                    <span class="tf-option-label">Completed</span>

                                    <span class="tf-option-badge tf-badge-completed">
                                        <span class="tf-badge-dot tf-dot-completed"></span>
                                        Completed
                                    </span>
                                </button>

                                <button 
                                    type="button" 
                                    class="tf-dropdown-option" 
                                    data-dropdown-option 
                                    data-value="archived" 
                                    data-label="Archived"
                                >
                                    <span class="tf-option-indicator">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                            <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                                        </svg>
                                    </span>

                                    <span class="tf-option-label">Archived</span>

                                    <span class="tf-option-badge tf-badge-pending">
                                        <span class="tf-badge-dot tf-dot-pending"></span>
                                        Archived
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- modal footer -->
                <div class="flex items-center justify-end gap-3 px-7 py-5 bg-gray-50 border-t border-gray-100 rounded-b-2xl">
                    <button 
                        type="button"
                        id="cancelAddProjectModal"
                        class="tf-btn-cancel"
                    >
                        Cancel
                    </button>

                    <button 
                        type="submit"
                        class="px-7 py-3 rounded-xl bg-blue-500 text-white font-semibold hover:bg-blue-600 hover:-translate-y-0.5 active:translate-y-0 active:scale-95 transition duration-200"
                    >
                        Create Project
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- edit project modal -->
    <div 
        id="editProjectModal" 
        class="fixed inset-0 z-[999] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm px-4"
    >
        <div class="w-full max-w-xl bg-white rounded-2xl shadow-2xl overflow-visible">
            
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
                            Edit Project
                        </h2>
                        <p class="text-[14px] text-gray-500 mt-1">
                            Update project information and status.
                        </p>
                    </div>
                </div>

                <button 
                    type="button" 
                    id="closeEditProjectModal"
                    class="w-10 h-10 rounded-xl text-gray-400 bg-gray-50 border border-gray-200 hover:text-red-500 hover:bg-red-50 hover:border-red-200 hover:scale-105 active:scale-95 flex items-center justify-center transition duration-200"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                        <path fill="currentColor" d="m12 10.6l4.95-4.95l1.4 1.4L13.4 12l4.95 4.95l-1.4 1.4L12 13.4l-4.95 4.95l-1.4-1.4L10.6 12L5.65 7.05l1.4-1.4z"/>
                    </svg>
                </button>
            </div>

            <!-- modal body -->
            <form id="editProjectForm" action="#" method="POST">
                @csrf
                @method('PUT')

                <div class="px-7 py-6 space-y-5">
                    <div>
                        <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                            Project Name
                        </label>
                        <input 
                            type="text" 
                            name="name"
                            id="editProjectName"
                            placeholder="Example: Portfolio Website"
                            class="w-full h-12 border border-gray-200 rounded-xl px-4 text-[14px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    <div>
                        <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                            Description
                        </label>
                        <textarea 
                            name="description"
                            id="editProjectDescription"
                            rows="4"
                            placeholder="Write a short description about this project..."
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-[14px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                        ></textarea>
                    </div>

                    <div>
                        <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                            Status
                        </label>

                        <div class="tf-dropdown" data-dropdown id="editProjectStatusDropdown">
                            <input type="hidden" name="status" id="editProjectStatus" value="active" data-dropdown-input>

                            <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                                <span data-dropdown-label>Active</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                                </svg>
                            </button>

                            <div class="tf-dropdown-menu" data-dropdown-menu>
                                <button 
                                    type="button" 
                                    class="tf-dropdown-option selected" 
                                    data-dropdown-option 
                                    data-value="active" 
                                    data-label="Active"
                                >
                                    <span class="tf-option-indicator">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                            <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                                        </svg>
                                    </span>

                                    <span class="tf-option-label">Active</span>

                                    <span class="tf-option-badge tf-badge-in-progress">
                                        <span class="tf-badge-dot tf-dot-in-progress"></span>
                                        Active
                                    </span>
                                </button>

                                <button 
                                    type="button" 
                                    class="tf-dropdown-option" 
                                    data-dropdown-option 
                                    data-value="completed" 
                                    data-label="Completed"
                                >
                                    <span class="tf-option-indicator">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                            <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                                        </svg>
                                    </span>

                                    <span class="tf-option-label">Completed</span>

                                    <span class="tf-option-badge tf-badge-completed">
                                        <span class="tf-badge-dot tf-dot-completed"></span>
                                        Completed
                                    </span>
                                </button>

                                <button 
                                    type="button" 
                                    class="tf-dropdown-option" 
                                    data-dropdown-option 
                                    data-value="archived" 
                                    data-label="Archived"
                                >
                                    <span class="tf-option-indicator">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                            <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                                        </svg>
                                    </span>

                                    <span class="tf-option-label">Archived</span>

                                    <span class="tf-option-badge tf-badge-pending">
                                        <span class="tf-badge-dot tf-dot-pending"></span>
                                        Archived
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- modal footer -->
                <div class="flex items-center justify-end gap-3 px-7 py-5 bg-gray-50 border-t border-gray-100 rounded-b-2xl">
                    <button 
                        type="button"
                        id="cancelEditProjectModal"
                        class="tf-btn-cancel"
                    >
                        Cancel
                    </button>

                    <button 
                        type="submit"
                        class="px-7 py-3 rounded-xl bg-green-500 text-white font-semibold hover:bg-green-600 hover:-translate-y-0.5 active:translate-y-0 active:scale-95 transition duration-200"
                    >
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- delete project modal -->
    <div 
        id="deleteProjectModal" 
        class="fixed inset-0 z-[999] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm px-4"
    >
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="px-7 py-7 text-center">
                <div class="w-16 h-16 rounded-full bg-red-50 text-red-500 flex items-center justify-center mx-auto mb-5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M7 21q-.825 0-1.412-.587T5 19V6H4V4h5V3h6v1h5v2h-1v13q0 .825-.587 1.413T17 21zm2-4h2V8H9zm4 0h2V8h-2z"/>
                    </svg>
                </div>

                <h2 class="text-[24px] font-bold text-gray-900">
                    Delete Project?
                </h2>

                <p class="text-[15px] text-gray-500 mt-2">
                    Are you sure you want to delete 
                    <span id="deleteProjectName" class="font-semibold text-gray-800"></span>?
                    This action cannot be undone.
                </p>

                <form id="deleteProjectForm" method="POST" class="mt-7 flex items-center justify-center gap-3">
                    @csrf
                    @method('DELETE')

                    <button 
                        type="button" 
                        id="cancelDeleteProjectModal"
                        class="tf-btn-cancel"
                    >
                        Cancel
                    </button>

                    <button 
                        type="submit"
                        class="px-7 py-3 rounded-xl bg-red-500 text-white font-semibold hover:bg-red-600 hover:-translate-y-0.5 active:translate-y-0 active:scale-95 transition duration-200"
                    >
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.dashboard>