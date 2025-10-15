<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupTerminSewaModel extends Model
{
    use HasFactory;

    protected $table = 'group_termin_sewa';

    protected $fillable = [
        'sewa_id',
        'nomor',
        'status_aktif',
        'persentase',
    ];

    public function sewa()
    {
        return $this->belongsTo(SewaModel::class, 'sewa_id');
    }

    public function nomor_invoices()
    {
        return $this->belongsTo(NomorInvoicesModel::class, 'nomor_invoices_id');
    }
}
