<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupTerminJasaModel extends Model
{
    use HasFactory;

    protected $table = 'group_termin_jasa';

    public function nomor_invoice()
    {
        return $this->belongsTo(NomorInvoicesModel::class, 'nomor_invoices_id');
    }
}
