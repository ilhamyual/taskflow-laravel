<!DOCTYPE html>
<html lang="en">
<head>
    <!-- charset="UTF-8" Supaya browser bisa menampilkan karakter dengan benar. -->
    <meta charset="UTF-8">

    <!-- viewport Membuat website responsive di HP. -->
    <!-- content="width=device-width, initial-scale=1.0" Lebar website mengikuti lebar layar perangkat -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TaskFlow - Dashboard</title>

    <!-- Deskripsi halaman untuk SEO -->
    <meta name="description" content="TaskFlow is a personal productivity tracker for managing daily tasks, projects, and learning goals.">

    <!-- Nama pembuat project -->
    <meta name="author" content="Muhammad Ilham Yual Maulana">

    <!-- Icon kecil di tab browser -->
    <link rel="icon" href="{{ asset('img/logo/logo.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<!-- overflow-hidden membuat body tidak jadi tempat scroll utama. -->
<body class="bg-[#f8fafc] overflow-hidden" style="font-family: 'Inter', sans-serif;">

    <div class="h-screen flex overflow-hidden">

        @include('components.sidebar')

        <!-- main content -->
        <main id="mainContent" class="flex-1 h-screen overflow-y-auto flex flex-col [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">>
            
            @include('components.topbar')

            <div class="flex-1 px-4 md:px-5 xl:px-6">
                {{ $slot }}
            </div>

            @include('components.footer')

        </main>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const topbar = document.getElementById('topbar');
        const mainContent = document.getElementById('mainContent');

        let sidebarVisible = true;

        sidebarToggle.addEventListener('click', function () {
            sidebarVisible = !sidebarVisible;

            if (sidebarVisible) {
                sidebar.style.display = 'flex';
            } else {
                sidebar.style.display = 'none';
            }
        });

        mainContent.addEventListener('scroll', function () {
            if (mainContent.scrollTop > 10) {
                topbar.classList.add(
                    'shadow-[0_6px_8px_-6px_rgba(15,23,42,0.25)]',
                    'border-gray-200/70'
                );

                topbar.classList.remove('border-transparent');
            } else {
                topbar.classList.remove(
                    'shadow-[0_6px_8px_-6px_rgba(15,23,42,0.25)]',
                    'border-gray-200/70'
                );

                topbar.classList.add('border-transparent');
            }
        });
    </script>
</body>
</html>