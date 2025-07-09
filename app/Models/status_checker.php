<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class status_checker extends Model
{
    use HasFactory;
    protected $table = 'status_checkers';
    protected $fillable = [
        'id_checker',
        'id_peminjaman',
        'tanggal_checker',
        'status',
        'alasan_ditolak', // Alasan jika status adalah 'ditolak'
    ];
    protected $casts = [
        'tanggal_checker' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that checked the status.
     */
    public function checker()
    {
        return $this->belongsTo(User::class, 'id_checker');
    }
    /**
     * Get the transaction that was checked.
     */
    public function transaction()
    {
        return $this->belongsTo(transaksi_peminjamans::class, 'id_peminjaman');
    }
}