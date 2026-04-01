<?php

namespace Database\Seeders;

use App\Models\BankSoal;
use App\Models\User;
use Illuminate\Database\Seeder;

class BankSoalSeeder extends Seeder
{
    /**
     * Soal contoh statis yang konsisten dengan SMP YPPGI Bethani Bomou.
     */
    private array $soalContoh = [
        // MATEMATIKA ──
        [
            'mapel' => 'Matematika',
            'kelas' => 'VII',
            'kurikulum' => 'Kurikulum Merdeka',
            'jenis' => 'Pilihan Ganda',
            'level' => 'Sedang',
            'topik' => 'Pecahan',
            'pertanyaan' => 'Hasil dari 3/4 + 1/2 adalah…',
            'opsi' => ['5/4', '4/6', '1', '1/4'],
            'jawaban_idx' => 0,
            'jawaban' => 'A',
            'penjelasan' => '3/4 + 1/2 = 3/4 + 2/4 = 5/4',
            'color' => '#c8401a',
        ],
        [
            'mapel' => 'Matematika',
            'kelas' => 'VII',
            'kurikulum' => 'Kurikulum Merdeka',
            'jenis' => 'Isian Singkat',
            'level' => 'Mudah',
            'topik' => 'Bilangan Bulat',
            'pertanyaan' => 'Nilai dari |-15| + |7| adalah…',
            'opsi' => null,
            'jawaban_idx' => null,
            'jawaban' => '22',
            'penjelasan' => 'Nilai mutlak |-15| = 15 dan |7| = 7, sehingga 15 + 7 = 22.',
            'color' => '#c8401a',
        ],
        [
            'mapel' => 'Matematika',
            'kelas' => 'VIII',
            'kurikulum' => 'Kurikulum Merdeka',
            'jenis' => 'Benar/Salah',
            'level' => 'Sedang',
            'topik' => 'Persamaan Linear',
            'pertanyaan' => 'Persamaan 2x + 4 = 10 memiliki solusi x = 3.',
            'opsi' => null,
            'jawaban_idx' => null,
            'jawaban' => 'Benar',
            'penjelasan' => '2x = 10 - 4 = 6, sehingga x = 3. Pernyataan benar.',
            'color' => '#c8401a',
        ],

        // IPA ──
        [
            'mapel' => 'IPA (Sains)',
            'kelas' => 'VII',
            'kurikulum' => 'Kurikulum Merdeka',
            'jenis' => 'Pilihan Ganda',
            'level' => 'Mudah',
            'topik' => 'Fotosintesis',
            'pertanyaan' => 'Zat yang dihasilkan oleh tumbuhan melalui proses fotosintesis adalah…',
            'opsi' => ['CO₂ dan air', 'Glukosa dan oksigen', 'Protein dan lemak', 'Klorofil dan air'],
            'jawaban_idx' => 1,
            'jawaban' => 'B',
            'penjelasan' => 'Fotosintesis menghasilkan glukosa (C₆H₁₂O₆) dan oksigen (O₂) dari CO₂ dan air dengan bantuan cahaya matahari.',
            'color' => '#1e7a6e',
        ],
        [
            'mapel' => 'IPA (Sains)',
            'kelas' => 'VIII',
            'kurikulum' => 'K13 Revisi',
            'jenis' => 'Esai Pendek',
            'level' => 'Sulit',
            'topik' => 'Ekosistem',
            'pertanyaan' => 'Jelaskan perbedaan antara rantai makanan dan jaring-jaring makanan dalam suatu ekosistem!',
            'opsi' => null,
            'jawaban_idx' => null,
            'jawaban' => 'Rantai makanan adalah urutan makan dan dimakan yang linear, sedangkan jaring-jaring makanan adalah kumpulan beberapa rantai makanan yang saling berhubungan.',
            'penjelasan' => 'Jaring-jaring makanan lebih kompleks karena satu organisme dapat menjadi mangsa bagi beberapa predator.',
            'color' => '#1e7a6e',
        ],

        // BAHASA INDONESIA ──
        [
            'mapel' => 'Bahasa Indonesia',
            'kelas' => 'VII',
            'kurikulum' => 'Kurikulum Merdeka',
            'jenis' => 'Pilihan Ganda',
            'level' => 'Sedang',
            'topik' => 'Teks Prosedur',
            'pertanyaan' => 'Ciri utama teks prosedur adalah…',
            'opsi' => [
                'Bersifat imajinatif dan menghibur',
                'Menggunakan kalimat perintah dan langkah-langkah berurutan',
                'Berisi pendapat dan argumen',
                'Menggambarkan suatu objek secara detail',
            ],
            'jawaban_idx' => 1,
            'jawaban' => 'B',
            'penjelasan' => 'Teks prosedur menggunakan kalimat imperatif (perintah) dan menyajikan langkah-langkah secara berurutan untuk mencapai tujuan tertentu.',
            'color' => '#c9a227',
        ],

        // IPS ──
        [
            'mapel' => 'IPS',
            'kelas' => 'IX',
            'kurikulum' => 'K13 Revisi',
            'jenis' => 'Pilihan Ganda',
            'level' => 'Sulit',
            'topik' => 'Revolusi Industri',
            'pertanyaan' => 'Revolusi Industri pertama kali berkembang di negara…',
            'opsi' => ['Prancis', 'Jerman', 'Inggris', 'Amerika Serikat'],
            'jawaban_idx' => 2,
            'jawaban' => 'C',
            'penjelasan' => 'Revolusi Industri dimulai di Inggris sekitar tahun 1760-an, dipicu oleh penemuan mesin uap oleh James Watt.',
            'color' => '#2d7dd2',
        ],

        // BAHASA INGGRIS ──
        [
            'mapel' => 'Bahasa Inggris',
            'kelas' => 'VII',
            'kurikulum' => 'Kurikulum Merdeka',
            'jenis' => 'Isian Singkat',
            'level' => 'Mudah',
            'topik' => 'Present Tense',
            'pertanyaan' => 'She ___ (go) to school every day. (Isi dengan bentuk yang tepat)',
            'opsi' => null,
            'jawaban_idx' => null,
            'jawaban' => 'goes',
            'penjelasan' => 'Untuk subjek orang ketiga tunggal (She/He/It) dalam Simple Present Tense, kata kerja diberi akhiran -s atau -es.',
            'color' => '#e87d2b',
        ],
    ];

