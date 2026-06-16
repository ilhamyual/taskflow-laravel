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
        <title>TaskFlow - Forget Password</title>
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
        <div class="flex flex-col md:flex-row">
            <!-- box login -->
            <div class="w-full md:w-[40%] flex items-center justify-center px-10 py-20 bg-white">
                <div class="w-full h-full flex items-center justify-center flex-col bg-white rounded-2xl p-8 shadow-[0_0_40px_rgba(0,0,0,0.12)]">

                    <div class="w-full flex items-center justify-start gap-3 mb-8">
                        <img src="{{ asset('img/logo/logo1.png') }}" alt="TaskFlow Logo" class="h-10 w-10">
                        <h1 class="text-[28px] font-bold text-gray-900">TaskFlow</h1>
                    </div>

                    <form method="POST" action="{{ route('password.email') }}">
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
                        <div class="w-full flex flex-col items-start justify-start text-left mb-8">
                            <h1 class="text-[40px] font-bold text-gray-900 leading-tight">Reset Your Password</h1>
                            <p class="text-[16px] text-gray-500 leading-relaxed mt-2">
                                Enter your email address and we will send you a link to reset your password.
                            </p>
                        </div>

                        <div class="w-full">
                            <label class="text-[14px] font-medium text-gray-700">
                                Email Address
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
                                    class="text-[15px] w-full border border-gray-300 rounded-xl py-3 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                >
                            </div>
                        </div>

                        <div class="w-full mt-6">
                            <button  type="submit" class="w-full h-12    bg-blue-500 text-[16px] font-semibold text-white rounded-lg hover:bg-blue-600 transition">
                                Send Reset Link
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
                    src="{{ asset('img/small/titik1.png') }}"
                    class="absolute top-[100px] -left-10 w-[300px] opacity-100 z-0"
                >

                <div class="relative z-10">
                    <img src="{{ asset('img/auth/bg_forgetpass.png') }}" alt="Reset Password Illustration" class="w-[650px]">
                </div>

                <h1 class="text-[34px] font-bold text-gray-900 leading-tight z-10 mt-8">
                    Your security is our priority.
                </h1>

                <p class="text-[18px] text-gray-500 mt-3 z-10">
                    Quickly recover access to your workspace.
                </p>
            </div>  
        </div>
    </body>
</html>
