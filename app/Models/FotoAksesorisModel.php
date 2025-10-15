<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FotoAksesorisModel extends Model
{
    use HasFactory;

    protected $table = 'foto_aksesoris';
    protected $fillable = [
        'aksesoris_id',
        'nama_file',
    ];

    public function aksesoris()
    {
        return $this->belongsTo(AksesorisModel::class, 'aksesoris_id');
    }
}
