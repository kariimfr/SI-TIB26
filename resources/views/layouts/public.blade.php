<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pelanggaran Sekolah')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
    <div class="flex min-h-screen flex-col">
        <header class="fixed inset-x-0 top-0 z-30 border-b border-slate-200 bg-white/60 shadow-sm backdrop-blur">
            <div class="mx-auto flex w-full max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">

                <a href="{{ route('home') }}" class="flex h-9 items-center gap-4">
                    <img src="{{ asset('images/est.jpg') }}" alt="Logo SI-TIB"
                        class="h-10 w-10 scale-150 rounded-full object-cover">

                    <span class="text-xl font-bold">
                        SI-TIB
                    </span>
                </a>

                @php($sectionHref = fn(string $id): string => request()->routeIs('home') ? "#{$id}" : route('home') . "#{$id}")
                <nav class="hidden items-center gap-6 md:flex" aria-label="Navigasi bagian">
                    <a href="{{ $sectionHref('alur-pelaporan') }}"
                        class="text-sm font-medium text-slate-700 transition hover:text-emerald-800">Alur Pelaporan</a>
                    <a href="{{ $sectionHref('layanan') }}"
                        class="text-sm font-medium text-slate-700 transition hover:text-emerald-800">Layanan</a>
                    <a href="{{ $sectionHref('tata-tertib') }}"
                        class="text-sm font-medium text-slate-700 transition hover:text-emerald-800">Tata Tertib</a>
                </nav>

                <div class="flex shrink-0 items-center gap-2">
                    @guest
                        <a href="{{ route('login') }}"
                            class="rounded-xl border border-emerald-200 bg-white px-3 py-2 text-sm font-semibold text-emerald-700 transition hover:border-emerald-300 hover:bg-emerald-50 sm:px-4">
                            Masuk
                        </a>

                        <a href="{{ route('register') }}"
                            class="rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-3 py-2 text-sm font-semibold text-white shadow-md shadow-emerald-200/60 transition hover:-translate-y-0.5 hover:from-emerald-700 hover:to-teal-700 hover:shadow-lg sm:px-4">
                            Daftar
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="ui-btn-primary">Dashboard</a>

                    </div>
                    @endif
                </div>
            </header>


            <div class="h-16" aria-hidden="true"></div>

            <main class="flex-1">
                @yield('content')
            </main>

            <footer class="border-t border-slate-200 bg-white">
                <div class="mx-auto grid w-full max-w-6xl gap-5 px-4 py-8 sm:grid-cols-[1fr_auto] sm:px-6 lg:px-8">
                    <div>
                        <p class="text-sm font-semibold text-emerald-800">Pelanggaran Sekolah</p>
                        <p class="mt-2 text-xs leading-5 text-slate-500">
                            Platform Pelaporan Pelanggaran Sekolah untuk pencatatan, verifikasi, dan pemantauan disiplin
                            siswa.
                        </p>
                    </div>
                    <div class="text-xs leading-5 text-slate-500 sm:text-right">
                        <p>Dikelola oleh pihak sekolah.</p>
                        <p>Data dan status laporan dikelola secara internal.</p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
