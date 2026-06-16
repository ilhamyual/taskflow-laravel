<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Reset Password</title>
    <meta name="description" content="TaskFlow is a personal productivity tracker for managing daily tasks, projects, and learning goals.">
    <meta name="author" content="Muhammad Ilham Yual Maulana">
    <link rel="icon" href="{{ asset('img/logo/logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body style="font-family: 'Inter', sans-serif;">
    <div class="min-h-screen flex flex-col md:flex-row">

        <!-- form reset password -->
        <div class="w-full md:w-[40%] flex items-center justify-center px-10 py-20 bg-white">
            <div class="w-full h-full flex items-center justify-center flex-col bg-white rounded-2xl p-8 shadow-[0_0_40px_rgba(0,0,0,0.12)]">

                <div class="w-full flex items-center justify-start gap-3 mb-8">
                    <img src="{{ asset('img/logo/logo1.png') }}" alt="TaskFlow Logo" class="h-10 w-10">
                    <h1 class="text-[28px] font-bold text-gray-900">TaskFlow</h1>
                </div>

                <div class="w-full flex flex-col items-start justify-start text-left mb-8">
                    <h1 class="text-[40px] font-bold text-gray-900 leading-tight">Create New Password</h1>
                    <p class="text-[16px] text-gray-500 leading-relaxed mt-2">
                        Enter your new password below to regain access to your TaskFlow account.
                    </p>
                </div>

                <form method="POST" action="{{ route('password.update') }}" class="w-full">
                @csrf
                    @if ($errors->any())
                        <div class="w-full bg-red-100 border border-red-300 text-red-700 text-[14px] p-3 rounded-lg mb-4">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- hidden untuk backend Laravel nanti -->
                    <input type="hidden" name="token" value="{{ request('token') }}">
                    <input type="hidden" name="email" value="{{ request('email') }}">

                    <!-- new password -->
                    <div class="w-full">
                        <label class="text-[14px] font-medium text-gray-700">
                            New Password
                        </label>

                        <div class="relative mt-2">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                    <path d="M0 0h24v24H0z" fill="none" />
                                    <path fill="currentColor" d="M6 22q-.825 0-1.412-.587T4 20V10q0-.825.588-1.412T6 8h1V6q0-2.075 1.463-3.537T12 1t3.538 1.463T17 6v2h1q.825 0 1.413.588T20 10v10q0 .825-.587 1.413T18 22zm0-2h12V10H6zm3-12h6V6q0-1.25-.875-2.125T12 3t-2.125.875T9 6z" />
                                </svg>
                            </span>

                            <input 
                                type="password"
                                name="password"
                                id="password"
                                autocomplete="new-password"
                                placeholder="Enter new password"
                                onkeydown="goToConfirmPassword(event)"
                                class="text-[15px] w-full border border-gray-300 rounded-xl py-3 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            >
                            <button 
                                type="button"
                                onclick="togglePassword()"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-500"
                            >
                                <span id="eyeIcon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                        <path d="M0 0h24v24H0z" fill="none" />
                                        <g fill="currentColor" fill-rule="evenodd" clip-rule="evenodd">
                                            <path d="M12 8.25a3.75 3.75 0 1 0 0 7.5a3.75 3.75 0 0 0 0-7.5M9.75 12a2.25 2.25 0 1 1 4.5 0a2.25 2.25 0 0 1-4.5 0" />
                                            <path d="M12 3.25c-4.514 0-7.555 2.704-9.32 4.997l-.031.041c-.4.519-.767.996-1.016 1.56c-.267.605-.383 1.264-.383 2.152s.116 1.547.383 2.152c.25.564.617 1.042 1.016 1.56l.032.041C4.445 18.046 7.486 20.75 12 20.75s7.555-2.704 9.32-4.997l.031-.041c.4-.518.767-.996 1.016-1.56c.267-.605.383-1.264.383-2.152s-.116-1.547-.383-2.152c-.25-.564-.617-1.041-1.016-1.56l-.032-.041C19.555 5.954 16.514 3.25 12 3.25M3.87 9.162C5.498 7.045 8.15 4.75 12 4.75s6.501 2.295 8.13 4.412c.44.57.696.91.865 1.292c.158.358.255.795.255 1.546s-.097 1.188-.255 1.546c-.169.382-.426.722-.864 1.292C18.5 16.955 15.85 19.25 12 19.25s-6.501-2.295-8.13-4.412c-.44-.57-.696-.91-.865-1.292c-.158-.358-.255-.795-.255-1.546s.097-1.188.255-1.546c.169-.382.426-.722.864-1.292" />
                                        </g>
                                    </svg>
                                </span>
                            </button>
                        </div>
                    </div>

                    <!-- confirm password -->
                    <div class="w-full mt-6">
                        <label class="text-[14px] font-medium text-gray-700">
                            Confirm Password
                        </label>

                        <div class="relative mt-2">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                    <path d="M0 0h24v24H0z" fill="none" />
                                    <path fill="currentColor" d="M6 22q-.825 0-1.412-.587T4 20V10q0-.825.588-1.412T6 8h1V6q0-2.075 1.463-3.537T12 1t3.538 1.463T17 6v2h1q.825 0 1.413.588T20 10v10q0 .825-.587 1.413T18 22zm0-2h12V10H6zm3-12h6V6q0-1.25-.875-2.125T12 3t-2.125.875T9 6z" />
                                </svg>
                            </span>

                            <input 
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                autocomplete="new-password"
                                placeholder="Confirm new password"
                                class="text-[15px] w-full border border-gray-300 rounded-xl py-3 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            >
                            <button 
                                type="button"
                                onclick="toggleConfirmpassword()"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-500">
                                <span id="eyeIconconfim">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                        <path d="M0 0h24v24H0z" fill="none" />
                                        <g fill="currentColor" fill-rule="evenodd" clip-rule="evenodd">
                                            <path d="M12 8.25a3.75 3.75 0 1 0 0 7.5a3.75 3.75 0 0 0 0-7.5M9.75 12a2.25 2.25 0 1 1 4.5 0a2.25 2.25 0 0 1-4.5 0" />
                                            <path d="M12 3.25c-4.514 0-7.555 2.704-9.32 4.997l-.031.041c-.4.519-.767.996-1.016 1.56c-.267.605-.383 1.264-.383 2.152s.116 1.547.383 2.152c.25.564.617 1.042 1.016 1.56l.032.041C4.445 18.046 7.486 20.75 12 20.75s7.555-2.704 9.32-4.997l.031-.041c.4-.518.767-.996 1.016-1.56c.267-.605.383-1.264.383-2.152s-.116-1.547-.383-2.152c-.25-.564-.617-1.041-1.016-1.56l-.032-.041C19.555 5.954 16.514 3.25 12 3.25M3.87 9.162C5.498 7.045 8.15 4.75 12 4.75s6.501 2.295 8.13 4.412c.44.57.696.91.865 1.292c.158.358.255.795.255 1.546s-.097 1.188-.255 1.546c-.169.382-.426.722-.864 1.292C18.5 16.955 15.85 19.25 12 19.25s-6.501-2.295-8.13-4.412c-.44-.57-.696-.91-.865-1.292c-.158-.358-.255-.795-.255-1.546s.097-1.188.255-1.546c.169-.382.426-.722.864-1.292" />
                                        </g>
                                    </svg>
                                </span>
                            </button>
                        </div>
                    </div>

                    <div class="w-full mt-6">
                        <button type="submit" class="w-full h-12 bg-blue-500 text-[16px] font-semibold text-white rounded-lg hover:bg-blue-600 transition">
                            Reset Password
                        </button>
                    </div>
                </form>

                <div class="w-full flex items-center justify-center mt-8">
                    <a href="{{ route('login') }}" class="text-[15px] text-blue-500 font-medium hover:text-blue-600">
                        ← Back to Login
                    </a>
                </div>

            </div>
        </div>

        <!-- image -->
        <div class="w-full md:w-[60%] flex flex-col items-center justify-center text-center relative overflow-hidden bg-[#fbfbfe]">
            <div class="absolute -bottom-40 -right-40 w-[800px] h-[800px] rounded-full bg-[#f4f8fe] z-0"></div>

            <img
                src="{{ asset('img/decoration/titik1.png') }}"
                class="absolute top-[100px] -left-10 w-[300px] opacity-100 z-0"
            >

            <div class="relative z-10">
                <img src="{{ asset('img/auth/bg_forgetpass.png') }}" alt="Reset Password Illustration" class="w-[650px]">
            </div>

            <h1 class="text-[34px] font-bold text-gray-900 leading-tight z-10 mt-8">
                Set a stronger password.
            </h1>

            <p class="text-[18px] text-gray-500 mt-3 z-10">
                Keep your workspace safe and continue your productivity journey.
            </p>
        </div>

    </div>

<script>
    function goToConfirmPassword(event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            document.getElementById('password_confirmation').focus();
        }
    }
</script>
</body>
</html>