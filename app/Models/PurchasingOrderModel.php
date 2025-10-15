<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Jenssegers\Date\Date;

class PurchasingOrderModel extends Model
{
    use HasFactory;

    protected $table = 'purchasing_order';

    public function group_catatan_purchasing()
    {
        return $this->hasMany(GroupCatatanPurchasingModel::class);
    }

    public function group_ketentuan_purchasing()
    {
        return $this->hasMany(GroupKetentuanPurchasingModel::class);
    }

    public function group_item_purchasing_order()
    {
        return $this->hasMany(GroupItemPurchasingOrderModel::class, 'purchasing_order_id', 'id');
    }

    public function vendor()
    {
        return $this->belongsTo(VendorsModel::class, 'vendor_id', 'id');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function($model) {
            $tahun = Date::now()->format('Y');

            $nomor =  PurchasingOrderModel::orderBy('id', 'desc')
                ->first();

            $kode_vendor = VendorsModel::where('id', $model->vendor_id)->first();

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

            $tanggal = Date::now()->format('Ymd');

            // Tambah 0 depan nomor
            $nomor_untuk_po = str_pad($model->nomor, 4, '0', STR_PAD_LEFT);
            $model->no_po = $kode_vendor->kode . '-'.$tanggal.$nomor_untuk_po ;
        });
    }
}
