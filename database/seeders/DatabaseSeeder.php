<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Urutan penting: User → BankSoal → GenerateHistory
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            BankSoalSeeder::class,
            GenerateHistorySeeder::class,
        ]);

        $this->command->info('');
        $this->command->info('🎉 SoalAI database seeding selesai!');
        $this->command->info('─────────────────────────────────────');
        $this->command->info('Demo accounts:');
        $this->command->info('  📐 Guru Matematika : math@bethani.sch.id / demo123');
        $this->command->info('  🔬 Guru IPA        : ipa@bethani.sch.id  / demo123');
        $this->command->info('  🎓 Admin           : admin@bethani.sch.id / admin123');
        $this->command->info('─────────────────────────────────────');
    }
}