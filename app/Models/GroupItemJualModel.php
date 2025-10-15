<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupItemJualModel extends Model
{
    use HasFactory;
    protected $table = 'group_item_jual';

    protected $fillable = [
        'jual_id',
        'produk_id',
        'aksesoris_id',
        'qty_aksesoris',
        'harga',
    ];

    public function jual()
    {
        return $this->belongsTo(JualModel::class, 'jual_id');
    }
}
