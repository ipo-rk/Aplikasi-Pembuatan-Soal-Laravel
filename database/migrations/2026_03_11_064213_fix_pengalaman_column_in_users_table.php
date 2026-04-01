<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Step 1: Ubah semua nilai lama → nilai baru sebelum ALTER kolom
        DB::table('users')->where('pengalaman', 'like', '%1%5%')->update(['pengalaman' => '1-5 tahun']);
        DB::table('users')->where('pengalaman', 'like', '%6%10%')->update(['pengalaman' => '6-10 tahun']);
        DB::table('users')->where('pengalaman', 'like', '%11%20%')->update(['pengalaman' => '11-20 tahun']);
        DB::table('users')->where('pengalaman', 'like', '%< 1%')
            ->orWhere('pengalaman', 'like', '%kurang%')->update(['pengalaman' => 'kurang dari 1 tahun']);
        DB::table('users')->where('pengalaman', 'like', '%> 20%')
            ->orWhere('pengalaman', 'like', '%lebih%')->update(['pengalaman' => 'lebih dari 20 tahun']);

        // Step 2: Ubah kolom dari ENUM → VARCHAR agar fleksibel & tidak truncate
        DB::statement("ALTER TABLE users MODIFY COLUMN pengalaman VARCHAR(50) NULL DEFAULT '1-5 tahun'");
    }

    public function down(): void
    {
        // Kembalikan ke ENUM jika rollback diperlukan
        DB::statement("ALTER TABLE users MODIFY COLUMN pengalaman ENUM(
            'kurang dari 1 tahun',
            '1-5 tahun',
            '6-10 tahun',
            '11-20 tahun',
            'lebih dari 20 tahun'
        ) NULL DEFAULT '1-5 tahun'");
    }
};