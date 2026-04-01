<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bank_soals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Konten Soal
            $table->text('pertanyaan');
            $table->enum('jenis', [
                'Pilihan Ganda',
                'Benar/Salah',
                'Isian Singkat',
                'Esai Pendek',
            ])->default('Pilihan Ganda');
            $table->enum('level', ['Mudah', 'Sedang', 'Sulit'])->default('Sedang');

            // Jawaban
            $table->json('opsi')->nullable()
                ->comment('Array opsi A-D untuk Pilihan Ganda');
            $table->tinyInteger('jawaban_idx')->nullable()
                ->comment('Index jawaban benar untuk PG (0-3)');
            $table->text('jawaban')->nullable()
                ->comment('Teks jawaban untuk Benar/Salah, Isian Singkat, Esai');
            $table->text('penjelasan')->nullable();

            // Metadata
            $table->string('mapel', 60)->default('Umum');
            $table->string('kelas', 20)->default('VII');
            $table->enum('kurikulum', ['Kurikulum Merdeka', 'K13 Revisi', 'Keduanya'])
                ->default('Kurikulum Merdeka');
            $table->string('color', 20)->default('#c8401a')
                ->comment('Warna kartu soal untuk tampilan UI');

            // Sumber
            $table->enum('sumber', ['ai_generated', 'manual'])->default('ai_generated');
            $table->string('topik', 120)->nullable()
                ->comment('Topik/materi asal soal di-generate');

            $table->timestamps();
            $table->softDeletes();

            // Indexes untuk filtering
            $table->index(['user_id', 'mapel']);
            $table->index(['user_id', 'jenis']);
            $table->index(['user_id', 'level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bank_soals');
    }
};