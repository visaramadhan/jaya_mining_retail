<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupBarangServiceModel extends Model
{
    use HasFactory;

    protected $table = 'group_barang_service';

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

}
