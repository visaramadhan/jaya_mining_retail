<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FotoProdukModel extends Model
{
    use HasFactory;

    protected $table = 'foto_produk';
    protected $fillable = [
        'produk_id',
        'nama_file',
    ];

    public function produk()
    {
        return $this->belongsTo(ProdukModel::class, 'produk_id');
    }
}
