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
        Schema::create('status_signers', function (Blueprint $table) {
            $table->id();
            $table->string('id_signer'); // Personal number of the signer
            $table->foreign('id_signer')->references('personal_number')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('id_peminjaman')->nullable(); // Foreign key to the peminjaman transaction
            $table->foreign('id_peminjaman')
                ->references('id')->on('transaksi_peminjamans')
                ->onDelete('cascade');
            $table->date('tanggal_signer'); 
            $table->enum('status', ['disetujui', 'ditolak']);
            $table->string('alasan_ditolak')->nullable(); // Alasan jika status adalah 'ditolak'
            $table->string('no_surat')->nullable(); // Nomor surat jika status adalah 'disetujui'
            $table->string('file_surat')->nullable(); // File surat jika status adalah 'disetujui'
            $table->string('keterangan')->nullable(); // Keterangan tambahan jika diperlukan
            $table->string('no_register')->nullable(); // Nomor register jika diperlukan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('status_signers');
    }
};
