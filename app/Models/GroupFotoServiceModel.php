<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupFotoServiceModel extends Model
{
    use HasFactory;
    protected $table = 'group_foto_service';
    protected $fillable = [
        'service_kalibrasi_id',
        'group_barang_service_id',
        'foto',
    ];
}
