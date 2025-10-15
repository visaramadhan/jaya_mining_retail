<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricelistJualModel extends Model
{
    use HasFactory;
    protected $table = 'pricelist_jual';
    protected $fillable = [
        'harga_min',
        'harga_max',
    ];

    public function alat_produk()
    {
        return $this->belongsTo('App\Models\AlatProdukModel', 'alat_produk_id');
    }
}

