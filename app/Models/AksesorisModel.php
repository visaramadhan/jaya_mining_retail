<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AksesorisModel extends Model
{
    use HasFactory;

    protected $table = 'aksesoris';
    protected $fillable = [
        'sku',
        'nama_aksesoris',
        'jumlah_stok_sewa',
        'jumlah_stok_jual',
        'keterangan',
    ];

    public function foto_aksesoris()
    {
        return $this->hasMany(FotoAksesorisModel::class, 'aksesoris_id');
    }

    public function log_aset()
    {
        return $this->hasMany(LogAsetModel::class, 'aksesoris_id');
    }
}
