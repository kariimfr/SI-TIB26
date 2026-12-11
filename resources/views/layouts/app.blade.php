<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pelanggaran Sekolah')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.css">
    <script src="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.js" defer></script>
</head>

<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
    @php
        $penggunaLayout = Auth::user();
        $inisialPengguna = mb_strtoupper(
            collect(explode(' ', trim($penggunaLayout->nama)))
                ->filter()
                ->map(fn($bagian) => mb_substr($bagian, 0, 1))
                ->take(2)
                ->implode(''),
        );
        $peranPengguna = $penggunaLayout->hasRole('admin')
            ? 'Admin'
            : ($penggunaLayout->hasRole('guru')
                ? 'Guru'
                : ($penggunaLayout->hasRole('siswa')
                    ? 'Siswa'
                    : 'Menunggu persetujuan'));

        $buatLaporanAktif = request()->routeIs('pelanggaran.create');
        $riwayatAktif = request()->routeIs('pelanggaran.index') && request('scope') === 'saya';
        $daftarAktif = request()->routeIs('pelanggaran.index') && !$riwayatAktif;

        $kelasMenuAktif = 'border-white bg-emerald-700 text-white shadow-sm';
        $kelasMenuBiasa =
            'border-transparent text-emerald-100 hover:border-emerald-400 hover:bg-emerald-700/70 hover:text-white';
        $tabDasar =
            'inline-flex min-h-10 items-center border-b-2 px-1 text-sm font-medium transition focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-800';
        $tabAktif = 'border-emerald-800 font-semibold text-emerald-800';
        $tabBiasa = 'border-transparent text-slate-700 hover:text-emerald-800';
    @endphp

    <div class="flex min-h-screen flex-col">
        <div id="sidebar-overlay" class="fixed inset-0 z-40 hidden bg-slate-900/40 backdrop-blur-[1px] lg:hidden"></div>

        {{-- Menu geser untuk layar kecil. Id dan perilakunya tetap sama agar resources/js/app.js tidak perlu diubah. --}}
        {{-- <aside> Bagian samping halaman, biasanya untuk menu atau informasi tambahan. --}}
        <aside id="sidebar"
            class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-emerald-800 px-4 py-5 text-white transition-transform duration-200 lg:hidden">
            <div class="flex items-center justify-between gap-3 px-1">
                <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white/10 text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 3 5 6v5c0 4.4 3.1 8.4 7 9.5 3.9-1.1 7-5.1 7-9.5V6l-7-3Z" />
                        </svg>
                    </span>
                    <span class="truncate text-base font-semibold leading-tight tracking-tight sm:text-lg">SI-TIB</span>
                </a>
                <button id="sidebar-close" type="button"
                    class="rounded-lg p-2 text-emerald-100 transition hover:bg-emerald-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white lg:hidden"
                    aria-label="Tutup menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="mt-7 flex-1 space-y-1" aria-label="Navigasi utama">
                <a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif
                    class="flex min-h-11 items-center gap-3 rounded-lg border-l-2 px-3 text-sm font-medium transition {{ request()->routeIs('dashboard') ? $kelasMenuAktif : $kelasMenuBiasa }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 11 12 4l8 7v8a1 1 0 0 1-1 1h-5v-6h-4v6H5a1 1 0 0 1-1-1v-8Z" />
                    </svg>
                    Dashboard
                </a>
                @unless ($penggunaLayout->hasRole('admin'))
                    <a href="{{ route('pelanggaran.create') }}" @if ($buatLaporanAktif) aria-current="page" @endif
                        class="flex min-h-11 items-center gap-3 rounded-lg border-l-2 px-3 text-sm font-medium transition {{ $buatLaporanAktif ? $kelasMenuAktif : $kelasMenuBiasa }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                        </svg>
                        Buat Laporan
                    </a>
                @endunless
                @can('view_pelanggaran')
                    <a href="{{ route('pelanggaran.index') }}" @if ($daftarAktif) aria-current="page" @endif
                        class="flex min-h-11 items-center gap-3 rounded-lg border-l-2 px-3 text-sm font-medium transition {{ $daftarAktif ? $kelasMenuAktif : $kelasMenuBiasa }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10" />
                        </svg>
                        Daftar Laporan
                    </a>
                    <a href="{{ route('pelanggaran.index', ['scope' => 'saya']) }}"
                        @if ($riwayatAktif) aria-current="page" @endif
                        class="flex min-h-11 items-center gap-3 rounded-lg border-l-2 px-3 text-sm font-medium transition {{ $riwayatAktif ? $kelasMenuAktif : $kelasMenuBiasa }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM4 21a8 8 0 0 1 16 0" />
                        </svg>
                        Riwayat Siswa
                    </a>
                @endcan

                @can('manage_perkembangan_sikap')
                    <a href="{{ route('perkembangan-sikap.index') }}"
                        @if (request()->routeIs('perkembangan-sikap.')) aria-current="page" @endif
                        class="flex min-h-11 items-center gap-3 rounded-lg border-l-2 px-3 text-sm font-medium transition {{ request()->routeIs('perkembangan-sikap.*') ? $kelasMenuAktif : $kelasMenuBiasa }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M5 4h14v16H5z" />
                        </svg>
                        Perkembangan Sikap
                    </a>
                @endcan

                @canany(['view_pengguna', 'view_guru', 'view_siswa', 'view_jenis_pelanggaran', 'view_kelas'])
                    <div class="px-3 pt-5 text-xs font-semibold uppercase tracking-wider text-emerald-300">Master Data
                    </div>
                    @can('manage-master-data')
                        <a href="{{ route('admin.master.index', 'pengguna') }}"
                            @if (request()->routeIs('admin.master.')) aria-current="page" @endif
                            class="flex min-h-11 items-center gap-3 rounded-lg border-l-2 px-3 text-sm font-medium transition {{ request()->routeIs('admin.master.*') ? $kelasMenuAktif : $kelasMenuBiasa }}">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h10" />
                            </svg>
                            Kelola Master Dato
                        </a>
                    @endcan

                    @can('manage_perkembangan_sikap')
                        <a href="{{ route('perkembangan-sikap.index') }}"
                            class="block rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-800">
                            Perkembangan Sikap
                        </a>
                    @endcan

                @endcanany
            </nav>

            <a href="{{ route('profile.edit') }}"
                class="mt-6 flex items-center gap-3 rounded-lg bg-emerald-900/40 px-3 py-3">
                @if ($penggunaLayout->foto)
                    <img src="{{ asset('storage/' . $penggunaLayout->foto) }}" alt="{{ $penggunaLayout->nama }}"
                        class="h-9 w-9 shrink-0 rounded-full object-cover">
                @else
                    <span
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/10 text-xs font-semibold text-white">{{ $inisialPengguna }}</span>
                @endif
                <div class="min-w-0">
                    <p class="truncate text-sm font-medium text-white">{{ $penggunaLayout->nama }}</p>
                    <p class="truncate text-xs text-emerald-200">{{ $peranPengguna }}</p>
                </div>
            </a>
        </aside>

        {{-- Navbar atas disamakan dengan layout beranda/publik --}}
        <header class="fixed inset-x-0 top-0 z-30 border-b border-slate-200 bg-white/60 shadow-sm backdrop-blur">
            <div class="mx-auto flex w-full max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-2.5">
                    <button id="sidebar-toggle" type="button"
                        class="ui-btn-secondary shrink-0 rounded-lg px-2.5 py-2 lg:hidden" aria-controls="sidebar"
                        aria-expanded="false" aria-label="Buka menu">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <a href="{{ route('dashboard') }}" class="flex h-9 min-w-0 items-center gap-4">
                        <img src="{{ asset('images/est.jpg') }}" alt="Logo SI-TIB"
                            class="h-10 w-10 shrink-0 scale-150 rounded-full object-cover">
                        <span class="truncate text-xl font-bold text-slate-900">
                            SI-TIB
                        </span>
                    </a>
                </div>

                <nav class="hidden items-center gap-6 lg:flex" aria-label="Navigasi utama">
                    <a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif
                        class="{{ $tabDasar }} {{ request()->routeIs('dashboard') ? $tabAktif : $tabBiasa }}">Dashboard</a>

                    {{-- mengecek apakah Akun ini punya role admin?, jika iya, menu admin ditampilkan --}}
                    @if ($penggunaLayout->hasRole('admin'))
                        <a href="{{ route('pelanggaran.index') }}"
                            @if ($daftarAktif) aria-current="page" @endif
                            class="{{ $tabDasar }} {{ $daftarAktif ? $tabAktif : $tabBiasa }}">
                            Daftar Pelanggaran
                        </a>
                        <details id="aksi-cepat-dropdown" class="relative">
                            <summary
                                class="{{ $tabDasar }} {{ request()->routeIs('admin.master.*') || request()->routeIs('perkembangan-sikap.*') ? $tabAktif : $tabBiasa }} cursor-pointer list-none gap-2">
                                Aksi Cepat
                                <svg class="h-4 w-4 transition-transform group-open:rotate-180" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                </svg>
                            </summary>

                            <div
                                class="absolute right-0 top-full z-50 mt-2 w-56 rounded-xl border border-slate-200 bg-white p-2 shadow-xl">
                                {{-- @can Tampilkan bagian ini hanya jika pengguna punya izin --}}
                                @can('manage-master-data')
                                    <a href="{{ route('admin.master.index', 'pengguna') }}"
                                        class="block rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-800">
                                        Kelola Master Data
                                    </a>
                                    <a href="{{ route('admin.master.index', 'tata_tertib') }}"
                                        class="block rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-800">
                                        Tata Tertib
                                    </a>
                                    <a href="{{ route('admin.master.index', 'jenis_pelanggaran') }}"
                                        class="block rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-800">
                                        Jenis Pelanggaran
                                    </a>
                                    <a href="{{ route('perkembangan-sikap.index') }}"
                                        class="block rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-800">
                                        Perkembangan Sikap
                                    </a>
                                @endcan
                            </div>
                        </details>
                    @else
                        @can('view_pelanggaran')
                            <a href="{{ route('pelanggaran.create') }}"
                                @if ($buatLaporanAktif) aria-current="page" @endif
                                class="{{ $tabDasar }} {{ $buatLaporanAktif ? $tabAktif : $tabBiasa }}">
                                Buat Laporan
                            </a>

                            <a href="{{ route('pelanggaran.index') }}"
                                @if ($daftarAktif) aria-current="page" @endif
                                class="{{ $tabDasar }} {{ $daftarAktif ? $tabAktif : $tabBiasa }}">
                                Daftar Laporan
                            </a>

                            <a href="{{ route('pelanggaran.index', ['scope' => 'saya']) }}"
                                @if ($riwayatAktif) aria-current="page" @endif
                                class="{{ $tabDasar }} {{ $riwayatAktif ? $tabAktif : $tabBiasa }}">
                                {{ $penggunaLayout->hasRole('guru') ? 'Riwayat Siswa' : 'Riwayat Saya' }}
                            </a>
                        @endcan
                    @endif

                </nav>

                <div class="flex shrink-0 items-center gap-2.5">
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5">
                        @if ($penggunaLayout->foto)
                            <img src="{{ asset('storage/' . $penggunaLayout->foto) }}"
                                alt="{{ $penggunaLayout->nama }}" class="h-9 w-9 shrink-0 rounded-full object-cover">
                        @else
                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-xs font-semibold text-emerald-800"
                                aria-hidden="true">{{ $inisialPengguna }}</span>
                        @endif
                        <div class="hidden min-w-0 text-left xl:block">
                            <p class="max-w-36 truncate text-xs font-semibold leading-tight text-slate-900">
                                {{ $penggunaLayout->nama }}</p>
                            <p class="truncate text-[11px] leading-tight text-slate-600">{{ $peranPengguna }}</p>
                        </div>
                        <span class="sr-only xl:hidden">{{ $penggunaLayout->nama }}, {{ $peranPengguna }}</span>
                    </a>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit" class="ui-btn-secondary px-3 sm:px-4" aria-label="Keluar">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12H4m0 0 4-4m-4 4 4 4m5-9h5a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-5" />
                        </svg>
                        <span class="hidden sm:inline">Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <div class="h-[105px] sm:h-[69px]" aria-hidden="true"></div>

        <main class="mx-auto w-full max-w-6xl flex-1 px-4 pb-10 pt-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div data-flash
                    class="mb-5 flex items-start gap-3 rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12.5 11.5 15 16 10m5 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span class="font-semibold">Berhasil</span>
                    <span class="flex-1">{{ session('status') }}</span>
                    <button type="button" data-dismiss-flash
                        class="rounded p-0.5 text-green-700 transition hover:bg-green-100"
                        aria-label="Tutup notifikasi">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div data-flash
                    class="mb-5 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
                    role="alert">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                    <span class="font-semibold">Gagal</span>
                    <span class="flex-1">{{ session('error') }}</span>
                    <button type="button" data-dismiss-flash
                        class="rounded p-0.5 text-red-700 transition hover:bg-red-100" aria-label="Tutup notifikasi">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif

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

    <script>
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('aksi-cepat-dropdown');

            if (!dropdown) {
                return;
            }

            // Tutup dropdown jika pengguna mengeklik area di luarnya
            if (!dropdown.contains(event.target)) {
                dropdown.open = false;
            }
        });
    </script>
</body>

</html>
