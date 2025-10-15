<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Jenssegers\Date\Date;

class SuratPerjanjianSewaModel extends Model
{
    use HasFactory;

    protected $table = 'surat_perjanjian_sewa';

    public static function boot()
    {
        parent::boot();

        static::creating(function($model) {
            $tahun = Date::now()->format('Y');

            $nomor =  SuratPerjanjianSewaModel::orderBy('id', 'desc')->first();

            if ($nomor != null)
            {
                $nomor->tahun = date('Y', strtotime($nomor->created_at));
            }
            // dd($nomor->tahun);

            if ($nomor == null)
            {
                $nomor = 1;
                $model->nomor = $nomor;

                $bulan = Date::now()->format('m');
                if ($bulan == "01") $bulan = 'I';
                if ($bulan == "02") $bulan = 'II';
                if ($bulan == "03") $bulan = 'III';
                if ($bulan == "04") $bulan = 'IV';
                if ($bulan == "05") $bulan = 'V';
                if ($bulan == "06") $bulan = 'VI';
                if ($bulan == "07") $bulan = 'VII';
                if ($bulan == "08") $bulan = 'VIII';
                if ($bulan == "09") $bulan = 'IX';
                if ($bulan == "10") $bulan = 'X';
                if ($bulan == "11") $bulan = 'XI';
                if ($bulan == "12") $bulan = 'XII';

                $tahun = Date::now()->format('Y');

                // Menambah 0 di depan nomor
                $nomor_untuk_surat = str_pad($nomor, 3, '0', STR_PAD_LEFT);
                $model->no_surat = $nomor_untuk_surat . "/SPWP/JSI".$model->kode."/".$bulan."/".$tahun;
            }

            else if ($tahun != $nomor->tahun)
            {
                $nomor = 1;
                $model->nomor = $nomor;

                $bulan = Date::now()->format('m');
                if ($bulan == "01") $bulan = 'I';
                if ($bulan == "02") $bulan = 'II';
                if ($bulan == "03") $bulan = 'III';
                if ($bulan == "04") $bulan = 'IV';
                if ($bulan == "05") $bulan = 'V';
                if ($bulan == "06") $bulan = 'VI';
                if ($bulan == "07") $bulan = 'VII';
                if ($bulan == "08") $bulan = 'VIII';
                if ($bulan == "09") $bulan = 'IX';
                if ($bulan == "10") $bulan = 'X';
                if ($bulan == "11") $bulan = 'XI';
                if ($bulan == "12") $bulan = 'XII';

                $tahun = $tahun;

                // Menambah 0 di depan nomor
                $nomor_untuk_surat = str_pad($nomor, 3, '0', STR_PAD_LEFT);
                $model->no_surat = $nomor_untuk_surat . "/SPWP/JSI".$model->kode."/".$bulan."/".$tahun;
            }

            else
            {
                $nomor = $nomor->nomor + 1;

                $model->nomor = $nomor;

                // Mengganti Bulan dengan Romawi
                $bulan = Date::now()->format('m');
                if ($bulan == "01") $bulan = 'I';
                if ($bulan == "02") $bulan = 'II';
                if ($bulan == "03") $bulan = 'III';
                if ($bulan == "04") $bulan = 'IV';
                if ($bulan == "05") $bulan = 'V';
                if ($bulan == "06") $bulan = 'VI';
                if ($bulan == "07") $bulan = 'VII';
                if ($bulan == "08") $bulan = 'VIII';
                if ($bulan == "09") $bulan = 'IX';
                if ($bulan == "10") $bulan = 'X';
                if ($bulan == "11") $bulan = 'XI';
                if ($bulan == "12") $bulan = 'XII';

                $tahun = Date::now()->format('Y');

                // Menambah 0 di depan nomor
                $nomor_untuk_surat = str_pad($nomor, 3, '0', STR_PAD_LEFT);

                $model->no_surat = $nomor_untuk_surat . "/SPWP/JSI".$model->kode."/".$bulan."/".$tahun;
            }
        });
    }

    public function items()
    {
        return $this->hasMany(ItemSuratPerjanjianSewaModel::class, 'surat_perjanjian_sewa_id');
    }
}
