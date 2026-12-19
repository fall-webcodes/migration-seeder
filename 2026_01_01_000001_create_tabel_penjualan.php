<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('nama_menu');
            $table->string('kategori', 40);
            $table->unsignedInteger('harga');
            $table->string('deskripsi')->nullable();
            $table->boolean('status_tersedia')->default(true);
            $table->timestamps();
        });

        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->dateTime('tanggal_transaksi')->index();
            $table->unsignedInteger('total_harga');
            $table->string('metode_bayar', 10); // tunai | qris
            $table->unsignedInteger('nominal_bayar');
            $table->unsignedInteger('kembalian')->default(0);
            $table->string('status', 10)->default('selesai'); // selesai | batal
            $table->timestamps();
        });

        Schema::create('detail_transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksis')->cascadeOnDelete();
            $table->foreignId('menu_id')->nullable()->constrained('menus')->nullOnDelete();
            $table->string('nama_menu'); // salinan nama saat transaksi, supaya nota lama tetap utuh
            $table->unsignedSmallInteger('jumlah');
            $table->unsignedInteger('harga_satuan');
            $table->unsignedInteger('subtotal');
            $table->timestamps();
        });

        Schema::create('pemasukans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->nullable()->constrained('transaksis')->cascadeOnDelete();
            $table->date('tanggal')->index();
            $table->unsignedInteger('jumlah');
            $table->string('keterangan');
            $table->string('kategori', 40);
            $table->timestamps();
        });

        Schema::create('pengeluarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->date('tanggal')->index();
            $table->unsignedInteger('jumlah');
            $table->string('keterangan');
            $table->string('kategori', 40);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengeluarans');
        Schema::dropIfExists('pemasukans');
        Schema::dropIfExists('detail_transaksis');
        Schema::dropIfExists('transaksis');
        Schema::dropIfExists('menus');
    }
};
