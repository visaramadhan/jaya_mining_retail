<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengeluaranProdukModel extends Model
{
    use HasFactory;

    protected $table = 'pengeluaran_produk';

    protected $fillable = [
        'produk_id',
        'keterangan',
        'tgl_pengeluaran',
        'nilai_pengeluaran',
    ];

    public function produk_id()
    {
        return $this->belongsTo(ProdukModel::class, 'produk_id');
    }
}
