<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogAsetModel extends Model
{
    use HasFactory;

    protected $table = 'log_aset';

    protected $fillable = [
        'produk_id',
        'aksesoris_id',
        'users_id',
        'dari',
        'ke',
        'jumlah',
        'harga'
    ];

    public function produk()
    {
        return $this->belongsTo(ProdukModel::class, 'produk_id');
    }

    public function aksesoris()
    {
        return $this->belongsTo(AksesorisModel::class, 'aksesoris_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }
}
