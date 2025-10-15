<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KalibrasiAutolevelModel extends Model
{
    use HasFactory;

    protected $table = 'kalibrasi_autolevel';
    protected $fillable = [
        'group_barang_kalibrasi_id',
        'circular_bubble_standard',
        'circular_bubble_before',
        'circular_bubble_after',
        'collimation_horizontal_standard',
        'collimation_horizontal_before',
        'collimation_horizontal_after',
        'compensator_standard',
        'compensator_before',
        'compensator_after',
        'deviation_angle_standard',
        'deviation_angle_before',
        'deviation_angle_after',
        'uncertainty',
        'tgl_kalibrasi'
    ];

    public function group_barang_kalibrasi()
    {
        return $this->belongsTo(GroupBarangKalibrasiModel::class, 'group_barang_kalibrasi_id');
    }
}
