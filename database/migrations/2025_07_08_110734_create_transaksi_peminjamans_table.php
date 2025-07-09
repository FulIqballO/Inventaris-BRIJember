<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksi_peminjamans', function (Blueprint $table) {
            $table->id();
            $table->string('id_peminjam');
            $table->foreign('id_peminjam')->references('personal_number')->on('users')->onDelete('cascade');
            $table->foreignId('id_produk')
                ->constrained('produks')
                ->onDelete('cascade');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali')->nullable();
            $table->integer('status'); // 0 = pending, 1 = checker, 2 = signer, 3 = selesai
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_peminjamans');
    }
};
