<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JualModel extends Model
{
    use HasFactory;

    protected $table = 'jual';
    protected $fillable = [
        'penawaran_id',
        'nomor_invoices_id',
        'customer_id',
        'nomor',
        'no_transaksi',
        'tgl_pembelian',
        'biaya_pengiriman',
        'total_pembayaran',
    ];

    public function penawaran()
    {
        return $this->belongsTo(PenawaranModel::class, 'penawaran_id');
    }

    public function proforma()
    {
        return $this->belongsTo(NomorProformaModel::class, 'nomor_proforma_id');
    }

    public function nomor_invoice()
    {
        return $this->belongsTo(NomorInvoicesModel::class, 'nomor_invoices_id');
    }

    public function group_termin_jual()
    {
        return $this->hasMany(GroupTerminJualModel::class, 'jual_id')->orderBy('nomor', 'asc');
    }

    public function customer()
    {
        return $this->belongsTo(CustomerModel::class, 'customer_id');
    }

    public function group_item_jual()
    {
        return $this->hasMany(GroupItemJualModel::class, 'jual_id')->orderBy('urutan', 'asc');
    }

    public function group_catatan_jual()
    {
        return $this->hasMany(GroupCatatanJualModel::class, 'jual_id')->orderBy('urutan', 'asc');
    }



    public static function boot()
    {
        parent::boot();

        static::creating(function($model) {
            $nomor = JualModel::orderBy('nomor', 'desc')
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
