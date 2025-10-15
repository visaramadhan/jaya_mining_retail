<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemPengirimanSewaModel extends Model
{
    use HasFactory;

    protected $table = 'item_pengiriman_sewa';
    protected $fillable = ['pengiriman_sewa_id', 'nama_barang'];

    public function pengiriman_sewa()
    {
        return $this->belongsTo(PengirimanSewaModel::class);
    }
}
