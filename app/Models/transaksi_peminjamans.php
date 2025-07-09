<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class transaksi_peminjamans extends Model
{
    use HasFactory;

    protected $table = 'transaksi_peminjamans';
    protected $fillable = [
        'id_peminjam',
        'id_produk',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status', // 0 = pending, 1 = checker, 2 = signer, 3 = selesai
        'keterangan',
        'created_at',
        'updated_at',
    ];
    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that borrowed the product.
     */
    public function peminjam()
    {
        return $this->belongsTo(User::class, 'id_peminjam');
    }

    /**
     * Get the product that was borrowed.
     */
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
