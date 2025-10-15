<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Jenssegers\Date\Date;

class PenawaranModel extends Model
{
    use HasFactory;

    protected $table = 'penawaran';

    protected $fillable = [
        'customer_id',
        'nomor',
        'no_penawaran',
        'total_pembayaran',
        'status_penawaran',
    ];

    public function group_item_penawaran()
    {
        return $this->hasMany(GroupItemPenawaranModel::class, 'penawaran_id');
    }

    public function group_penawaran_sewa()
    {
        return $this->hasOne(GroupPenawaranSewaModel::class, 'penawaran_id');
    }

    public function sewa()
    {
        return $this->hasOne(SewaModel::class, 'penawaran_id');
    }

    public function jual()
    {
        return $this->hasOne(JualModel::class, 'penawaran_id');
    }

    public function customer()
    {
        return $this->belongsTo(CustomerModel::class, 'customer_id');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function($model) {
            $tahun = Date::now()->format('Y');

            $nomor =  PenawaranModel::orderBy('nomor', 'desc')
                ->whereYear('created_at', $tahun)
                ->where('status_pkp', $model->status_pkp)
                ->first();

            if ($nomor != null)
            {
                $nomor->tahun = date('Y', strtotime($nomor->created_at));
            }

            if ($nomor == null)
            {
                $nomor = 1;
                $model->nomor = $nomor;

                // $tahun = Date::now()->format('Y');
                $tanggal = Date::now()->format('dmY');

                // Menambah 0 di depan nomor
                $nomor_untuk_penawaran = str_pad($nomor, 3, '0', STR_PAD_LEFT);

                if ($model->status_pkp == 0)
                {
                    $kode = '1901';
                }

                if ($model->status_pkp == 1)
                {
                    $kode = '1801';
                }

                $model->no_penawaran = $kode . '-' . $nomor_untuk_penawaran . $tanggal;
            }

            else if ($tahun != $nomor->tahun)
            {
                $nomor = 1;
                $model->nomor = $nomor;

                // $tahun = Date::now()->format('Y');
                $tanggal = Date::now()->format('dmY');

                // Menambah 0 di depan nomor
                $nomor_untuk_penawaran = str_pad($nomor, 3, '0', STR_PAD_LEFT);

                if ($model->status_pkp == 0)
                {
                    $kode = '1901';
                }

                if ($model->status_pkp == 1)
                {
                    $kode = '1801';
                }

                $model->no_penawaran = $kode . '-' . $nomor_untuk_penawaran . $tanggal;
            }

            else
            {
                $nomor = $nomor->nomor + 1;

                $model->nomor = $nomor;

                // $tahun = Date::now()->format('Y');
                $tanggal = Date::now()->format('dmY');

                // Menambah 0 di depan nomor
                $nomor_untuk_penawaran = str_pad($nomor, 3, '0', STR_PAD_LEFT);

                if ($model->status_pkp == 0)
                {
                    $kode = '1901';
                }

                if ($model->status_pkp == 1)
                {
                    $kode = '1801';
                }

                $model->no_penawaran = $kode . '-' . $nomor_untuk_penawaran . $tanggal;

                // $model->no_penawaran = $nomor_untuk_penawaran . "/JSI/".$bulan."/".$tahun;
            }
        });
    }
}
