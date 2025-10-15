<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KalibrasiTribachModel extends Model
{
    use HasFactory;
    protected $table = 'kalibrasi_tribach';

    protected $fillable = [
        'group_barang_kalibrasi_id',
    ];

    public function group_barang_kalibrasi()
    {
        return $this->belongsTo(GroupBarangKalibrasiModel::class, 'group_barang_kalibrasi_id');
    }
}
