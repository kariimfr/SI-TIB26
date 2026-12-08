# Repository notes

`pelanggaran-sekolah` is a Laravel 13 app (PHP 8.3, Blade + Tailwind 4/Vite, PHPUnit 12) for reporting and tracking student discipline violations. Auth uses the Indonesian-named `pengguna` table (model `Pengguna`, auth provider key `pengguna`), with Spatie roles `admin` (Admin/Kesiswaan), `guru`, and `siswa`; login/logout/registration are hand-rolled in `app/Http/Controllers/Auth`; new registrations choose `guru`/`siswa` (siswa also supplies NIS + free-text `rombel`), create the matching `guru` or aktif `siswa` profile, and receive the Spatie role immediately in one transaction; registration redirects to `login` with a status message and the user signs in manually, while `admin` is only assignable internally.

## Commands
- `composer setup` — one-time bootstrap: deps, `.env`, key, migrate, `npm install --ignore-scripts`, Vite build.
- `composer dev` — runs `php artisan dev` (server + queue listener + Pail + Vite concurrently); do not launch `npm run dev` separately.
- `composer test` — clears config cache, then runs `php artisan test`; prefer over bare PHPUnit.
- `php artisan test --filter=<Name>` for a focused test; `--parallel` and `--coverage` are available.
- `./vendor/bin/pint` formats PHP (no `pint.json`; Laravel preset defaults).
- `php artisan dev:list` shows the registered dev processes.

