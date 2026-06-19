<aside id="sidebar" class="hidden md:flex w-[280px] h-screen bg-white border-r border-gray-200 flex-col overflow-y-auto">
    <div>
        <!-- logo sticky -->
        <div class="sticky top-0 z-20 bg-white px-5 py-6 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <img src="{{ asset('img/logo/logo1.png') }}" alt="TaskFlow Logo" class="w-10 h-10">
                <h1 class="text-[28px] font-bold text-gray-900">TaskFlow</h1>
            </div>
        </div>

        <!-- menu -->
        <nav class="space-y-2">
            <!-- Dashboard -->
            <a 
                href="{{ route('dashboard') }}" 
                class="flex items-center gap-3 px-5 py-4 rounded-xl font-semibold transition
                    {{ request()->routeIs('dashboard') 
                        ? 'bg-blue-50 text-blue-600' 
                        : 'text-gray-500 hover:bg-gray-50 hover:text-blue-600' 
                    }}"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <path fill="none" stroke="currentColor" stroke-width="2" d="M9 15v8H1v-8zm14 0v8h-8v-8zM9 1v8H1V1zm14 0v8h-8V1z" />
                </svg>
                <span>Dashboard</span>
            </a>
            <!-- project -->
            <a 
                href="{{ route('projects.index') }}" 
                class="flex items-center gap-3 px-5 py-4 rounded-xl font-semibold transition
                    {{ request()->routeIs('projects.*') 
                        ? 'bg-blue-50 text-blue-600' 
                        : 'text-gray-500 hover:bg-gray-50 hover:text-blue-600' 
                    }}"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5" viewBox="0 0 24 24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <g fill="none" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" d="M18 10h-5" />
                        <path d="M2 6.95c0-.883 0-1.324.07-1.692A4 4 0 0 1 5.257 2.07C5.626 2 6.068 2 6.95 2c.386 0 .58 0 .766.017a4 4 0 0 1 2.18.904c.144.119.28.255.554.529L11 4c.816.816 1.224 1.224 1.712 1.495a4 4 0 0 0 .848.352C14.098 6 14.675 6 15.828 6h.374c2.632 0 3.949 0 4.804.77q.119.105.224.224c.77.855.77 2.172.77 4.804V14c0 3.771 0 5.657-1.172 6.828S17.771 22 14 22h-4c-3.771 0-5.657 0-6.828-1.172S2 17.771 2 14z" />
                    </g>
                </svg>
                <span>Projects</span>
            </a>
            <!-- task -->
            <a 
                href="{{ route('tasks.index') }}" 
                class="flex items-center gap-3 px-5 py-4 rounded-xl font-semibold transition
                    {{ request()->routeIs('tasks.*') 
                        ? 'bg-blue-50 text-blue-600' 
                        : 'text-gray-500 hover:bg-gray-50 hover:text-blue-600' 
                    }}"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <path fill="currentColor" d="M20 3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2M4 19V5h16v14z" />
                    <path fill="currentColor" d="M13 8h5v2h-5zm-5 .59L6.96 7.54L5.54 8.96L8 11.41l3.46-3.45l-1.42-1.42zM13 14h5v2h-5zm-5 .59l-1.04-1.05l-1.42 1.42L8 17.41l3.46-3.45l-1.42-1.42z" />
                </svg>
                <span>Tasks</span>
            </a>

            <!-- Quick Access -->
            @auth
            <div class="group px-0">
                <div
                    class="flex items-center justify-between gap-3 px-5 py-4 rounded-xl font-semibold text-gray-500 hover:bg-gray-50 hover:text-blue-600 transition cursor-pointer"
                >
                    <div class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M13 2L3 14h7l-1 8l10-12h-7z"/>
                        </svg>

                        <span>Quick Access</span>
                    </div>

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 transition group-hover:rotate-180" viewBox="0 0 24 24">
                        <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                    </svg>
                </div>

                <!-- hover menu -->
                <div class="max-h-0 overflow-hidden opacity-0 group-hover:max-h-40 group-hover:opacity-100 transition-all duration-300">
                    <div class="ml-5 mt-2 space-y-2 border-l border-gray-100 pl-4">
                        @php
                            $quickAccessAddTaskUrl = route('tasks.index', ['open' => 'add']);

                            if (request()->routeIs('projects.show') && request()->route('project')) {
                                $quickAccessAddTaskUrl = route('projects.show', request()->route('project')) . '?open=add';
                            }
                        @endphp
                        <a 
                            href="{{ $quickAccessAddTaskUrl }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl text-[14px] font-semibold text-gray-500 hover:bg-blue-50 hover:text-blue-600 transition"
                        >
                            <span class="w-8 h-8 rounded-lg bg-blue-50 text-gray-700 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H5V5h14v8h2V5c0-1.1-.9-2-2-2M7 7h10v2H7zm0 4h7v2H7zm0 4h5v2H7zm11 1v-3h-2v3h-3v2h3v3h2v-3h3v-2z"/>
                                </svg>
                            </span>

                            <span>Add Task</span>
                        </a>

                        <a 
                            href="{{ route('projects.index', ['open' => 'add']) }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl text-[14px] font-semibold text-gray-500 hover:bg-blue-50 hover:text-blue-600 transition"
                        >
                            <span class="w-8 h-8 rounded-lg bg-blue-50 text-gray-700 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M10 4H2v16h20V6H12zm0 2l2 2h8v10H4V6zm6 3v3h-3v2h3v3h2v-3h3v-2h-3V9z"/>
                                </svg>
                            </span>

                            <span>Add Project</span>
                        </a>
                    </div>
                </div>
            </div>
        @endauth
        
            <!-- calender -->
            <a href="#" class="flex items-center gap-3 px-5 py-4 rounded-xl text-gray-500 hover:bg-gray-50 hover:text-blue-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <path fill="currentColor" d="M19 4h-2V3a1 1 0 0 0-2 0v1H9V3a1 1 0 0 0-2 0v1H5a3 3 0 0 0-3 3v12a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3m1 15a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-7h16Zm0-9H4V7a1 1 0 0 1 1-1h2v1a1 1 0 0 0 2 0V6h6v1a1 1 0 0 0 2 0V6h2a1 1 0 0 1 1 1Z" />
                </svg>
                <span>Calendar</span>
            </a>
        </nav>
    
        <div class="border-t border-gray-200 my-4"></div>

        <nav class="space-y-2">
            <!-- Profile -->
            <a href="#" class="flex items-center gap-3 px-5 py-4 rounded-xl text-gray-500 hover:bg-gray-50 hover:text-blue-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <g fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linejoin="round" d="M4 18a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2Z" />
                        <circle cx="12" cy="7" r="3" />
                    </g>
                </svg>
                <span>Profile</span>
            </a>
            <!-- Settings -->
            <a href="#" class="flex items-center gap-3 px-5 py-4 rounded-xl text-gray-500 hover:bg-gray-50 hover:text-blue-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <path fill="currentColor" d="M19.9 12.66a1 1 0 0 1 0-1.32l1.28-1.44a1 1 0 0 0 .12-1.17l-2-3.46a1 1 0 0 0-1.07-.48l-1.88.38a1 1 0 0 1-1.15-.66l-.61-1.83a1 1 0 0 0-.95-.68h-4a1 1 0 0 0-1 .68l-.56 1.83a1 1 0 0 1-1.15.66L5 4.79a1 1 0 0 0-1 .48L2 8.73a1 1 0 0 0 .1 1.17l1.27 1.44a1 1 0 0 1 0 1.32L2.1 14.1a1 1 0 0 0-.1 1.17l2 3.46a1 1 0 0 0 1.07.48l1.88-.38a1 1 0 0 1 1.15.66l.61 1.83a1 1 0 0 0 1 .68h4a1 1 0 0 0 .95-.68l.61-1.83a1 1 0 0 1 1.15-.66l1.88.38a1 1 0 0 0 1.07-.48l2-3.46a1 1 0 0 0-.12-1.17ZM18.41 14l.8.9l-1.28 2.22l-1.18-.24a3 3 0 0 0-3.45 2L12.92 20h-2.56L10 18.86a3 3 0 0 0-3.45-2l-1.18.24l-1.3-2.21l.8-.9a3 3 0 0 0 0-4l-.8-.9l1.28-2.2l1.18.24a3 3 0 0 0 3.45-2L10.36 4h2.56l.38 1.14a3 3 0 0 0 3.45 2l1.18-.24l1.28 2.22l-.8.9a3 3 0 0 0 0 3.98m-6.77-6a4 4 0 1 0 4 4a4 4 0 0 0-4-4m0 6a2 2 0 1 1 2-2a2 2 0 0 1-2 2" />
                </svg>
                <span>Settings</span>
            </a>
        </nav>
    </div>
    <div class="border-t border-gray-200 my-4"></div>

    <!-- upgrade box -->
    <div class="mt-auto bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
        <div class="w-10 h-10 bg-blue-50 text-blue-500 rounded-xl flex items-center justify-center mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                <path fill="currentColor" d="m5 16l-2-9l5 4l4-7l4 7l5-4l-2 9zm0 3v-2h14v2z"/>
            </svg>
        </div>

        <h3 class="text-[16px] font-semibold text-blue-600 mb-2">Upgrade to Pro</h3>

        <p class="text-[14px] text-gray-500 leading-relaxed mb-4">
            Unlock advanced features and boost your productivity.
        </p>

        <button class="w-full h-11 border border-gray-200 rounded-lg text-blue-600 font-semibold hover:bg-blue-50">
            Upgrade Now
        </button>
    </div>
</aside>
