<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupPenawaranSewaModel extends Model
{
    use HasFactory;

    protected $table = 'group_penawaran_sewa';
    protected $fillable = [
        'penawaran_id',
        'tgl_mulai_sewa',
        'tgl_selesai_sewa',
        'status_durasi_sewa',
    ];

    public function penawaran()
    {
        return $this->belongsTo(PenawaranModel::class, 'penawaran_id');
    }
}
