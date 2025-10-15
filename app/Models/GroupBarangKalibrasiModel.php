<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupBarangKalibrasiModel extends Model
{
    use HasFactory;

    protected $table = 'group_barang_kalibrasi';

    protected $fillable = [
        'kategori',
        'service_kalibrasi_id',
        'serial_number',
        'tipe',
        'brand',
        'harga'
    ];

    public function service_kalibrasi()
    {
        return $this->belongsTo(ServiceKalibrasiModel::class, 'service_kalibrasi_id');
    }

    public function kalibrasi_total_station()
    {
        return $this->hasOne(KalibrasiTotalStationModel::class, 'group_barang_kalibrasi_id');
    }
}
