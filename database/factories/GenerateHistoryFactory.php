<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GenerateHistory>
 */
class GenerateHistoryFactory extends Factory
{
    private array $iconList = ['📝', '📚', '🔬', '📐', '🌍', '🎨', '🔭', '💡'];

    private array $mapelList = [
        'Matematika',
        'IPA (Sains)',
        'IPS',
        'Bahasa Indonesia',
        'Bahasa Inggris',
        'PKn / PPKn',
    ];

    private array $topikList = [
        'Pecahan',
        'Fotosintesis',
        'Revolusi Industri',
        'Teks Prosedur',
        'Present Tense',
        'Ekosistem',
        'Geometri',
        'Statistika',
    ];

    public function definition(): array
    {
        $mapel = $this->faker->randomElement($this->mapelList);
        $topik = $this->faker->randomElement($this->topikList);
        $kelas = $this->faker->randomElement(['VII (Tujuh)', 'VIII (Delapan)', 'IX (Sembilan)']);
        $level = $this->faker->randomElement(['Mudah', 'Sedang', 'Sulit']);
        $jml = $this->faker->randomElement([5, 10, 15, 20]);
        $tanggal = $this->faker->dateTimeBetween('-60 days', 'now');

        return [
            'user_id' => User::factory(),
            'icon' => $this->faker->randomElement($this->iconList),
            'judul' => $topik . ' — ' . $tanggal->format('d/m/Y'),
            'meta' => $tanggal->format('d M Y, H:i'),
            'mapel' => $mapel,
            'kelas' => $kelas,
            'kurikulum' => $this->faker->randomElement(['Kurikulum Merdeka', 'K13 Revisi']),
            'level' => $level,
            'topik' => $topik,
            'jenis_soal' => $this->faker->randomElements(
                ['Pilihan Ganda', 'Benar/Salah', 'Isian Singkat', 'Esai Pendek'],
                $this->faker->numberBetween(1, 2)
            ),
            'bahasa' => 'id',
            'jml_soal' => $jml,
            'soal_data' => null, // isi saat generate nyata
            'created_at' => $tanggal,
            'updated_at' => $tanggal,
        ];
    }
}