<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReimburseModel extends Model
{
    use HasFactory;

    protected $table = 'reimburses';

    public function kodeRfpReimburse()
    {
        return $this->belongsTo(KodeRfpReimburseModel::class, 'kode_rfp_reimburse_id');
    }

    public function nomor_invoice()
    {
        return $this->belongsTo(NomorInvoicesModel::class, 'nomor_invoice_id');
    }

    public function nomor_proforma()
    {
        return $this->belongsTo(NomorProformaModel::class, 'nomor_proforma_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function purchasing_order()
    {
        return $this->belongsTo(PurchasingOrderModel::class, 'purchasing_order_id');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function($model) {
            if ($model->reimburse_transport == 0)
            {
                $tahun = Carbon::now()->format('Y');
                $cek_nomor_reimburse =  ReimburseModel::orderBy('id', 'desc')
                    ->where('status_pkp', $model->status_pkp)
                    ->where('kode_rfp_reimburse_id', $model->kode_rfp_reimburse_id)
                    ->first();

                if ($cek_nomor_reimburse != null)
                {
                    $cek_nomor_reimburse->tahun = date('Y', strtotime($cek_nomor_reimburse->created_at));
                }

                if ($cek_nomor_reimburse == null)
                {
                    // $nomor = 1;
                    $model->nomor = 1;
                }

                else if ($tahun != $cek_nomor_reimburse->tahun)
                {
                    // $nomor = 1;
                    $model->nomor = 1;
                }

                else
                {
                    $model->nomor = $cek_nomor_reimburse->nomor + 1;
                }

                $model->tgl_reimburse = Carbon::now()->format('Y-m-d');
            }
        });
    }
}
