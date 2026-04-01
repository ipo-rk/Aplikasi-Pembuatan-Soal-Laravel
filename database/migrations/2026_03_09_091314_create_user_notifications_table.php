<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('title', 150);
            $table->text('body')->nullable();
            $table->enum('type', [
                'generate_complete',
                'bank_saved',
                'welcome',
                'system',
                'tips',
            ])->default('system');
            $table->boolean('is_read')->default(false);
            $table->json('data')->nullable()
                ->comment('Data tambahan, misalnya link atau jumlah soal');

            $table->timestamps();

            $table->index(['user_id', 'is_read']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_notifications');
    }
};