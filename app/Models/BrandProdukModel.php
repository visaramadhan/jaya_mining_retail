<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrandProdukModel extends Model
{
    use HasFactory;

    protected $table = 'brand_produk';

    public function produk()
    {
        return $this->hasMany(ProdukModel::class, 'brand_produk_id');
    }

    public function tipe()
    {
        return $this->belongsTo(TipeProdukModel::class, 'tipe_produk_id');
    }
}
