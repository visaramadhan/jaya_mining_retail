<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupFotoKalibrasiModel extends Model
{
    use HasFactory;
    protected $table = 'group_foto_kalibrasi';
    protected $fillable = [
        'service_kalibrasi_id',
        'group_barang_kalibrasi_id',
        'foto',
    ];
}
