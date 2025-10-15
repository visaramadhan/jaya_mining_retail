<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupItemSuratTugasJasaModel extends Model
{
    use HasFactory;

    protected $table = 'group_item_surat_tugas_jasa';

    public function surat_tugas_jasa()
    {
        return $this->belongsTo(SuratTugasJasaModel::class);
    }
}
