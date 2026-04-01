<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Bahasa & Tampilan
            $table->enum('bahasa', ['id', 'en'])->default('id');
            $table->enum('theme', ['light', 'dark'])->default('light');
            $table->enum('bahasa_soal_default', ['id', 'en'])->default('id');

            // Preferensi AI
            $table->enum('kurikulum_default', ['Kurikulum Merdeka', 'K13 Revisi', 'Keduanya'])
                ->default('Kurikulum Merdeka');
            $table->boolean('auto_penjelasan')->default(true)
                ->comment('Sertakan penjelasan otomatis tiap soal');
            $table->unsignedTinyInteger('default_jumlah')->default(10)
                ->comment('Jumlah soal default saat generator dibuka');
            $table->boolean('auto_save_bank')->default(false)
                ->comment('Simpan otomatis semua soal ke Bank Soal');

            // Notifikasi
            $table->boolean('notif_email')->default(true);
            $table->boolean('notif_push')->default(true);
            $table->boolean('notif_tips')->default(false);

            // Keamanan
            $table->boolean('two_fa')->default(false);

            $table->timestamps();

            $table->unique('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};