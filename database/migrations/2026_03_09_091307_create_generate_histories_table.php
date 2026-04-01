<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('generate_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('icon', 10)->default('📝');
            $table->string('judul');
            $table->string('meta')->nullable();
            $table->string('mapel')->nullable();
            $table->string('kelas', 20)->nullable();
            $table->string('kurikulum')->nullable();
            $table->string('level', 20)->nullable();
            $table->string('topik')->nullable();
            $table->json('jenis_soal')->nullable();
            $table->string('bahasa', 5)->default('id');
            $table->integer('jml_soal')->default(0);
            $table->json('soal_data')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('generate_histories');
    }
};