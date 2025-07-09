<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class status_signer extends Model
{
    use HasFactory;
    protected $table = 'status_signers';
    protected $fillable = [
        'transaksi_peminjaman_id',
        'id_signer',
        'status',
    ];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that signed the status.
     */
    public function signer()
    {
        return $this->belongsTo(User::class, 'id_signer');
    }

}
