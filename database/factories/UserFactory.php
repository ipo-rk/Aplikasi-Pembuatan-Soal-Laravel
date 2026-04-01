<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    // Data Indonesia yang konsisten dengan SMP Bethani
    private array $namaGuru = [
        'Ibu Maria Yuliana',
        'Pak Budi Santoso',
        'Ibu Sari Matematika',
        'Pak Ahmad Fauzi',
        'Ibu Rini Puspitasari',
        'Pak Dedi Kurniawan',
        'Ibu Eka Wulandari',
        'Pak Fajar Nugroho',
        'Ibu Gita Permatasari',
        'Pak Hendra Setiawan',
    ];

    private array $jabatanList = [
        'Guru Tetap (PNS/PPPK)',
        'Guru Honorer',
        'Guru GTT',
        'Kepala Sekolah',
        'Waka Kurikulum',
    ];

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

    private array $avatarOptions = [
        ['bg' => 'var(--accent)', 'emoji' => '👩‍🏫'],
        ['bg' => '#1e7a6e', 'emoji' => '👨‍🏫'],
        ['bg' => '#c9a227', 'emoji' => '👩‍💻'],
        ['bg' => '#5a4fcf', 'emoji' => '👨‍💻'],
        ['bg' => '#0d1117', 'emoji' => '🎓'],
        ['bg' => '#2d7dd2', 'emoji' => '📚'],
    ];

    public function definition(): array
    {
        $nama = $this->faker->randomElement($this->namaGuru);
        $avatar = $this->faker->randomElement($this->avatarOptions);
        $mapel = $this->faker->randomElements($this->mapelList, $this->faker->numberBetween(1, 3));
        $kelas = $this->faker->randomElements(['VII A', 'VII B', 'VIII A', 'VIII B', 'IX A', 'IX B'], 2);

        return [
            'nama' => $nama,
            'username' => Str::slug(strtolower($nama), '.'),
            'nip' => $this->faker->numerify('####################'),
            'email' => $this->faker->unique()->safeEmail(),
            'hp' => '08' . $this->faker->numerify('#########'),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'pin' => '1234',
            'jabatan' => $this->faker->randomElement($this->jabatanList),
            'gender' => $this->faker->randomElement(['L', 'P']),
            'pengalaman' => $this->faker->randomElement(['< 1 tahun', '1 - 5 tahun', '6 - 10 tahun']),
            'bio' => $this->faker->sentence(10),
            'avatar' => $avatar['bg'],
            'avatar_emoji' => $avatar['emoji'],
            'mapel' => $mapel,
            'kelas' => $kelas,
            'kurikulum' => $this->faker->randomElement(['Kurikulum Merdeka', 'K13 Revisi']),
            'total_soal_dibuat' => $this->faker->numberBetween(0, 200),
            'last_login_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'is_active' => true,
            'remember_token' => Str::random(10),
        ];
    }

    /** State: Guru Demo Matematika (sesuai frontend) */
    public function demoMath(): static
    {
        return $this->state(fn(array $attributes) => [
            'nama' => 'Ibu Sari Matematika',
            'email' => 'math@bethani.sch.id',
            'username' => 'bu.sari',
            'password' => Hash::make('demo123'),
            'jabatan' => 'Guru Tetap (PNS/PPPK)',
            'nip' => '198501012010012001',
            'avatar' => 'var(--accent)',
            'avatar_emoji' => '👩‍🏫',
            'mapel' => ['Matematika'],
            'kelas' => ['VII A', 'VII B', 'VIII A'],
        ]);
    }

    /** State: Guru Demo IPA (sesuai frontend) */
    public function demoIpa(): static
    {
        return $this->state(fn(array $attributes) => [
            'nama' => 'Pak Budi Sains',
            'email' => 'ipa@bethani.sch.id',
            'username' => 'pak.budi',
            'password' => Hash::make('demo123'),
            'jabatan' => 'Guru Tetap (PNS/PPPK)',
            'nip' => '198703152011011003',
            'avatar' => '#1e7a6e',
            'avatar_emoji' => '👨‍🏫',
            'mapel' => ['IPA (Sains)'],
            'kelas' => ['VII A', 'VIII B', 'IX A'],
        ]);
    }

    /** State: Admin / Kepala Sekolah */
    public function admin(): static
    {
        return $this->state(fn(array $attributes) => [
            'nama' => 'Admin SoalAI',
            'email' => 'admin@bethani.sch.id',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'jabatan' => 'Kepala Sekolah',
            'avatar' => '#5a4fcf',
            'avatar_emoji' => '🎓',
            'mapel' => [],
            'kelas' => [],
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}