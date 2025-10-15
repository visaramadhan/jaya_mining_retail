<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricelistSewaModel extends Model
{
    use HasFactory;
    protected $table = 'pricelist_sewa';
    protected $fillable = [
        'harga_harian_min',
        'harga_harian_max',
        'harga_mingguan_min',
        'harga_mingguan_max',
        'harga_bulanan_min',
        'harga_bulanan_max',
    ];

    public function alat_produk()
    {
        return $this->belongsTo('App\Models\AlatProdukModel', 'alat_produk_id');
    }
}
