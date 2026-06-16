<div id="topbar" class="sticky top-0 z-50 -mx-6 md:-mx-10 mb-8 bg-[#f8fafc]/95 backdrop-blur-md border-b border-transparent transition-all duration-200">
    <div class="flex items-center justify-between gap-4 px-6 md:px-10 py-4">
        <div class="flex items-center gap-4 w-full">
            <!-- tombol hide/show sidebar -->
            <button
                type="button"
                id="sidebarToggle"
                class="hidden md:flex w-12 h-12 items-center justify-center bg-white border border-gray-200 rounded-xl text-gray-500 hover:text-blue-600 hover:border-blue-300 hover:bg-blue-50 transition duration-200"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M4 6.75A.75.75 0 0 1 4.75 6h14.5a.75.75 0 0 1 0 1.5H4.75A.75.75 0 0 1 4 6.75m0 5A.75.75 0 0 1 4.75 11h14.5a.75.75 0 0 1 0 1.5H4.75A.75.75 0 0 1 4 11.75m0 5A.75.75 0 0 1 4.75 16h14.5a.75.75 0 0 1 0 1.5H4.75A.75.75 0 0 1 4 16.75"/>
                </svg>
            </button>

            <!-- search -->
            <div class="relative w-full max-w-[520px]">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24">
                        <path d="M0 0h24v24H0z" fill="none" />
                        <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m17 17l4 4M3 11a8 8 0 1 0 16 0a8 8 0 0 0-16 0" />
                    </svg>
                </span>
                <input
                    type="text"
                    placeholder="Search tasks, projects..."
                    class="w-full h-14 bg-white border border-gray-200 rounded-xl pl-12 pr-4 text-[15px] text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>
        </div>

        <!-- user area -->
        <div class="hidden md:flex items-center gap-6">
            <div class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1">
                        <path stroke-dasharray="4" d="M12 3v2">
                            <animate fill="freeze" attributeName="stroke-dashoffset" dur="0.2s" values="4;0" />
                        </path>
                        <path stroke-dasharray="30" stroke-dashoffset="30" d="M12 5c-3.31 0 -6 2.69 -6 6l0 6c-1 0 -2 1 -2 2h8M12 5c3.31 0 6 2.69 6 6l0 6c1 0 2 1 2 2h-8">
                            <animate fill="freeze" attributeName="stroke-dashoffset" begin="0.2s" dur="0.4s" to="0" />
                        </path>
                        <path stroke-dasharray="10" stroke-dashoffset="10" d="M10 20c0 1.1 0.9 2 2 2c1.1 0 2 -0.9 2 -2">
                            <animate fill="freeze" attributeName="stroke-dashoffset" begin="0.7s" dur="0.2s" to="0" />
                        </path>
                    </g>
                </svg>
                <span class="absolute -top-2 -right-2 w-5 h-5 bg-blue-500 text-white text-[11px] rounded-full flex items-center justify-center">
                    3
                </span>
            </div>

            @if (Auth::check())
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <div>
                        <p class="max-w-[100px] truncate text-[15px] font-semibold text-gray-800" title="{{ Auth::user()->name }}">
                            {{ Auth::user()->name }}
                        </p>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-[13px] text-red-500 hover:text-red-600">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="text-[14px] border-2 border-blue-500 px-7 py-2.5 rounded-xl font-semibold text-blue-500 hover:-translate-y-0.5">
                        Login
                    </a>

                    <a href="{{ route('register') }}" class="bg-blue-500 text-white px-5 py-3 rounded-xl text-[14px] font-semibold hover:bg-blue-600 hover:-translate-y-0.5">
                        Register
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>