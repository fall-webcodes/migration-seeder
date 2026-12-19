<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Memperbaiki database yang sebelumnya sudah menjalankan migrasi lama
 * (tabel bernama "permintaan_reset") supaya sesuai dengan model LupaPassword
 * yang memakai tabel "lupa_password". Aman dijalankan berulang.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('lupa_password')) {
            return;
        }

        if (Schema::hasTable('permintaan_reset')) {
            Schema::rename('permintaan_reset', 'lupa_password');

            return;
        }

        Schema::create('lupa_password', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('status')->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Sengaja kosong: tabel dihapus oleh migrasi pembuatnya.
    }
};
