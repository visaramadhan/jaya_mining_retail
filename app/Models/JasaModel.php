<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JasaModel extends Model
{
    use HasFactory;

    protected $table = 'jasa';

    public function proforma()
    {
        return $this->belongsTo(NomorProformaModel::class, 'nomor_proforma_id');
    }

    public function nomor_invoice()
    {
        return $this->belongsTo(NomorInvoicesModel::class, 'nomor_invoices_id');
    }

    public function group_termin_jasa()
    {
        return $this->belongsTo(GroupTerminJasaModel::class, 'group_termin_jasa_id');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function($model) {
            $nomor = JasaModel::orderBy('nomor', 'desc')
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
