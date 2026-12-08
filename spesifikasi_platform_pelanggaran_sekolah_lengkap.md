# Spesifikasi Proyek
## Platform Pelaporan Pelanggaran Sekolah (Sistem Disiplin & Tata Tertib)

**Dokumen untuk:** Developer  
**Framework:** Laravel 13  
**Database:** MySQL/MariaDB  
**Tahap dokumen:** Spesifikasi kebutuhan, alur sistem, ERD, dan acuan implementasi MVP

---

## 1. Gambaran Umum

Platform Pelaporan Pelanggaran Sekolah adalah aplikasi web untuk mencatat, memverifikasi, memantau, dan menindaklanjuti pelanggaran tata tertib siswa. Sistem juga menyediakan pencatatan perkembangan sikap siswa setelah pembinaan agar proses penanganan tidak berhenti pada pemberian poin atau sanksi.

Pelanggaran yang terjadi di luar lingkungan sekolah juga dapat dicatat apabila berkaitan dengan tata tertib atau kebijakan sekolah. Laporan seperti ini perlu diverifikasi oleh pihak berwenang sebelum dinyatakan sebagai pelanggaran resmi.

### Tujuan

1. Memusatkan data pelanggaran siswa dalam satu sistem.
2. Memudahkan guru/piket/wali kelas membuat laporan.
3. Memungkinkan bagian Kesiswaan/BK memeriksa laporan dan mengelola tindak lanjut.
4. Membantu siswa melihat riwayat dan poin pelanggarannya sendiri sesuai kebijakan sekolah.
5. Mencatat perkembangan sikap siswa dari waktu ke waktu.
6. Menyediakan rekapitulasi untuk pemantauan kedisiplinan.

### Prinsip sistem

- Data laporan yang belum disetujui tidak menambah poin pelanggaran.
- Hanya laporan berstatus **disetujui** yang dihitung ke total poin.
- Laporan yang ditolak tidak dihitung.
- Perubahan poin pada master jenis pelanggaran di kemudian hari tidak boleh mengubah poin historis laporan yang sudah disetujui.
- Akses data dibatasi berdasarkan role dan kewenangan.
- Catatan perkembangan sikap harus objektif, bertanggal, dan memiliki penilai yang jelas.

---

## 2. Pengguna dan Hak Akses

Autentikasi menggunakan akun pada tabel `pengguna` (dapat menggunakan tabel `users` bawaan Laravel apabila penamaan standar Laravel ingin dipertahankan). Pengaturan role dan permission menggunakan **Spatie Laravel Permission**.

### 2.1 Siswa

- Login ke sistem.
- Melihat daftar tata tertib sekolah.
- Melihat poin dan riwayat pelanggaran miliknya sendiri, apabila sekolah menerapkan kebijakan transparansi poin.
- Melihat tindak lanjut yang boleh diinformasikan kepada siswa.
- Melihat perkembangan sikap miliknya sesuai kebijakan sekolah.
- Fitur pelaporan oleh siswa terhadap kejadian/pelanggaran dapat diaktifkan atau dinonaktifkan sesuai kebijakan sekolah. Jika diaktifkan, laporan siswa wajib berstatus `menunggu` sampai diperiksa admin.

Siswa tidak boleh melihat data pribadi, poin, atau riwayat siswa lain.

### 2.2 Guru / Guru Piket / Wali Kelas

- Login ke sistem.
- Membuat laporan pelanggaran siswa.
- Memilih siswa dan jenis pelanggaran.
- Mengisi waktu, lokasi, uraian kejadian, dan bukti jika ada.
- Melihat riwayat siswa sesuai kewenangan.
- Melihat atau memperbarui tindak lanjut apabila diberi izin.
- Mencatat perkembangan sikap jika diberi kewenangan sebagai penilai.

Guru hanya dapat menyetujui laporan secara langsung apabila kebijakan sekolah secara eksplisit memberikan kewenangan tersebut. Jika tidak, laporan guru juga masuk status `menunggu` untuk diperiksa admin.

### 2.3 Admin — Bagian Kesiswaan/BK

Bagian Kesiswaan/BK bertindak sebagai admin sistem. Admin **bukan tabel profil terpisah**; akun admin tetap tersimpan di `pengguna` dan diberi role `admin` melalui Spatie Permission.

Hak akses admin:

- Mengelola akun dan role pengguna.
- Mengelola data siswa, guru, kelas, tata tertib, dan jenis pelanggaran.
- Memeriksa, menyetujui, atau menolak laporan.
- Mengisi alasan penolakan.
- Mengelola tindak lanjut dan penanggung jawab.
- Memantau total poin dan riwayat pelanggaran siswa.
- Mencatat atau memantau perkembangan sikap.
- Melihat dashboard dan laporan rekapitulasi.

### 2.4 Matriks ringkas akses

| Fitur | Siswa | Guru/Piket/Wali Kelas | Admin Kesiswaan/BK |
|---|---|---|---|
| Melihat tata tertib | Ya | Ya | Ya |
| Melihat data siswa | Data sendiri | Sesuai kewenangan | Semua |
| Membuat laporan | Opsional sesuai kebijakan | Ya | Ya |
| Memverifikasi laporan | Tidak | Jika diberi izin | Ya |
| Mengelola jenis pelanggaran | Tidak | Tidak | Ya |
| Mengelola tindak lanjut | Tidak | Jika diberi izin | Ya |
| Mencatat perkembangan sikap | Tidak | Jika diberi izin | Ya |
| Melihat rekap seluruh siswa | Tidak | Terbatas | Ya |

Implementasi permission harus dilakukan di backend menggunakan middleware/policy/gate, bukan hanya menyembunyikan tombol di tampilan.

---

## 3. Ruang Lingkup Fitur

### 3.1 Fitur MVP

