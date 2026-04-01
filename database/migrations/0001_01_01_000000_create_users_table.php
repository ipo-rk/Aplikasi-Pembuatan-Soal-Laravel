<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Identitas Dasar
            $table->string('nama');
            $table->string('username')->unique()->nullable();
            $table->string('nip', 30)->nullable()->comment('NIP/NUPTK guru');
            $table->string('email')->unique();
            $table->string('hp', 20)->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('pin', 6)->nullable()->comment('PIN 4-6 digit untuk akses cepat');
            $table->rememberToken();

            // Profil Guru
            $table->enum('jabatan', [
                'Guru Tetap (PNS/PPPK)',
                'Guru Honorer',
                'Guru GTT',
                'Kepala Sekolah',
                'Waka Kurikulum',
            ])->default('Guru Honorer');
            $table->enum('gender', ['L', 'P'])->default('L');
            $table->enum('pengalaman', [
                '< 1 tahun',
                '1 - 5 tahun',
                '6 - 10 tahun',
                '11 - 20 tahun',
                '> 20 tahun',
            ])->default('1 - 5 tahun');
            $table->text('bio')->nullable();

            // Avatar
            $table->string('avatar', 50)->default('var(--accent)');
            $table->string('avatar_emoji', 10)->default('👩‍🏫');

            // Data Mengajar (JSON arrays)
            $table->json('mapel')->nullable()->comment('Mata pelajaran yang diajarkan');
            $table->json('kelas')->nullable()->comment('Kelas yang diajar');
            $table->enum('kurikulum', ['Kurikulum Merdeka', 'K13 Revisi', 'Keduanya'])
                ->default('Kurikulum Merdeka');

            // Statistik
            $table->unsignedInteger('total_soal_dibuat')->default(0);

            // Auth & Login
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};