<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengirimanJualModel extends Model
{
    use HasFactory;

    protected $table = 'pengiriman_jual';
    protected $fillable = [
        'jual_id',
        'nama_kurir',
        'nomor_resi',
        'status_pengiriman',
        'tanggal_pengiriman',
        'berat',
        'jumlah_koli',
        'estimasi_perkiraan',
        'harga',
        'jumlah_hari',
        'lokasi_tujuan',
        'provinsi_tujuan',
        'keterangan'
    ];

    public function jual()
    {
        return $this->belongsTo(JualModel::class);
    }

    public function item_pengiriman_jual()
    {
        return $this->hasMany(ItemPengirimanJualModel::class);
    }
}
