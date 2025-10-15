<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupCatatanPurchasingModel extends Model
{
    use HasFactory;

    protected $table = 'group_catatan_purchasing_order';

    public function purchasing_order()
    {
        return $this->belongsTo(PurchasingOrderModel::class);
    }
}