1. Login dan logout.
2. Manajemen pengguna dan role.
3. Manajemen data siswa, guru, dan kelas.
4. Manajemen tata tertib sekolah.
5. Manajemen jenis pelanggaran, kategori, dan poin.
6. Form pencatatan pelanggaran.
7. Pencarian siswa pada form menggunakan Select2 atau komponen pencarian setara.
8. Verifikasi laporan: setujui atau tolak.
9. Riwayat pelanggaran siswa.
10. Perhitungan total poin dari laporan yang disetujui.
11. Pengelolaan tindak lanjut.
12. Pencatatan perkembangan sikap siswa.
13. Dashboard dan rekap dasar.

### 3.2 Fitur lanjutan (di luar MVP)

- Grafik statistik menggunakan Chart.js atau ApexCharts.
- Tabel interaktif, pencarian, filter, dan pagination; Yajra DataTables dapat digunakan bila diperlukan.
- Cetak/unduh surat peringatan atau surat panggilan orang tua dalam PDF, misalnya menggunakan `barryvdh/laravel-dompdf`.
- Notifikasi ketika poin mencapai batas tertentu.
- Integrasi WhatsApp Gateway apabila disetujui dan tersedia secara resmi.
- REST API untuk aplikasi mobile atau integrasi lain.
- Ekspor laporan ke Excel/PDF.

Fitur lanjutan tidak harus dibuat pada tahap pertama. Struktur MVP sebaiknya tidak menghambat penambahan fitur tersebut.

---

## 4. Alur Operasional Sistem

### 4.1 Alur guru membuat laporan

1. Guru login.
2. Guru membuka menu **Data Pelanggaran** dan memilih **Tambah Laporan**.
3. Guru mencari dan memilih siswa.
4. Guru memilih jenis pelanggaran. Kategori dan nilai poin ditampilkan dari data master.
5. Guru mengisi tanggal/waktu kejadian, lokasi kejadian, uraian, dan bukti jika tersedia.
6. Guru mengirim laporan.
7. Sistem menyimpan laporan dengan status `menunggu`, kecuali guru memang memiliki hak verifikasi langsung berdasarkan kebijakan sekolah.
8. Admin memeriksa laporan dan bukti.
9. Jika disetujui, sistem menyimpan snapshot poin ke laporan dan memasukkan poin tersebut ke perhitungan total siswa.
10. Jika ditolak, sistem menyimpan alasan penolakan dan laporan tidak menambah poin.

### 4.2 Alur laporan dari siswa (opsional)

1. Siswa mengirim laporan jika fitur ini diaktifkan sekolah.
2. Sistem menyimpan laporan dengan status `menunggu`.
3. Admin memeriksa informasi dan bukti.
4. Admin menyetujui atau menolak laporan.
5. Poin hanya dihitung jika laporan disetujui.

Laporan siswa tidak boleh otomatis menjadi pelanggaran resmi tanpa pemeriksaan.

### 4.3 Alur tindak lanjut

1. Setelah laporan disetujui, admin menentukan tindak lanjut yang sesuai.
2. Admin menentukan jenis tindak lanjut dan penanggung jawab.
3. Tindak lanjut dibuat dengan status awal `menunggu`.
4. Penanggung jawab menjalankan pembinaan atau tindakan yang ditetapkan.
5. Status diperbarui menjadi `diproses`, lalu `selesai` setelah kegiatan selesai.
6. Catatan pelaksanaan disimpan agar riwayat penanganan dapat ditelusuri.

Contoh tindak lanjut: teguran lisan, teguran tertulis, pembinaan wali kelas, konseling BK, pembinaan kedisiplinan, atau pertemuan dengan orang tua/wali. Jenis yang tersedia harus disesuaikan dengan aturan sekolah.

### 4.4 Alur perkembangan sikap

1. Setelah atau selama tindak lanjut, guru/wali kelas/BK yang memiliki izin melakukan penilaian.
2. Penilai memilih siswa dan mengisi tanggal penilaian.
3. Penilai memilih aspek sikap, misalnya kedisiplinan, tanggung jawab, atau kepatuhan terhadap tata tertib.
4. Penilai menulis catatan berdasarkan pengamatan yang nyata.
5. Penilai mencatat hasil perkembangan, misalnya `belum terlihat perubahan`, `mulai menunjukkan perubahan`, atau `berkembang baik`.
6. Catatan disimpan sebagai riwayat berkala sehingga perkembangan siswa dapat dibandingkan dari waktu ke waktu.

Penilaian harus deskriptif dan berbasis perilaku yang teramati, bukan label pribadi atau penilaian yang merendahkan siswa.

### 4.5 Alur pemantauan poin

- Total poin siswa dihitung dari `poin_diberikan` pada seluruh laporan berstatus `disetujui`.
- Laporan `menunggu` dan `ditolak` tidak dihitung.
- Batas poin untuk tindakan tertentu harus dapat dikonfigurasi sesuai kebijakan sekolah, bukan ditanam permanen di banyak bagian kode.
- Jika batas tercapai, sistem dapat menampilkan peringatan pada dashboard dan/atau membuat pengingat tindak lanjut.

---

## 5. Struktur Database dan ERD

### 5.1 Daftar tabel inti

ERD MVP menggunakan 11 tabel bisnis berikut:

1. `pengguna` — akun login seluruh pengguna.
2. `kelas` — data kelas.
3. `siswa` — profil akademik siswa.
4. `guru` — profil/staf guru.
5. `tata_tertib` — aturan sekolah.
6. `jenis_pelanggaran` — daftar jenis pelanggaran, kategori, dan poin.
7. `pelanggaran` — kejadian/laporan pelanggaran.
8. `bukti_pelanggaran` — metadata berkas bukti.
9. `tindak_lanjut` — tindakan pembinaan/penanganan setelah laporan.
10. `perkembangan_sikap` — catatan perkembangan sikap siswa.
11. `pengaturan` (opsional) — konfigurasi umum seperti batas poin. Jika belum diperlukan, konfigurasi dapat dikelola melalui file/config Laravel atau tabel khusus di tahap berikutnya.

