<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class stok extends Model
{
    use HasFactory;
    protected $table = 'stoks';
    protected $fillable = [
        'produk_id',
        'jumlah',
    ];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    /**
     * Get the product associated with the stock.
     */
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}