<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelengkapanProdukModel extends Model
{
    use HasFactory;

    protected $table = 'kelengkapan_produk';

    public function produk()
    {
        return $this->belongsTo(ProdukModel::class, 'produk_id', 'id');
    }

    public function aksesoris()
    {
        return $this->belongsTo(AksesorisModel::class, 'aksesoris_id', 'id');
    }

}
