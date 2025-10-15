<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengirimanSewaModel extends Model
{
    use HasFactory;

    protected $table = 'pengiriman_sewa';
    protected $fillable = [
        'sewa_id',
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

    public function sewa()
    {
        return $this->belongsTo(SewaModel::class);
    }

    public function item_pengiriman_sewa()
    {
        return $this->hasMany(ItemPengirimanSewaModel::class);
    }
}
