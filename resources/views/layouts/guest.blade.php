<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pelanggaran Sekolah')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased">
    <div class="flex min-h-screen flex-col">

        {{-- Karena kita ingin navbar muncul di semua halaman kecuali halaman login Kalau tanpa !:
        Justru navbar hanya muncul ketika pengguna membuka halaman login. --}}
        @if (!request()->routeIs('login') && !request()->routeIs('register'))
            <header class="border-b border-slate-200 bg-white">
                <div class="mx-auto flex w-full max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                    <a href="{{ route('home') }}" class="text-base font-semibold tracking-tight text-blue-800 sm:text-lg">
                        Pelanggaran Sekolah
                    </a>
                    <a href="{{ route('home') }}"
                        class="text-sm font-medium text-slate-600 transition hover:text-blue-800">
                        Kembali ke beranda
                    </a>
                </div>
            </header>
        @endif

        <main
            class="{{ request()->routeIs('login') || request()->routeIs('register')
                ? 'm-0 min-h-screen w-full p-0'
                : 'flex flex-1 items-center justify-center px-4 py-8 sm:px-6 sm:py-12' }}">

            @if (request()->routeIs('login') || request()->routeIs('register'))
                @yield('content')
            @else
                <div class="w-full max-w-md sm:max-w-lg">
                    @if (session('status'))
                        <div class="ui-alert mb-4 border-blue-200 bg-blue-50 text-blue-900" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    @yield('content')
                </div>
            @endif

        </main>

        @if (!request()->routeIs('login') && !request()->routeIs('register'))
            <footer class="px-4 py-5 text-center text-xs text-slate-500">
                Platform Pelaporan Pelanggaran Sekolah
            </footer>
        @endif
    </div>
</body>

</html>