Tabel autentikasi dan role/permission milik Spatie merupakan tabel tambahan yang dibuat melalui migration paket, bukan bagian dari 11 tabel bisnis di atas. Nama tabel akun dapat menggunakan `pengguna` atau standar Laravel `users`; pilih satu secara konsisten di seluruh migration, model, relasi, dan konfigurasi autentikasi.

### 5.2 Rincian tabel dan kolom

#### A. `pengguna`

Menyimpan akun untuk siswa, guru, dan admin.

| Kolom | Tipe yang disarankan | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED | Primary key |
| `nama` | VARCHAR(150) | Nama pengguna |
| `email` | VARCHAR(150) | Email unik untuk login |
| `password` | VARCHAR(255) | Password yang sudah di-hash |
| `email_verified_at` | TIMESTAMP NULL | Opsional |
| `remember_token` | VARCHAR(100) NULL | Opsional, untuk fitur remember me |
| `created_at` | TIMESTAMP | Waktu dibuat |
| `updated_at` | TIMESTAMP | Waktu diperbarui |

Role tidak perlu disimpan sebagai tabel admin terpisah. Gunakan relasi Spatie Permission. Jika memakai nama tabel `pengguna`, sesuaikan konfigurasi auth provider dan model Laravel.

#### B. `kelas`

| Kolom | Tipe yang disarankan | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED | Primary key |
| `nama_kelas` | VARCHAR(50) | Contoh: XI PPLG 1 |
| `tingkat` | VARCHAR(20) NULL | Tingkat kelas |
| `jurusan` | VARCHAR(100) NULL | Jurusan/program |
| `created_at` | TIMESTAMP | |
| `updated_at` | TIMESTAMP | |

#### C. `siswa`

| Kolom | Tipe yang disarankan | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED | Primary key |
| `pengguna_id` | BIGINT UNSIGNED NULL, FK | Akun login siswa |
| `kelas_id` | BIGINT UNSIGNED NULL, FK | Kelas siswa |
| `nis` | VARCHAR(30) UNIQUE | Nomor induk siswa |
| `nisn` | VARCHAR(30) NULL, UNIQUE | NISN jika digunakan |
| `nama_siswa` | VARCHAR(150) | Nama siswa |
| `jenis_kelamin` | VARCHAR(20) NULL | Opsional |
| `alamat` | TEXT NULL | Opsional |
| `status` | VARCHAR(30) DEFAULT 'aktif' | Status siswa |
| `created_at` | TIMESTAMP | |
| `updated_at` | TIMESTAMP | |

`pengguna_id` menghubungkan profil akademik siswa dengan akun untuk login. Kolom ini boleh `NULL` jika tidak semua siswa diberi akun. Jika satu akun hanya boleh terhubung ke satu profil siswa, beri unique constraint pada `pengguna_id`.

#### D. `guru`

| Kolom | Tipe yang disarankan | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED | Primary key |
| `pengguna_id` | BIGINT UNSIGNED UNIQUE, FK | Akun guru |
| `nip` | VARCHAR(40) NULL, UNIQUE | Nomor induk pegawai |
| `nama_guru` | VARCHAR(150) | Nama guru |
| `jabatan` | VARCHAR(100) NULL | Jabatan/tugas |
| `created_at` | TIMESTAMP | |
| `updated_at` | TIMESTAMP | |

Jika data guru cukup disimpan sebagai akun dan tidak membutuhkan profil khusus, tabel `guru` dapat dihilangkan. Namun, bila membutuhkan NIP/jabatan, pertahankan tabel ini.

#### E. `tata_tertib`

| Kolom | Tipe yang disarankan | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED | Primary key |
| `nama_peraturan` | VARCHAR(150) | Nama/judul aturan |
| `deskripsi` | TEXT NULL | Penjelasan aturan |
| `status` | VARCHAR(30) DEFAULT 'aktif' | Aktif/nonaktif |
| `created_at` | TIMESTAMP | |
| `updated_at` | TIMESTAMP | |

#### F. `jenis_pelanggaran`

| Kolom | Tipe yang disarankan | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED | Primary key |
| `tata_tertib_id` | BIGINT UNSIGNED, FK | Aturan yang menjadi dasar |
| `nama_pelanggaran` | VARCHAR(150) | Nama pelanggaran |
| `kategori` | VARCHAR(50) | Ringan/sedang/berat atau kategori sekolah |
| `poin` | INT UNSIGNED | Poin default |
| `deskripsi` | TEXT NULL | Keterangan |
| `status` | VARCHAR(30) DEFAULT 'aktif' | Aktif/nonaktif |
| `created_at` | TIMESTAMP | |
| `updated_at` | TIMESTAMP | |

Satu aturan dapat memiliki beberapa jenis pelanggaran. Karena itu, `tata_tertib` berelasi dengan `jenis_pelanggaran` melalui `tata_tertib_id`.

#### G. `pelanggaran`

Menyimpan kejadian atau laporan pelanggaran.

| Kolom | Tipe yang disarankan | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED | Primary key |
| `siswa_id` | BIGINT UNSIGNED, FK | Siswa yang dilaporkan |
| `jenis_pelanggaran_id` | BIGINT UNSIGNED, FK | Jenis pelanggaran |
| `pelapor_id` | BIGINT UNSIGNED, FK | Akun yang membuat laporan |
| `validator_id` | BIGINT UNSIGNED NULL, FK | Admin/pihak yang memverifikasi |
| `tanggal_kejadian` | DATETIME | Waktu kejadian |
| `lokasi_kejadian` | VARCHAR(255) | Lokasi; boleh di luar sekolah |
| `deskripsi` | TEXT | Kronologi/uraian |
| `poin_diberikan` | INT UNSIGNED NULL | Snapshot poin saat disetujui |
| `status` | VARCHAR(30) DEFAULT 'menunggu' | menunggu/disetujui/ditolak |
| `alasan_penolakan` | TEXT NULL | Wajib diisi saat ditolak |
| `tanggal_verifikasi` | DATETIME NULL | Waktu keputusan |
| `created_at` | TIMESTAMP | |
| `updated_at` | TIMESTAMP | |

