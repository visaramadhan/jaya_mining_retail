<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupItemPenawaranModel extends Model
{
    use HasFactory;

    protected $table = 'group_item_penawaran';

    protected $fillable = [
        'penawaran_id',
        'produk_id',
        'aksesoris_id',
        'qty_aksesoris',
        'harga',
    ];

    public function penawaran()
    {
        return $this->belongsTo(PenawaranModel::class, 'penawaran_id');
    }

    public function produk()
    {
        return $this->belongsTo(ProdukModel::class, 'produk_id');
    }

    public function aksesoris()
    {
        return $this->belongsTo(AksesorisModel::class, 'aksesoris_id');
    }
}
