<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlatProdukModel extends Model
{
    use HasFactory;

    protected $table = 'alat_produk';

    protected $fillable = [
        'alat',
    ];

    public function produk()
    {
        return $this->hasMany('App\Models\ProdukModel', 'alat_produk_id');
    }

    public function pricelist_sewa()
    {
        return $this->hasOne('App\Models\PricelistSewaModel', 'alat_produk_id');
    }

    public function pricelist_jual()
    {
        return $this->hasOne('App\Models\PricelistJualModel', 'alat_produk_id');
    }

}