`pelapor_id` dan `validator_id` sama-sama mengarah ke `pengguna.id`, tetapi memiliki fungsi berbeda. `poin_diberikan` diisi ketika laporan disetujui, berdasarkan poin jenis pelanggaran pada saat itu.

#### H. `bukti_pelanggaran`

| Kolom | Tipe yang disarankan | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED | Primary key |
| `pelanggaran_id` | BIGINT UNSIGNED, FK | Laporan terkait |
| `nama_file` | VARCHAR(255) | Nama asli/label file |
| `path_file` | VARCHAR(255) | Lokasi file di storage |
| `tipe_file` | VARCHAR(100) NULL | MIME type |
| `ukuran_file` | BIGINT UNSIGNED NULL | Ukuran dalam byte |
| `uploaded_by` | BIGINT UNSIGNED NULL, FK | Pengunggah |
| `created_at` | TIMESTAMP | |
| `updated_at` | TIMESTAMP | |

Satu laporan dapat memiliki beberapa bukti. Simpan file di Laravel Storage, sedangkan database hanya menyimpan metadata dan path. Untuk bukti yang bersifat sensitif, gunakan private storage dan unduhan melalui controller yang memeriksa hak akses. Jangan membuat bukti dapat diakses publik tanpa keputusan sekolah.

#### I. `tindak_lanjut`

Mencatat pembinaan atau penanganan setelah laporan.

| Kolom | Tipe yang disarankan | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED | Primary key |
| `pelanggaran_id` | BIGINT UNSIGNED, FK | Laporan yang ditindaklanjuti |
| `penanggung_jawab_id` | BIGINT UNSIGNED NULL, FK | Pengguna yang bertanggung jawab |
| `jenis_tindak_lanjut` | VARCHAR(150) | Jenis pembinaan/tindakan |
| `catatan` | TEXT NULL | Catatan pelaksanaan |
| `tanggal_tindak_lanjut` | DATE NULL | Tanggal pelaksanaan/rencana |
| `status` | VARCHAR(30) DEFAULT 'menunggu' | menunggu/diproses/selesai |
| `created_at` | TIMESTAMP | |
| `updated_at` | TIMESTAMP | |

Satu laporan dapat memiliki lebih dari satu tindak lanjut jika memang diperlukan oleh proses sekolah. Jika sekolah menghendaki hanya satu tindak lanjut per laporan, tambahkan unique constraint pada `pelanggaran_id`.

#### J. `perkembangan_sikap`

Menyimpan evaluasi perkembangan sikap siswa dari waktu ke waktu.

| Kolom | Tipe yang disarankan | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED | Primary key |
| `siswa_id` | BIGINT UNSIGNED, FK | Siswa yang dinilai |
| `tindak_lanjut_id` | BIGINT UNSIGNED NULL, FK | Tindak lanjut terkait, jika ada |
| `penilai_id` | BIGINT UNSIGNED, FK | Pengguna yang melakukan penilaian |
| `tanggal_penilaian` | DATE | Tanggal evaluasi |
| `aspek_sikap` | VARCHAR(100) | Contoh: kedisiplinan |
| `catatan` | TEXT NULL | Catatan hasil pengamatan |
| `hasil_perkembangan` | VARCHAR(100) | Contoh: mulai berkembang |
| `created_at` | TIMESTAMP | |
| `updated_at` | TIMESTAMP | |

Satu siswa dapat memiliki banyak catatan perkembangan. Hubungan ke `tindak_lanjut` dibuat nullable karena penilaian berkala bisa dilakukan tanpa merujuk pada satu tindak lanjut tertentu.

#### K. `pengaturan` (opsional)

Jika ingin mengelola ambang batas poin melalui dashboard, buat tabel pengaturan sederhana:

| Kolom | Tipe yang disarankan | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED | Primary key |
| `nama_pengaturan` | VARCHAR(100) UNIQUE | Kunci pengaturan |
| `nilai_pengaturan` | TEXT | Nilai konfigurasi |
| `created_at` | TIMESTAMP | |
| `updated_at` | TIMESTAMP | |

Contoh kunci: `batas_poin_peringatan`. Jika konfigurasi masih sederhana, tabel ini dapat ditunda dan menggunakan konfigurasi Laravel.

---

## 6. Relasi Antar Tabel

| Relasi | Kardinalitas | Penjelasan |
|---|---|---|
| `pengguna` → `siswa` | 1 : 0..1 | Satu akun paling banyak terhubung ke satu profil siswa |
| `pengguna` → `guru` | 1 : 0..1 | Satu akun paling banyak terhubung ke satu profil guru |
| `kelas` → `siswa` | 1 : N | Satu kelas memiliki banyak siswa |
| `tata_tertib` → `jenis_pelanggaran` | 1 : N | Satu aturan memiliki beberapa jenis pelanggaran |
| `siswa` → `pelanggaran` | 1 : N | Satu siswa dapat memiliki banyak laporan |
| `jenis_pelanggaran` → `pelanggaran` | 1 : N | Satu jenis pelanggaran dapat dipakai di banyak laporan |
| `pengguna` → `pelanggaran` (pelapor) | 1 : N | Satu pengguna dapat membuat banyak laporan |
| `pengguna` → `pelanggaran` (validator) | 1 : N | Satu pengguna dapat memverifikasi banyak laporan |
| `pelanggaran` → `bukti_pelanggaran` | 1 : N | Satu laporan dapat memiliki banyak bukti |
| `pelanggaran` → `tindak_lanjut` | 1 : N | Satu laporan dapat memiliki beberapa tindak lanjut |
| `pengguna` → `tindak_lanjut` | 1 : N | Satu pengguna dapat bertanggung jawab atas banyak tindak lanjut |
| `siswa` → `perkembangan_sikap` | 1 : N | Satu siswa memiliki banyak catatan perkembangan |
| `tindak_lanjut` → `perkembangan_sikap` | 1 : N (opsional) | Satu tindak lanjut dapat terkait dengan beberapa penilaian |
| `pengguna` → `perkembangan_sikap` (penilai) | 1 : N | Satu pengguna dapat membuat banyak penilaian |

