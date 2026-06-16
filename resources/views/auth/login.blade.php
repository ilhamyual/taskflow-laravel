<!DOCTYPE html>
<!-- lang en itu Memberitahu browser bahwa bahasa utama halaman adalah English. \
en = English
id = Indonesia
ja = Jepang-->
<html lang="en"> 
    <head>
        <!-- charset="UTF-8" lSupaya browser bisa menampilkan karakter dengan benar.. -->
        <meta charset="UTF-8">
        <!-- cvoewport Membuat website responsive di HP. -->
        <!-- content="width=device-width, initial-scale=1.0" Lebar website mengikuti lebar layar perangkat -->
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>TaskFlow - Sign In</title>
        <!-- Deskripsi halaman untuk SEO -->
        <meta name="description" content="TaskFlow is a personal productivity tracker for managing daily tasks, projects, and learning goals.">
        <!-- Nama pembuat project -->
        <meta name="author" content="Muhammad Ilham Yual Maulana">
        <!-- Icon kecil di tab browser -->
        <link rel="icon" href="{{ asset('img/logo/logo.png') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    </head>
    <body style="font-family: 'Inter', sans-serif;">
        <!-- Icon kecil di tab browser 
        flex-col        = default HP: atas bawah
        md:flex-row     = kalau layar medium ke atas: kiri kanan
        -->
        <div class="min-h-screen flex flex-col md:flex-row">
            <!-- box login -->
            <div class="w-full md:w-[40%] flex items-center justify-center px-10 py-20 bg-white">
                <div class="w-full h-full flex items-center justify-center flex-col bg-white rounded-2xl p-8 shadow-[0_0_40px_rgba(0,0,0,0.12)]">
                    <div class="w-full flex items-center justify-start gap-3 m-4">
                        <img src="{{ asset('img/logo/logo1.png') }}" alt="logo login" class="h-10 w-10">
                        <h1 class="text-[28px] font-bold text-gray-900">TaskFlow</h1>
                    </div>
                    <div class="w-full flex flex-col items-start justify-start text-left mb-6">
                        <h1 class="text-[40px] font-bold text-gray-900 leading-tight">Welcome Back</h1>
                        <p class="text-[16px] text-gray-500 leading-relaxed">
                            Sign in to manage your tasks and projects
                        </p>
                    </div>

                    <form method="POST" action="{{ route('login.store') }}" class="w-full">
                    @csrf
                        @if (session('status'))
                            <div class="w-full bg-green-100 border border-green-300 text-green-700 text-[14px] p-3 rounded-lg mb-4">
                                {{ session('status') }}
                            </div>
                        @endif
                        @if ($errors->any())
                            <div class="w-full bg-red-100 border border-red-300 text-red-700 text-[14px] p-3 rounded-lg mb-4">
                                {{ $errors->first() }}
                            </div>
                        @endif
                        
                        
                        <!-- EMAIL -->
                        <div class="w-full">
                            <label class="text-[14px] font-medium text-gray-700">
                                Email address
                            </label>
                            <div class="relative mt-2">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                                        <path d="M0 0h24v24H0z" fill="none" />
                                        <path fill="currentColor" d="M20 18h-2V9.25L12 13L6 9.25V18H4V6h1.2l6.8 4.25L18.8 6H20m0-2H4c-1.11 0-2 .89-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2" />
                                    </svg>
                                </span>
                                <input 
                                    type="email"
                                    name="email"
                                    id="email"
                                    autocomplete="email"
                                    placeholder="Enter your email"
                                    class="text-[15px] w-full border border-gray-300 rounded-xl py-3 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                >
                            </div>
                        </div>
                        <!-- PASSWORD -->
                        <div class="w-full mt-6">
                            <label class="text-[14px] font-medium text-gray-700">
                                Password
                            </label>

                            <div class="relative mt-2 ">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24"> <path d="M0 0h24v24H0z" fill="none" /> <path fill="currentColor" d="M6 22q-.825 0-1.412-.587T4 20V10q0-.825.588-1.412T6 8h1V6q0-2.075 1.463-3.537T12 1t3.538 1.463T17 6v2h1q.825 0 1.413.588T20 10v10q0 .825-.587 1.413T18 22zm0-2h12V10H6zm7.413-3.588Q14 15.826 14 15t-.587-1.412T12 13t-1.412.588T10 15t.588 1.413T12 17t1.413-.587M9 8h6V6q0-1.25-.875-2.125T12 3t-2.125.875T9 6zM6 20V10z" /> </svg>
                                </span>
                                <input 
                                    type="password"
                                    name="password"
                                    id="password"
                                    autocomplete="current-password"
                                    placeholder="Enter your Password"
                                    class="text-[15px] w-full border border-gray-300 rounded-xl py-3 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-blue-500"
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
                        <!-- remember me -->
                        <div class="w-full flex items-center justify-between mb-6 mt-2">
                            <div class="flex items-center gap-2">
                                <input
                                    type="checkbox"
                                    name="remember"
                                    id="remember"
                                    class="w-4 h-4 accent-[#3B82F6] border-gray-300 rounded"
                                >
                                <label for="remember" class="text-[14px] text-gray-600">
                                    Remember me
                                </label>
                            </div>
                            <a href="{{ route('password.request') }}" class="text-[14px] font-medium text-blue-500 hover:text-blue-600 transition">
                                Forget password?
                            </a>
                        </div>
                        <button type="submit" class="w-full h-12 bg-blue-500 text-[16px] font-semibold text-white rounded-lg hover:bg-blue-600 transition">
                            Sign In
                        </button>
                    </form>

                    <p class="text-[12px] my-6 flex items-center text-gray-500">or</p>
                    <!-- login google -->
                    <button type="submit" class="flex items-center justify-center gap-2 w-full h-10 rounded-md round border border-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" class="h-5 w-5" viewBox="0 0 48 48">
                            <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"></path><path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"></path><path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"></path><path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"></path>
                        </svg>
                        <p class="text-[15px] font-medium">Continue with Google</p>
                    </button>
                    <div class="w-full flex items-center justify-center mt-4 gap-1">
                        <p class="text-sm text-gray-500">Don't have an account?</p>
                        <a href="{{ route('register') }}" class="text-sm text-blue-500">Create an account</a>
                    </div>
                </div>
            </div>

            <!-- image -->
            <div class="w-full md:w-[60%] flex flex-col items-center justify-center text-center relative overflow-hidden bg-[#fbfbfe]">
                <!-- tambah relatif biar bisa pakai fitur img numbuk liat contoh img bawah -->
                <div class="absolute -bottom-40 -right-40 w-[800px] h-[800px] rounded-full bg-[#f4f8fe] z-0"></div>
                <img
                    src="{{ asset('img/decoration/pot.png') }}"
                    class="absolute bottom-0 -right-10 w-40 opacity-80 z-0"
                >
                <!-- w-40 = 160px -->
                <img
                    src="{{ asset('img/decoration/titik1.png') }}"
                    class="absolute top-[100px] -left-10 w-[300px] opacity-100 z-0"
                >
                
                <h1 class="text-[38px] font-bold text-gray-900 leading-tight z-10">
                    Stay Organized, Track Progress,
                </h1>
                <h1 class="text-[38px] font-bold text-gray-900 leading-tight z-10">
                    and <span class="text-blue-500">reach your goals</span>
                </h1>
                <div class="pt-10 z-10">
                    <img src="{{ asset('img/auth/bg_login.png') }}" alt="images login">
                </div>
            </div>
        </div>
        <script>
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');

            emailInput.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    passwordInput.focus();
                }
            });
        </script>
    </body>
</html>
