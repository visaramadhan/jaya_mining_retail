<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupItemSewaModel extends Model
{
    use HasFactory;
    protected $table = 'group_item_sewa';

    protected $fillable = [
        'sewa_id',
        'produk_id',
        'aksesoris_id',
        'qty_aksesoris',
        'harga',
    ];

    public function sewa()
    {
        return $this->belongsTo(SewaModel::class, 'sewa_id');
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