### Penjelasan hubungan penting

- **`pengguna` dan `siswa`:** `pengguna` adalah akun login, sedangkan `siswa` adalah identitas akademik. `pengguna_id` menghubungkan keduanya.
- **Admin:** tidak memerlukan tabel `admin`. Admin adalah akun pada `pengguna` dengan role `admin`.
- **`tata_tertib` dan `jenis_pelanggaran`:** aturan sekolah menjadi dasar jenis pelanggaran. Karena itu keduanya perlu berelasi.
- **`pelapor_id` dan `validator_id`:** keduanya foreign key ke tabel akun, tetapi menyimpan aktor dengan fungsi berbeda.
- **`tindak_lanjut` dan `perkembangan_sikap`:** tindak lanjut mencatat tindakan pembinaan; perkembangan sikap mencatat hasil pengamatan setelah/selama pembinaan.

---

## 7. SQL Acuan untuk DrawSQL Import Schema

SQL berikut merupakan rancangan awal MySQL untuk tabel bisnis inti. Tabel role/permission Spatie dibuat menggunakan migration resmi paket. Tabel `pengaturan` bersifat opsional dan disertakan di bagian akhir.

> Catatan implementasi: Laravel umumnya memakai `users` sebagai nama tabel akun. SQL ini memakai `pengguna` mengikuti istilah ERD. Jika developer memilih `users`, ganti semua referensi `pengguna` menjadi `users` dan sesuaikan model/config auth secara konsisten.

```sql
CREATE TABLE pengguna (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE kelas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(50) NOT NULL,
    tingkat VARCHAR(20) NULL,
    jurusan VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE siswa (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pengguna_id BIGINT UNSIGNED NULL UNIQUE,
    kelas_id BIGINT UNSIGNED NULL,
    nis VARCHAR(30) NOT NULL UNIQUE,
    nisn VARCHAR(30) NULL UNIQUE,
    nama_siswa VARCHAR(150) NOT NULL,
    jenis_kelamin VARCHAR(20) NULL,
    alamat TEXT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_siswa_pengguna
        FOREIGN KEY (pengguna_id) REFERENCES pengguna(id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_siswa_kelas
        FOREIGN KEY (kelas_id) REFERENCES kelas(id)
        ON UPDATE CASCADE ON DELETE SET NULL
);

CREATE TABLE guru (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pengguna_id BIGINT UNSIGNED NOT NULL UNIQUE,
    nip VARCHAR(40) NULL UNIQUE,
    nama_guru VARCHAR(150) NOT NULL,
    jabatan VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_guru_pengguna
        FOREIGN KEY (pengguna_id) REFERENCES pengguna(id)
        ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE tata_tertib (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_peraturan VARCHAR(150) NOT NULL,
    deskripsi TEXT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE jenis_pelanggaran (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tata_tertib_id BIGINT UNSIGNED NOT NULL,
    nama_pelanggaran VARCHAR(150) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    poin INT UNSIGNED NOT NULL DEFAULT 0,
    deskripsi TEXT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_jenis_pelanggaran_tata_tertib
        FOREIGN KEY (tata_tertib_id) REFERENCES tata_tertib(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE pelanggaran (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED NOT NULL,
    jenis_pelanggaran_id BIGINT UNSIGNED NOT NULL,
    pelapor_id BIGINT UNSIGNED NOT NULL,
    validator_id BIGINT UNSIGNED NULL,
    tanggal_kejadian DATETIME NOT NULL,
    lokasi_kejadian VARCHAR(255) NOT NULL,
    deskripsi TEXT NOT NULL,
    poin_diberikan INT UNSIGNED NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'menunggu',
    alasan_penolakan TEXT NULL,
    tanggal_verifikasi DATETIME NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_pelanggaran_siswa
        FOREIGN KEY (siswa_id) REFERENCES siswa(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_pelanggaran_jenis
        FOREIGN KEY (jenis_pelanggaran_id) REFERENCES jenis_pelanggaran(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_pelanggaran_pelapor
        FOREIGN KEY (pelapor_id) REFERENCES pengguna(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_pelanggaran_validator
        FOREIGN KEY (validator_id) REFERENCES pengguna(id)
        ON UPDATE CASCADE ON DELETE SET NULL
);

CREATE TABLE bukti_pelanggaran (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pelanggaran_id BIGINT UNSIGNED NOT NULL,
    nama_file VARCHAR(255) NOT NULL,
    path_file VARCHAR(255) NOT NULL,
    tipe_file VARCHAR(100) NULL,
    ukuran_file BIGINT UNSIGNED NULL,
    uploaded_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_bukti_pelanggaran
        FOREIGN KEY (pelanggaran_id) REFERENCES pelanggaran(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_bukti_pengunggah
        FOREIGN KEY (uploaded_by) REFERENCES pengguna(id)
        ON UPDATE CASCADE ON DELETE SET NULL
);

CREATE TABLE tindak_lanjut (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pelanggaran_id BIGINT UNSIGNED NOT NULL,
    penanggung_jawab_id BIGINT UNSIGNED NULL,
    jenis_tindak_lanjut VARCHAR(150) NOT NULL,
    catatan TEXT NULL,
    tanggal_tindak_lanjut DATE NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'menunggu',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_tindak_lanjut_pelanggaran
        FOREIGN KEY (pelanggaran_id) REFERENCES pelanggaran(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_tindak_lanjut_penanggung_jawab
        FOREIGN KEY (penanggung_jawab_id) REFERENCES pengguna(id)
        ON UPDATE CASCADE ON DELETE SET NULL
);

CREATE TABLE perkembangan_sikap (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED NOT NULL,
    tindak_lanjut_id BIGINT UNSIGNED NULL,
    penilai_id BIGINT UNSIGNED NOT NULL,
    tanggal_penilaian DATE NOT NULL,
    aspek_sikap VARCHAR(100) NOT NULL,
    catatan TEXT NULL,
    hasil_perkembangan VARCHAR(100) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_perkembangan_siswa
        FOREIGN KEY (siswa_id) REFERENCES siswa(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_perkembangan_tindak_lanjut
        FOREIGN KEY (tindak_lanjut_id) REFERENCES tindak_lanjut(id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_perkembangan_penilai
        FOREIGN KEY (penilai_id) REFERENCES pengguna(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE pengaturan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_pengaturan VARCHAR(100) NOT NULL UNIQUE,
    nilai_pengaturan TEXT NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

### Catatan untuk migration Laravel

- Gunakan migration terpisah dan urutkan berdasarkan ketergantungan foreign key.
- Gunakan `$table->foreignId(...)->constrained(...)` atau definisi foreign key eksplisit.
- Pastikan tipe foreign key sama dengan tipe primary key yang dirujuk.
- Tambahkan index pada kolom yang sering difilter: `siswa_id`, `status`, `tanggal_kejadian`, `jenis_pelanggaran_id`, dan `pelanggaran_id`.
- Pertimbangkan soft delete untuk data master atau akun bila dibutuhkan. Untuk data historis pelanggaran, lebih aman menonaktifkan data master daripada menghapusnya.
- Jangan menghapus data pelanggaran yang sudah menjadi catatan resmi hanya karena siswa atau pengguna tidak aktif.

---

## 8. Aturan Bisnis dan Logika Penting

### 8.1 Status laporan

Nilai status yang disarankan:

- `menunggu`
- `disetujui`
- `ditolak`

Validasi transisi status harus dilakukan di backend. Contoh: laporan yang sudah ditolak tidak boleh diam-diam berubah menjadi disetujui tanpa proses dan pencatatan yang sah.

### 8.2 Perhitungan poin

Konsep query total poin:

```sql
SELECT COALESCE(SUM(poin_diberikan), 0) AS total_poin
FROM pelanggaran
WHERE siswa_id = ?
  AND status = 'disetujui';
