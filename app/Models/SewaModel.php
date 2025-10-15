<?php

namespace App\Models;

use App\Models\User;
use App\Models\NomorInvoicesModel;
use App\Models\GroupCatatanSewaModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class SewaModel extends Model
{
    use HasFactory;
    protected $table = 'sewa';
    protected $fillable = [
        'penawaran_id',
        'nomor_invoices_id',
        'customer_id',
        'nomor',
        'no_transaksi',
        'nomor_perjanjian',
        'status_durasi_sewa',
        'lokasi_sewa',
        'tgl_mulai_sewa',
        'tgl_selesai_sewa',
        'biaya_pengiriman',
    ];

    // protected $casts = [
    //     'tgl_mulai_sewa' => 'date',
    //     'tgl_selesai_sewa' => "date",
    // ];

    public function penawaran()
    {
        return $this->belongsTo(PenawaranModel::class, 'penawaran_id');
    }

    public function customer()
    {
        return $this->belongsTo(CustomerModel::class, 'customer_id');
    }

    public function sales_data()
    {
        return $this->belongsTo(User::class, 'sales');
    }

    public function nomor_invoice()
    {
        return $this->belongsTo(NomorInvoicesModel::class, 'nomor_invoices_id');
    }

    public function proforma()
    {
        return $this->belongsTo(NomorProformaModel::class, 'nomor_proforma_id');
    }

    public function group_item_sewa()
    {
        return $this->hasMany(GroupItemSewaModel::class, 'sewa_id')->orderBy('urutan', 'asc');
    }

    public function group_catatan_sewa()
    {
        return $this->hasMany(GroupCatatanSewaModel::class, 'sewa_id')->orderBy('urutan', 'asc');
    }

    public function group_termin_sewa()
    {
        return $this->hasMany(GroupTerminSewaModel::class, 'sewa_id')->orderBy('nomor', 'asc');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $nomor = SewaModel::orderBy('nomor', 'desc')
                ->where('status_pkp', $model->status_pkp)
                ->first();

            if ($nomor == null) {
                $nomor = 1;
                $model->nomor = $nomor;
                $model->no_transaksi = str_pad($nomor, 4, '0', STR_PAD_LEFT);
            } else {
                $nomor = $nomor->nomor + 1;
                $model->nomor = $nomor;
                $model->no_transaksi = str_pad($nomor, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
