<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Jenssegers\Date\Date;

class NomorProformaModel extends Model
{
    use HasFactory;

    protected $table = 'nomor_proforma';

    public function sewa()
    {
        return $this->hasMany(SewaModel::class, 'nomor_proforma_id', 'id');
    }

    public function jual()
    {
        return $this->hasMany(JualModel::class, 'nomor_proforma_id', 'id');
    }

    public function jasa()
    {
        return $this->hasMany(JasaModel::class, 'nomor_proforma_id', 'id');
    }

    public function group_termin_sewa()
    {
        return $this->hasMany(GroupTerminSewaModel::class, 'nomor_proforma_id', 'id');
    }

    public function group_termin_jual()
    {
        return $this->hasMany(GroupTerminJualModel::class, 'nomor_proforma_id', 'id');
    }

    public function group_termin_jasa()
    {
        return $this->hasMany(GroupTerminJasaModel::class, 'nomor_proforma_id', 'id');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function($model) {
            $tahun = Date::now()->format('Y');

            $cek_nomor =  NomorProformaModel::orderBy('id', 'desc')
                ->where('status_pkp', $model->status_pkp)
                ->first();

            if ($cek_nomor != null)
            {
                $cek_nomor->tahun = date('Y', strtotime($cek_nomor->created_at));
            }

            if ($cek_nomor == null)
            {
                // $cek_nomor = 1;
                $model->nomor = 1;
            }

            else if ($tahun != $cek_nomor->tahun)
            {
                // $cek_nomor = 1;
                $model->nomor = 1;
            }

            else
            {
                $nomor = $cek_nomor->nomor + 1;
                $model->nomor = $nomor;
            }

            $tanggal = Date::now()->format('dmY');
            // Tambah 0 depan nomor
            $nomor_untuk_proforma = str_pad($model->nomor, 4, '0', STR_PAD_LEFT);
            $model->no_proforma = 'PR.' . $nomor_untuk_proforma . $tanggal . '-' . $model->kode ;
        });
    }

}