```

Poin diambil dari `poin_diberikan`, bukan selalu membaca nilai terbaru pada tabel `jenis_pelanggaran`. Dengan demikian, perubahan master poin tidak mengubah sejarah laporan lama.

Saat admin menyetujui laporan:
1. Pastikan laporan masih berstatus `menunggu`.
2. Ambil nilai poin dari jenis pelanggaran yang dipilih.
3. Simpan nilai tersebut ke `pelanggaran.poin_diberikan`.
4. Isi `validator_id` dan `tanggal_verifikasi`.
5. Ubah status menjadi `disetujui`.
6. Jalankan seluruh perubahan dalam database transaction.

Saat laporan ditolak:
1. Pastikan alasan penolakan diisi.
2. Isi `validator_id` dan `tanggal_verifikasi`.
3. Ubah status menjadi `ditolak`.
4. Jangan menambahkan poin.

### 8.3 Lokasi kejadian

`lokasi_kejadian` berupa teks agar dapat mencatat lokasi di dalam maupun di luar sekolah. Admin harus memastikan kejadian di luar sekolah memang termasuk ruang lingkup kebijakan sekolah sebelum menyetujuinya.

### 8.4 Bukti laporan

- Validasi jenis file dan ukuran maksimum di backend.
- Gunakan nama file acak/unik untuk penyimpanan.
- Jangan percaya nama file dari pengguna.
- Batasi akses file berdasarkan role dan kepemilikan/kewenangan.
- Catat pengunggah dan waktu unggah.
- Jangan menganggap bukti otomatis membuktikan suatu kejadian; admin tetap melakukan pemeriksaan.

### 8.5 Tindak lanjut

Status tindak lanjut:

- `menunggu`
- `diproses`
- `selesai`

Status tindak lanjut terpisah dari status laporan. Laporan dapat sudah `disetujui` sementara tindak lanjutnya masih `menunggu` atau `diproses`.

### 8.6 Perkembangan sikap

Contoh aspek:
- Kedisiplinan.
- Tanggung jawab.
- Kepatuhan terhadap tata tertib.
- Perubahan perilaku yang relevan dengan pembinaan.

Contoh hasil:
- `belum terlihat perubahan`
- `mulai menunjukkan perubahan`
- `berkembang baik`

Gunakan catatan faktual dan tanggal penilaian. Hindari menyimpan penilaian yang tidak relevan atau bersifat mempermalukan siswa.

### 8.7 Ambang batas poin

Ambang poin untuk peringatan, pembinaan, atau pemanggilan orang tua harus ditentukan sekolah. Jangan menetapkan angka final tanpa keputusan sekolah. Simpan sebagai konfigurasi yang dapat diubah admin jika fitur pengaturan dibuat.

---

## 9. Rancangan Halaman dan Navigasi

### 9.1 Halaman umum

- Login.
- Lupa/reset password (jika diaktifkan).
- Profil akun.

### 9.2 Dashboard admin

- Jumlah siswa.
- Jumlah laporan menunggu verifikasi.
- Jumlah laporan disetujui/ditolak.
- Daftar laporan terbaru.
- Ringkasan siswa dengan poin tinggi sesuai ambang sekolah.
- Ringkasan tindak lanjut yang belum selesai.
- Ringkasan catatan perkembangan sikap.

### 9.3 Menu admin

1. Dashboard.
2. Data Pengguna dan Role.
3. Data Siswa.
4. Data Guru.
5. Data Kelas.
6. Tata Tertib.
7. Jenis Pelanggaran.
8. Data Pelanggaran.
9. Verifikasi Laporan.
10. Bukti Pelanggaran.
11. Tindak Lanjut.
12. Perkembangan Sikap.
13. Laporan/Rekapitulasi.
14. Pengaturan (opsional).

### 9.4 Menu guru

- Dashboard guru.
- Tambah laporan.
- Riwayat laporan yang dibuat.
- Riwayat siswa sesuai kewenangan.
- Tindak lanjut/perkembangan sikap jika diberi izin.

### 9.5 Menu siswa

- Dashboard siswa.
- Tata tertib.
- Poin dan riwayat pelanggaran sendiri.
- Status tindak lanjut yang boleh dilihat.
- Perkembangan sikap sendiri jika sekolah mengizinkan.
- Form laporan kejadian (opsional).

---

## 10. Spesifikasi UI/UX

- Tampilan sederhana, modern, rapi, dan profesional.
- Responsif untuk desktop, tablet, dan ponsel.
- Warna utama biru dengan warna netral sebagai pendamping.
- Gunakan font sans-serif yang mudah dibaca; Poppins dapat digunakan sebagai pilihan.
- Sidebar atau navigasi yang konsisten.
- Dashboard berbeda sesuai role.
- Form memiliki label yang jelas dan validasi yang mudah dipahami.
- Pencarian siswa harus cepat; gunakan Select2 atau alternatif sejenis.
- Tabel mendukung pencarian, filter, pagination, dan pengurutan bila diperlukan.
- Status ditampilkan dengan label yang mudah dibedakan.
- Tampilkan konfirmasi sebelum tindakan penting seperti menyetujui atau menolak laporan.
- Tampilkan pesan sukses/gagal dan kesalahan validasi secara jelas.
- Hindari tampilan yang terlalu ramai; utamakan informasi yang dibutuhkan tiap role.

### Form laporan pelanggaran

Field minimum:
1. Siswa.
2. Jenis pelanggaran.
3. Kategori (terisi dari jenis pelanggaran).
4. Poin default (ditampilkan dari jenis pelanggaran).
5. Tanggal dan waktu kejadian.
6. Lokasi kejadian.
7. Deskripsi/kronologi.
8. Bukti (opsional, dapat lebih dari satu file).

Poin yang tampil pada form merupakan nilai master. Nilai historis final disimpan ke `poin_diberikan` ketika laporan disetujui.

---

## 11. Rekomendasi Struktur Kode Laravel

Contoh pengelompokan yang dapat digunakan developer:

```text
app/
  Models/
    Pengguna.php
    Siswa.php
    Guru.php
    Kelas.php
    TataTertib.php
    JenisPelanggaran.php
    Pelanggaran.php
    BuktiPelanggaran.php
    TindakLanjut.php
    PerkembanganSikap.php
  Http/
    Controllers/
      Admin/
      Guru/
      Siswa/
    Requests/
      StorePelanggaranRequest.php
      VerifyPelanggaranRequest.php
  Policies/
  Services/
    PelanggaranService.php
    PerhitunganPoinService.php
