<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemPengirimanJasaModel extends Model
{
    use HasFactory;

    protected $table = 'item_pengiriman_jasa';
    protected $fillable = ['pengiriman_jasa_id', 'nama_barang'];

    public function pengiriman_jasa()
    {
        return $this->belongsTo(PengirimanJasaModel::class);
    }
}
