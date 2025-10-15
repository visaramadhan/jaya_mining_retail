<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemPengirimanSKModel extends Model
{
    use HasFactory;

    protected $table = 'item_pengiriman_sk';
    protected $fillable = ['pengiriman_sk_id', 'nama_barang'];

    public function pengiriman_sk()
    {
        return $this->belongsTo(PengirimanSKModel::class);
    }

}
