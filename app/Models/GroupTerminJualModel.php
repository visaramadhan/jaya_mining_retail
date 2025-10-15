<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupTerminJualModel extends Model
{
    use HasFactory;

    protected $table = 'group_termin_jual';

    public function nomor_invoice()
    {
        return $this->belongsTo(NomorInvoicesModel::class, 'nomor_invoices_id');
    }
}
