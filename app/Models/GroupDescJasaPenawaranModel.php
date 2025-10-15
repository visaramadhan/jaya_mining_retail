<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupDescJasaPenawaranModel extends Model
{
    use HasFactory;

    protected $table = 'group_desc_jasa_penawaran';

    public function kategori_desc_jasa()
    {
        return $this->belongsTo(KategoriDescJasaModel::class, 'kategori_desc_id');
    }
}
