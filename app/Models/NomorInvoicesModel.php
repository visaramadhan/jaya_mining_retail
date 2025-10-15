<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Jenssegers\Date\Date;

class NomorInvoicesModel extends Model
{
    use HasFactory;

    protected $table = 'nomor_invoices';

    protected $fillable = [
        'nomor',
        'no_invoice',
    ];

    // public $kode;

    public static function boot()
    {
        parent::boot();

        static::creating(function($model) {
            $tahun = Date::now()->format('Y');

            $nomor =  NomorInvoicesModel::orderBy('id', 'desc')
                ->where('status_pkp', $model->status_pkp)
                // ->where('kode', $model->kode)
                ->first();

            if ($nomor != null)
            {
                $nomor->tahun = date('Y', strtotime($nomor->created_at));
            }

            if ($nomor == null)
            {
                // $nomor = 1;
                $model->nomor = 1;
            }

            else if ($tahun != $nomor->tahun)
            {
                // $nomor = 1;
                $model->nomor = 1;
            }

            else
            {
                $nomor = $nomor->nomor + 1;
                $model->nomor = $nomor;
            }

            if ($model->tgl_cetak_invoice != null)
            {
                $tanggal = Date::parse($model->tgl_cetak_invoice)->format('dmY');
            }
            else
            {
                $tanggal = Date::now()->format('dmY');
            }

            // Tambah 0 depan nomor
            $nomor_untuk_invoice = str_pad($model->nomor, 4, '0', STR_PAD_LEFT);
            $model->no_invoice = $nomor_untuk_invoice . $tanggal . '-' . $model->kode ;
        });
    }
}
