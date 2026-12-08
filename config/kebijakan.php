<?php

return [
    'guru_bisa_setujui' => env('KEBIJAKAN_GURU_SETUJUI', false),

    'izinkan_siswa_lapor' => env('KEBIJAKAN_SISWA_LAPOR', false),

    'siswa_lihat_poin' => env('KEBIJAKAN_SISWA_LIHAT_POIN', true),

    'siswa_lihat_perkembangan' => env('KEBIJAKAN_SISWA_LIHAT_PERKEMBANGAN', false),

    'batas_poin_peringatan' => env('KEBIJAKAN_BATAS_POIN', null),

    'bukti' => [
        'maksimum_kb' => env('KEBIJAKAN_BUKTI_MAKS_KB', 5120),
        'tipe' => ['jpg', 'jpeg', 'png', 'pdf'],
    ],

    'aspek_sikap' => [
        'Kedisiplinan',
        'Tanggung jawab',
        'Kepatuhan terhadap tata tertib',
    ],

    'hasil_perkembangan' => [
        'belum terlihat perubahan',
        'mulai menunjukkan perubahan',
        'berkembang baik',
    ],

    'jenis_tindak_lanjut' => [
        'Teguran lisan',
        'Teguran tertulis',
        'Pembinaan wali kelas',
        'Konseling BK',
        'Pertemuan dengan orang tua/wali',
    ],
];
