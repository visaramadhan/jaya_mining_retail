<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KalibrasiTotalStationModel extends Model
{
    use HasFactory;
    protected $table = 'kalibrasi_total_station';
    protected $fillable = [
        'group_barang_kalibrasi_id',
        'penyimpangan_vertical',
        'ketidakpastian_vertical',
        'penyimpangan_horizontal',
        'ketidakpastian_horizontal',
        'penyimpangan_edm',
        'ketidakpastian_edm',
    ];

    public function group_barang_kalibrasi()
    {
        return $this->belongsTo(GroupBarangKalibrasiModel::class, 'group_barang_kalibrasi_id');
    }
}