    public function run(): void
    {
        // Ambil user demo
        $userMath = User::where('email', 'math@bethani.sch.id')->first();
        $userIpa = User::where('email', 'ipa@bethani.sch.id')->first();

        if (!$userMath || !$userIpa) {
            $this->command->warn('User demo tidak ditemukan. Jalankan UserSeeder terlebih dahulu.');
            return;
        }

        foreach ($this->soalContoh as $soal) {
            // Tentukan user berdasarkan mapel
            $userId = in_array($soal['mapel'], ['Matematika', 'Bahasa Indonesia', 'IPS', 'Bahasa Inggris'])
                ? $userMath->id
                : $userIpa->id;

            BankSoal::create(array_merge($soal, [
                'user_id' => $userId,
                'sumber' => 'ai_generated',
            ]));
        }

        $this->command->info('✅ ' . count($this->soalContoh) . ' soal contoh berhasil di-seed ke bank soal.');

        // Tambah soal acak untuk user lain
        $otherUsers = User::whereNotIn('email', ['math@bethani.sch.id', 'ipa@bethani.sch.id'])
            ->take(5)->get();

        foreach ($otherUsers as $user) {
            BankSoal::factory(5)->create(['user_id' => $user->id]);
        }

        $this->command->info('✅ Soal acak untuk guru lainnya berhasil dibuat.');
    }
}