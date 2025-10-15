<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupKetentuanPurchasingModel extends Model
{
    use HasFactory;

    protected $table = 'group_ketentuan_purchasing_order';

    public function purchasing_order()
    {
        return $this->belongsTo(PurchasingOrderModel::class);
    }
}
