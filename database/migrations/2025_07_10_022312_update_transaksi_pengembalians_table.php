<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('transaksi_pengembalians', function (Blueprint $table) {
            $table->unsignedBigInteger('id_peminjaman')->after('id');
            $table->date('tanggal_kembali')->nullable();
            $table->string('kondisi')->nullable();
            $table->enum('status', ['lengkap', 'rusak', 'hilang'])->default('lengkap');

            $table->foreign('id_peminjaman')->references('id')->on('transaksi_peminjamans')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::table('transaksi_pengembalians', function (Blueprint $table) {
            $table->dropForeign(['id_peminjaman']);
            $table->dropColumn(['id_peminjaman', 'tanggal_kembali', 'kondisi', 'status']);
        });
    }
};

