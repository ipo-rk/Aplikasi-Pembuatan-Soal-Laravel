<?php

/*
|──────────────────────────────────────────────────────────────────────────────
| SoalAI Application Configuration
|──────────────────────────────────────────────────────────────────────────────
*/

return [

    'school' => [
        'name' => env('SCHOOL_NAME', 'SMP YPPGI Bethani Bomou'),
        'address' => env('SCHOOL_ADDRESS', 'Kabupaten Deiyai, Papua Tengah'),
        'year' => env('ACADEMIC_YEAR', '2024/2025'),
    ],

    'generator' => [
        // Jumlah soal min-max
        'min_soal' => 5,
        'max_soal' => 30,

        // Batas karakter materi yang diinput
        'max_materi_chars' => 8000,

        // Jenis soal yang didukung
        'jenis_soal' => [
            'Pilihan Ganda',
            'Benar/Salah',
            'Isian Singkat',
            'Esai Pendek',
        ],

        // Level kesulitan & Taksonomi Bloom
        'levels' => [
            'Mudah' => ['bloom' => 'C1-C2', 'label' => 'Mengingat & Memahami'],
            'Sedang' => ['bloom' => 'C3-C4', 'label' => 'Mengaplikasikan & Menganalisis'],
            'Sulit' => ['bloom' => 'C5-C6', 'label' => 'Mengevaluasi & Mencipta'],
        ],
    ],

    'mapel' => [
        'Matematika',
        'IPA (Sains)',
        'IPS',
        'Bahasa Indonesia',
        'Bahasa Inggris',
        'PKn / PPKn',
        'Seni Budaya',
        'PJOK',
        'Prakarya',
        'TIK',
    ],

    'kurikulum' => [
        'Kurikulum Merdeka',
        'K13 Revisi',
        'Keduanya',
    ],

    'kelas' => [
        'VII (Tujuh)',
        'VIII (Delapan)',
        'IX (Sembilan)',
    ],

];