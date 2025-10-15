<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceKalibrasiModel extends Model
{
    use HasFactory;

    protected $table = 'service_kalibrasi';

    protected $fillable = [
        'nomor_invoices_id',
        'customer_id',
        'status',
        'nomor',
        'no_transaksi',
        'tgl_masuk',
        'tgl_selesai',
        'total_pembayaran'
    ];

    public function nomor_invoices()
    {
        return $this->belongsTo(NomorInvoicesModel::class, 'nomor_invoices_id');
    }

    public function customer()
    {
        return $this->belongsTo(CustomerModel::class, 'customer_id');
    }

    public function group_barang_kalibrasi()
    {
        return $this->hasMany(GroupBarangKalibrasiModel::class, 'service_kalibrasi_id');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function($model) {
            $nomor = ServiceKalibrasiModel::orderBy('nomor', 'desc')
                ->where('status_pkp', $model->status_pkp)
                ->first();

            if ($nomor == null)
            {
                $nomor = 1;
                $model->nomor = $nomor;
                $model->no_transaksi = str_pad($nomor, 4, '0', STR_PAD_LEFT);
            }
            else
            {
                $nomor = $nomor->nomor + 1;
                $model->nomor = $nomor;
                $model->no_transaksi = str_pad($nomor, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