## Setup / test quirks
- Tests force in-memory SQLite via `phpunit.xml` (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`); no test database to prepare.
- Local DB is gitignored `database/database.sqlite`; `.env.example` sets cache/session/queue to `database`, so migrations are required locally too.
- `.npmrc` sets `ignore-scripts=true`; npm lifecycle scripts will not run, and `node_modules` is absent until `npm install`.
- No CI workflows or pre-commit hooks; verification is manual (Pint + `composer test`).
- School policy switches live in `config/kebijakan.php` (env overrides in `.env.example`); `DatabaseSeeder` creates only one fixed local admin `rm@gmail.com` with the `admin` role (hardcoded credentials per user request, despite spec Bab 13) and no demo/fixture data; profiles for `guru`/`siswa` come from self-registration, while `RolePermissionSeeder` only seeds roles/permissions.
- Vite assets must be built (`composer setup` or `npm install --ignore-scripts && npm run build`) before rendering Blade views in tests; `@vite` fails without `public/build`.
- After adding/changing routes, run `php artisan route:clear`; a stale `bootstrap/cache/routes-v7.php` hides new routes during `composer test` (which only clears config).

## HTTP wiring
- `bootstrap/app.php` registers only `web` and `console` routes plus `/up` health; there is no `routes/api.php` wired up — add `api:` to `withRouting()` if you create one.
- JSON error rendering is forced for `api/*` paths and `expectsJson()` requests; skip ad-hoc JSON exception handling there.
- Logout redirects to `route('home')` (public `/`), not login; `/dashboard` is handled by `App\Http\Controllers\DashboardController`: every authenticated user gets counts and 5 latest reports (admin/guru global, siswa/pending/no-role scoped to own), plus permission-gated quick-action cards. For student-like users it also passes a scoped `$perkembangan` array (tindak lanjut totals and attitude-progress percentage from `perkembangan_sikap`); student point card visibility uses `kebijakan.siswa_lihat_poin`.

## Frontend
- React + TypeScript + shadcn live under `resources/js`; Vite alias `@` → `resources/js`, so shadcn's default `@/components/ui` maps to `resources/js/components/ui` (create new UI components there so `components.json` aliases and `tsconfig.json` paths stay consistent).
- `components.json` is configured for shadcn CLI (Tailwind 4 CSS-first tokens in `resources/css/app.css`, `tw-animate-css` for sheet animations, neutral base color, lucide icons).
- `npx tsc --noEmit` typechecks TS/TSX; `npm run build` rebuilds `public/build` after frontend changes (required after CSS/JS edits because `@vite` needs a fresh manifest).
- Visual direction is blue primary + slate support, minimalist/modern, responsive, no dark mode toggle; shared `.ui-*` component classes live in `resources/css/app.css` (`.ui-card`, `.ui-btn-primary`, `.ui-input`, `.ui-badge-*`, `.ui-table-*`). `.ui-table-wrap` scrolls horizontally so desktop tables never clip on narrow tablets.
- `layouts/app.blade.php` uses a mobile sidebar drawer (`#sidebar-toggle`, `#sidebar`, `#sidebar-overlay`) wired in `resources/js/app.js` with vanilla JS (Escape, overlay click, link click, `aria-expanded`); the blue sidebar uses left-accent active states (including `scope=saya` for Riwayat Saya) and the sticky white navbar shows initials, role, and logout. `resources/js/app.js` also handles flash dismiss, password toggles, and smooth in-page anchors.
- List views render mobile cards (`md:hidden`) and desktop tables (`hidden md:block`); keep both variants in sync when changing columns/status badges.
- `resources/views/dashboard.blade.php` uses compact KPI cards, a student-only progress card driven by `$perkembangan`, and mobile cards/desktop table for latest reports; `resources/views/pelanggaran/form.blade.php` is grouped into Data siswa/Detail kejadian/Bukti pendukung with a top error summary and preserved submit behavior.
- `/` renders the public `resources/views/beranda.blade.php` (via `layouts/public.blade.php`) for guests and redirects authenticated users to `dashboard`; the public CTA points to `pelanggaran.create` (guests hit `auth` → login → `intended()`).
- Landing uses a Modern School Portal layout: a centered gradient hero (emerald/teal wash, no background photo) under the fixed header, service cards, reporting flow, and a tata tertib CTA; `.ui-fade-in` provides reduced-motion-aware animation.
- `layouts/public.blade.php` uses a fixed white/blur header overlay on all public pages with a responsive spacer (`h-[105px] sm:h-[69px]`); CTA buttons keep their accent colors. The desktop nav links to `#layanan`, `#alur-pelaporan`, and `#tata-tertib` with plain hashes on `home` and `route('home') . '#...'` elsewhere; `app.css` sets smooth scrolling and `app.js` adds a dynamic-header-height fallback.
- `GET /tata-tertib` (`tata-tertib.index`) is a public read-only view served by `App\Http\Controllers\Publik\TataTertibController`, showing only `status = aktif` rows from `tata_tertib`; no auth/role/permission changes.
- The old `/landing` React demo route and `resources/views/landing.blade.php` were removed; React/shadcn files remain unused but buildable.

## Domain structure
- Domain models set an explicit `$table` (Indonesian names do not pluralize predictably), use `#[Fillable]` + `HasFactory`, and name multiple-FK relations explicitly (`pelapor`, `validator`, `penilai`, `penanggungJawab`).
- Admin master-data CRUD is one generic `Admin\MasterDataController` keyed by `{jenis}` (see its `resources()` map), gated by the `manage-master-data` Gate — not per-resource controllers.
- Halaman Pengguna (`admin/master/pengguna`) menampilkan **role Spatie aktual** (kolom `roles`) sebagai "Role"; field lama `permintaan_role` tidak lagi ditampilkan. Mengubah role lewat checkbox memanggil `syncRoles()`, jadi akses/nav/dashboard langsung mengikuti role baru (mis. guru→admin). `DashboardController` menganggap admin bukan `siswaSendiri` agar dashboard siswa yang dipromosikan menjadi admin tidak menampilkan sisa kartu siswa.
- The optional `pengaturan` table is skipped; policy toggles and point thresholds live in `config/kebijakan.php`.
- Reporting flow lives in `App\Services\PelanggaranService` (create/search/verify with `lockForUpdate` + `poin_diberikan` snapshot), `App\Http\Controllers\Pelanggaran\PelanggaranController`, and `App\Policies\PelanggaranPolicy`.
- `create` policy/FormRequest authorization is open to every authenticated `Pengguna`, including pending registrants; `viewAny` stays permission-gated, but the `pelapor` may view/download their own laporan. Create form prefills the user's own `siswa` for role/pending siswa, including `nonaktif` profiles.
- Jenis pelanggaran dipilih dari dropdown master `jenis_pelanggaran` yang aktif; poin diambil otomatis dari `jenis_pelanggaran.poin` saat verifikasi dan disimpan sebagai snapshot `pelanggaran.poin_diberikan`. Hanya laporan `disetujui` yang dihitung ke akumulasi poin dashboard. Auto-approval saat create berlaku untuk `guru` bila `kebijakan.guru_bisa_setujui` aktif dan user punya `verify_pelanggaran`.
- Snapshot poin juga dijaga di level DB oleh migrasi trigger `2026_12_08_120000_create_pelanggaran_poin_snapshot_trigger` (`AFTER UPDATE OF status` untuk sqlite/mysql): update `status` ke `disetujui` langsung mengisi `poin_diberikan` dari `jenis_pelanggaran.poin` bila masih null. Insert langsung dengan `status = disetujui` tidak memicu trigger; jalur aplikasi tetap `PelanggaranService`.
- Export laporan memakai `maatwebsite/excel` (`App\Exports\PelanggaranExport`, route `pelanggaran.export.excel`) dan `barryvdh/laravel-dompdf` (view `exports.pelanggaran-pdf`, route `pelanggaran.export.pdf`); keduanya menghormati `scope=saya` seperti daftar.
- Bukti laporan disimpan di private disk `local` (`storage/app/private/bukti`) dan hanya dilayani lewat `pelanggaran.bukti` setelah policy check; jangan pakai disk `public`.
- Role `siswa` memiliki `view_pelanggaran` untuk riwayat sendiri; controller/policy membatasi baris dan detail ke `siswa.pengguna_id` (plus pengecualian `pelapor_id` untuk pembuat laporan).

## Instruction files
- `CLAUDE.md` still holds the old Laravel Boost bootstrap text; keep it in sync when changing agent instructions.
