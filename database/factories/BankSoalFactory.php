<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BankSoal>
 */
class BankSoalFactory extends Factory
{
    private array $mapelList = [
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
    ];

    private array $topikPerMapel = [
        'Matematika' => ['Pecahan', 'Persamaan Linear', 'Geometri', 'Statistika', 'Bilangan Bulat'],
        'IPA (Sains)' => ['Fotosintesis', 'Sistem Tata Surya', 'Ekosistem', 'Gerak Benda', 'Sel'],
        'IPS' => ['Revolusi Industri', 'Peta dan Atlas', 'Keragaman Budaya', 'Perdagangan'],
        'Bahasa Indonesia' => ['Teks Prosedur', 'Cerpen', 'Teks Eksposisi', 'Puisi', 'Drama'],
        'Bahasa Inggris' => ['Present Tense', 'Simple Past', 'Descriptive Text', 'Narrative Text'],
        'PKn / PPKn' => ['Pancasila', 'UUD 1945', 'Hak dan Kewajiban', 'Demokrasi'],
    ];

    private array $colorList = ['#c8401a', '#1e7a6e', '#c9a227', '#5a4fcf', '#2d7dd2', '#e87d2b'];

    public function definition(): array
    {
        $jenis = $this->faker->randomElement(['Pilihan Ganda', 'Benar/Salah', 'Isian Singkat', 'Esai Pendek']);
        $mapel = $this->faker->randomElement($this->mapelList);
        $topik = isset($this->topikPerMapel[$mapel])
            ? $this->faker->randomElement($this->topikPerMapel[$mapel])
            : 'Umum';

        $opsi = null;
        $jawabanIdx = null;
        $jawaban = null;

        if ($jenis === 'Pilihan Ganda') {
            $jawabanIdx = $this->faker->numberBetween(0, 3);
            $opsi = [
                'Pilihan A — ' . $this->faker->sentence(4),
                'Pilihan B — ' . $this->faker->sentence(4),
                'Pilihan C — ' . $this->faker->sentence(4),
                'Pilihan D — ' . $this->faker->sentence(4),
            ];
            $opsi[$jawabanIdx] = 'Pilihan ' . ['A', 'B', 'C', 'D'][$jawabanIdx] . ' — ini adalah jawaban yang benar';
            $jawaban = ['A', 'B', 'C', 'D'][$jawabanIdx];
        } elseif ($jenis === 'Benar/Salah') {
            $jawaban = $this->faker->randomElement(['Benar', 'Salah']);
        } elseif ($jenis === 'Isian Singkat') {
            $jawaban = $this->faker->words(3, true);
        } else {
            $jawaban = $this->faker->paragraph(2);
        }

        return [
            'user_id' => User::factory(),
            'pertanyaan' => 'Berdasarkan materi "' . $topik . '", ' . $this->faker->sentence(10) . '?',
            'jenis' => $jenis,
            'level' => $this->faker->randomElement(['Mudah', 'Sedang', 'Sulit']),
            'opsi' => $opsi,
            'jawaban_idx' => $jawabanIdx,
            'jawaban' => $jawaban,
            'penjelasan' => $this->faker->paragraph(1),
            'mapel' => $mapel,
            'kelas' => $this->faker->randomElement(['VII', 'VIII', 'IX']),
            'kurikulum' => $this->faker->randomElement(['Kurikulum Merdeka', 'K13 Revisi']),
            'color' => $this->faker->randomElement($this->colorList),
            'sumber' => $this->faker->randomElement(['ai_generated', 'manual']),
            'topik' => $topik,
        ];
    }

    /** State: Soal Pilihan Ganda */
    public function pilihanGanda(): static
    {
        return $this->state(function (array $attributes) {
            $idx = $this->faker->numberBetween(0, 3);
            $opsi = [
                'Pilihan A — ' . $this->faker->sentence(4),
                'Pilihan B — ' . $this->faker->sentence(4),
                'Pilihan C — ' . $this->faker->sentence(4),
                'Pilihan D — ' . $this->faker->sentence(4),
            ];
            $opsi[$idx] = 'Pilihan ' . ['A', 'B', 'C', 'D'][$idx] . ' — jawaban yang benar';
            return [
                'jenis' => 'Pilihan Ganda',
                'opsi' => $opsi,
                'jawaban_idx' => $idx,
                'jawaban' => ['A', 'B', 'C', 'D'][$idx],
            ];
        });
    }

    /** State: Soal dari Matematika */
    public function matematika(): static
    {
        return $this->state(fn(array $attributes) => [
            'mapel' => 'Matematika',
            'topik' => $this->faker->randomElement(['Pecahan', 'Geometri', 'Statistika']),
        ]);
    }

    /** State: Soal buatan manual */
    public function manual(): static
    {
        return $this->state(fn(array $attributes) => ['sumber' => 'manual']);
    }
}