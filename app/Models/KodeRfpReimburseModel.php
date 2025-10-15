<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KodeRfpReimburseModel extends Model
{
    use HasFactory;

    protected $table = 'kode_rfp_reimburses';

    public function divisi()
    {
        return $this->belongsTo(DivisiModel::class, 'divisi_id', 'id');
    }

    public function reimburses()
    {
        return $this->hasMany(ReimburseModel::class, 'kode_rfp_reimburse_id', 'id');
    }
}
