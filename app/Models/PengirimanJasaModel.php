<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengirimanJasaModel extends Model
{
    use HasFactory;

    protected $table = 'pengiriman_jasa';
    protected $fillable = [
        'jasa_id',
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

    public function jasa()
    {
        return $this->belongsTo(JasaModel::class);
    }

    public function item_pengiriman_jasa()
    {
        return $this->hasMany(ItemPengirimanJasaModel::class);
    }
}
