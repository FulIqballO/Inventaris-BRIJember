<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class produk extends Model
{
    use HasFactory;
    protected $fillable = [
        'kategori_id',
        'nama_produk',
        'sn_produk',
        'no_spk',
        'no_register_bribox',
        'status_produk',
    ];
    protected $table = 'produks';

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    public function kategori()
    {
        return $this->belongsTo(kategori::class, 'kategori_id');
    }

}
