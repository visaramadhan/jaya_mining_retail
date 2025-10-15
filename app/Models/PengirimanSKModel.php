<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengirimanSKModel extends Model
{
    use HasFactory;

    protected $table = 'pengiriman_sk';
    protected $fillable = [
        'service_kalibrasi_id',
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

    public function service_kalibrasi()
    {
        return $this->belongsTo(ServiceKalibrasiModel::class);
    }

    public function item_pengiriman_sk()
    {
        return $this->hasMany(ItemPengirimanSKModel::class);
    }
}
