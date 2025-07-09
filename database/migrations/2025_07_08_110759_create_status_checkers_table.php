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
        Schema::create('status_checkers', function (Blueprint $table) {
            $table->id();
            $table->string('id_checker');
            $table->foreign('id_checker')->references('personal_number')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('id_peminjaman')->nullable();
            $table->foreign('id_peminjaman')
                ->references('id')->on('transaksi_peminjamans')
                ->onDelete('cascade');
            $table->date('tanggal_checker');
            $table->enum('status', ['disetujui', 'ditolak']);
            $table->string('alasan_ditolak')->nullable(); // Alasan jika status adalah 'ditolak'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('status_checkers');
    }
};
