<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Jenssegers\Date\Date;

class SuratTugasJasaModel extends Model
{
    use HasFactory;

    protected $table = 'surat_tugas_jasa';

    public function group_item_surat_tugas_jasa()
    {
        return $this->hasMany(GroupItemSuratTugasJasaModel::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function($model) {
            $tahun = Date::now()->format('Y');

            $cek_nomor =  SuratTugasJasaModel::orderBy('id', 'desc')->first();

            if ($cek_nomor != null)
            {
                $cek_nomor->tahun = date('Y', strtotime($cek_nomor->created_at));
            }

            if ($cek_nomor == null)
            {
                // $nomor = 1;
                $model->nomor = 6;
            }

            else if ($tahun != $cek_nomor->tahun)
            {
                // $nomor = 1;
                $model->nomor = 1;
            }

            else
            {
                $nomor = $cek_nomor->nomor + 1;
                $model->nomor = $nomor;
            }

            $tanggal = Date::now()->format('dmY');

            // Tambah 0 depan nomor
            $nomor_untuk_surat = str_pad($model->nomor, 4, '0', STR_PAD_LEFT);
            $model->no_surat = '1506 - ' . $nomor_untuk_surat . $tanggal ;
        });
    }
}