database/
  migrations/
  seeders/
resources/
  views/
    layouts/
    admin/
    guru/
    siswa/
routes/
  web.php
```

Struktur ini adalah saran, bukan kewajiban. Developer dapat menyesuaikan pola controller/service/repository selama logika bisnis tetap terpisah dan mudah diuji.

### Model dan relasi Eloquent yang perlu dibuat

- `Siswa` belongsTo `Pengguna`, belongsTo `Kelas`; hasMany `Pelanggaran`, hasMany `PerkembanganSikap`.
- `Guru` belongsTo `Pengguna`.
- `Kelas` hasMany `Siswa`.
- `JenisPelanggaran` belongsTo `TataTertib`; hasMany `Pelanggaran`.
- `TataTertib` hasMany `JenisPelanggaran`.
- `Pelanggaran` belongsTo `Siswa`, `JenisPelanggaran`, `pelapor` (Pengguna), dan `validator` (Pengguna); hasMany `BuktiPelanggaran` dan `TindakLanjut`.
- `BuktiPelanggaran` belongsTo `Pelanggaran` dan `uploadedBy` (Pengguna).
- `TindakLanjut` belongsTo `Pelanggaran` dan `penanggungJawab` (Pengguna); hasMany `PerkembanganSikap`.
- `PerkembanganSikap` belongsTo `Siswa`, `TindakLanjut` (nullable), dan `penilai` (Pengguna).

Pastikan relasi dengan lebih dari satu foreign key ke model yang sama diberi nama relasi dan foreign key secara eksplisit, misalnya `pelapor()` dan `validator()`.

---

## 12. Keamanan, Privasi, dan Validasi

1. Simpan password menggunakan hashing bawaan Laravel; jangan menyimpan password asli.
2. Terapkan middleware/permission untuk setiap route berdasarkan role.
3. Terapkan policy untuk membatasi akses riwayat siswa dan bukti.
4. Validasi semua input di backend menggunakan Form Request atau validator Laravel.
5. Batasi tipe dan ukuran unggahan bukti.
6. Simpan bukti sensitif di private storage dan layani melalui endpoint yang memeriksa izin.
7. Gunakan CSRF protection bawaan Laravel untuk form web.
8. Gunakan database transaction pada proses verifikasi yang mengubah status dan snapshot poin.
9. Catat siapa yang membuat, memverifikasi, dan menilai jika diperlukan untuk audit.
10. Hindari hard delete pada laporan resmi; gunakan status/nonaktif atau soft delete dengan kebijakan yang jelas.
11. Batasi informasi sensitif siswa hanya kepada pihak yang berwenang.
12. Jangan tampilkan rekap seluruh siswa kepada akun siswa.

---

## 13. Data Awal dan Seeder

Siapkan seeder untuk:
- Akun admin awal bagian Kesiswaan/BK.
- Role `admin`, `guru`, dan `siswa`.
- Permission sesuai kebutuhan.
- Data kelas awal.
- Data tata tertib dan jenis pelanggaran awal setelah daftar resmi diperoleh dari sekolah.

Jangan mengarang daftar aturan atau nilai poin final. Data tersebut harus mengikuti dokumen resmi sekolah. Password akun awal harus diganti setelah instalasi dan tidak boleh ditulis permanen di repository publik.

---

## 14. Tahapan Pengerjaan yang Disarankan

### Tahap 1 — Fondasi

- Membuat project Laravel 13.
- Mengatur database dan environment.
- Membuat autentikasi.
- Memasang dan mengonfigurasi Spatie Permission.
- Membuat role dan permission.

### Tahap 2 — Master data dan ERD

- Membuat migration dan model.
- Membuat relasi Eloquent.
- Membuat seeder.
- Membuat CRUD pengguna, siswa, guru, kelas, tata tertib, dan jenis pelanggaran.

### Tahap 3 — Pelaporan dan verifikasi

- Membuat form laporan.
- Membuat pencarian siswa.
- Membuat unggah bukti.
- Membuat daftar laporan dan filter.
- Membuat proses setujui/tolak beserta validasi dan snapshot poin.

### Tahap 4 — Poin dan tindak lanjut

- Membuat riwayat pelanggaran siswa.
- Membuat perhitungan total poin.
- Membuat modul tindak lanjut.
- Membuat status proses tindak lanjut.

### Tahap 5 — Perkembangan sikap

- Membuat form penilaian berkala.
- Membuat riwayat perkembangan per siswa.
- Membatasi akses catatan sesuai kewenangan.

### Tahap 6 — Dashboard, pengujian, dan penyempurnaan

- Membuat dashboard per role.
- Membuat rekap dasar.
- Menguji hak akses, validasi, status, dan perhitungan poin.
- Menguji tampilan responsif.
- Menyiapkan backup dan deployment.

---

## 15. Skenario Pengujian Minimum

1. Siswa hanya dapat melihat data miliknya.
2. Guru dapat membuat laporan dengan siswa dan jenis pelanggaran yang valid.
3. Laporan baru memiliki status `menunggu`.
4. Laporan `menunggu` tidak menambah total poin.
5. Laporan yang disetujui menyimpan `validator_id`, `tanggal_verifikasi`, dan snapshot `poin_diberikan`.
6. Laporan yang ditolak wajib memiliki alasan dan tidak menambah poin.
7. Perubahan nilai poin master tidak mengubah snapshot laporan lama.
8. Laporan dapat memiliki lebih dari satu bukti.
9. File bukti tidak dapat diakses oleh pengguna yang tidak berwenang.
10. Laporan dapat memiliki tindak lanjut dengan status terpisah.
11. Perkembangan sikap dapat dicatat berkali-kali untuk siswa yang sama.
12. Admin dapat melihat rekap seluruh siswa; siswa tidak dapat.
13. Kejadian di luar sekolah dapat dicatat, tetapi harus diverifikasi kesesuaiannya dengan kebijakan sekolah.
14. Akun tanpa permission tidak dapat menjalankan endpoint terlarang meskipun mencoba mengakses URL secara langsung.

---

## 16. Hal yang Harus Dikonfirmasi kepada Sekolah

Sebelum implementasi final, developer perlu meminta keputusan sekolah mengenai:

1. Apakah siswa boleh melaporkan pelanggaran yang dilakukan siswa lain?
2. Apakah guru boleh langsung menyetujui laporan atau semua laporan harus diverifikasi Kesiswaan/BK?
3. Daftar resmi tata tertib, jenis pelanggaran, kategori, dan poin.
4. Batas poin untuk peringatan, pembinaan, atau pemanggilan orang tua.
5. Jenis tindak lanjut yang berlaku dan siapa yang berwenang menanganinya.
6. Apakah siswa boleh melihat total poin, detail riwayat, tindak lanjut, dan catatan perkembangan sikap?
7. Berapa lama bukti dan riwayat harus disimpan?
8. Apakah bukti berupa foto saja atau juga video/dokumen?
9. Apakah guru hanya dapat melihat siswa tertentu (misalnya kelas/wali kelasnya) atau seluruh siswa?
10. Apakah sekolah membutuhkan tanda tangan/cetak surat resmi pada tahap MVP?

---

## 17. Ringkasan Alur ERD untuk Presentasi

Penjelasan singkat:

1. **Pengguna** menyimpan akun untuk siswa, guru, dan admin.
2. **Siswa** menyimpan data akademik siswa dan terhubung ke akun pengguna serta kelas.
3. **Tata tertib** menjadi dasar **jenis pelanggaran** beserta kategori dan poinnya.
4. Ketika terjadi pelanggaran, guru atau pengguna yang berwenang membuat data pada **pelanggaran** dengan memilih siswa dan jenis pelanggaran.
5. Laporan dapat memiliki **bukti pelanggaran**, lalu diperiksa admin Kesiswaan/BK.
6. Jika disetujui, poin dicatat dan dihitung pada total poin siswa.
7. Setelah itu, sekolah membuat **tindak lanjut** untuk pembinaan.
8. Hasil pembinaan dipantau melalui **perkembangan sikap** yang dicatat berkala oleh guru/BK.

Dengan demikian, database menghubungkan identitas siswa, aturan sekolah, laporan, bukti, tindak lanjut, dan perkembangan sikap dalam satu alur.

---

## 18. Catatan Keputusan Desain

- Tidak ada tabel `admin` khusus. Admin adalah akun `pengguna` dengan role `admin`.
- Tabel `siswa` berbeda dari `pengguna`: profil akademik berbeda dari akun login.
- Tabel `tata_tertib` berelasi dengan `jenis_pelanggaran`; aturan menjadi dasar jenis pelanggaran.
- Tabel `sanksi` tidak perlu dibuat terpisah jika kebutuhan sudah tercakup dalam `tindak_lanjut`. Gunakan satu istilah dan satu tabel agar tidak terjadi duplikasi konsep.
- `perkembangan_sikap` adalah tabel terpisah karena satu siswa dapat memiliki banyak catatan penilaian dari waktu ke waktu.
- Poin hanya dihitung dari laporan yang disetujui dan memakai snapshot `poin_diberikan`.
- Spatie Permission mengelola role/permission; jangan membuat sistem role kedua yang bertentangan.
- Detail aturan, kategori, poin, dan ambang batas harus mengikuti keputusan resmi sekolah.

**Dokumen ini menjadi acuan awal implementasi.** Developer tetap perlu mengonfirmasi keputusan kebijakan sekolah pada Bagian 16 sebelum menetapkan aturan final di kode.
