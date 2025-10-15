<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdukModel extends Model
{
    use HasFactory;
    protected $table = 'produk';
    protected $fillable = [
        'sku',
        'serial_number',
        'nama_barang',
        'brand',
        'kondisi_barang',
        'pemilik_barang',
        'tgl_pembelian',
        'berat_barang',
        'volume_barang',
        'lokasi_barang',
    ];

    public function alat_produk()
    {
        return $this->belongsTo('App\Models\AlatProdukModel', 'alat_produk_id');
    }

    public function tipe_produk()
    {
        return $this->belongsTo('App\Models\TipeProdukModel', 'tipe_produk_id');
    }

    public function brand_produk()
    {
        return $this->belongsTo('App\Models\BrandProdukModel', 'brand_produk_id');
    }

    public function foto_produk()
    {
        return $this->hasMany(ProdukModel::class, 'aksesoris_id');
    }

    public function log_aset()
    {
        return $this->hasMany(LogAsetModel::class, 'produk_id');
    }
}
