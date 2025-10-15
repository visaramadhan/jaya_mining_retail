<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipeProdukModel extends Model
{
    use HasFactory;

    protected $table = 'tipe_produk';

    public function produk()
    {
        return $this->hasMany(ProdukModel::class, 'tipe_produk_id');
    }

    public function brand()
    {
        return $this->belongsTo(BrandProdukModel::class, 'brand_produk_id');
    }
}
