<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupItemPurchasingOrderModel extends Model
{
    use HasFactory;

    protected $table = 'group_item_purchasing_order';

    public function purchasing_order()
    {
        return $this->belongsTo(PurchasingOrderModel::class);
    }

    public function produk()
    {
        return $this->belongsTo(ProdukModel::class, 'produk_id', 'id');
    }

    public function aksesoris()
    {
        return $this->belongsTo(AksesorisModel::class, 'aksesoris_id', 'id');
    }

}
