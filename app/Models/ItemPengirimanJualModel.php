<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemPengirimanJualModel extends Model
{
    use HasFactory;

    protected $table = 'item_pengiriman_jual';
    protected $fillable = ['pengiriman_jual_id', 'nama_barang'];

    public function pengiriman_jual()
    {
        return $this->belongsTo(PengirimanJualModel::class);
    }
}
