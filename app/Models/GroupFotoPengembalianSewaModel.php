<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupFotoPengembalianSewaModel extends Model
{
    use HasFactory;
    protected $table = 'group_foto_pengembalian_sewa';
    protected $fillable = [
        'sewa_id',
        'group_barang_sewa_id',
        'foto',
    ];

    public function sewa()
    {
        return $this->belongsTo(SewaModel::class, 'sewa_id', 'id');
    }

    public function group_barang_sewa()
    {
        return $this->belongsTo(GroupBarangSewaModel::class, 'group_barang_sewa_id', 'id');
    }

    // public static function boot()
    // {
    //     parent::boot();
    //     static::creating(function($model) {
    //         $nomor =  GroupFotoPengembalianSewaModel::orderBy('nomor', 'desc')->first();
    //         if ($nomor == null)
    //         {
    //             $nomor = 1;
    //             $model->nomor = $nomor;
    //         }
    //         else
    //         {
    //             $nomor = $nomor->nomor + 1;
    //             $model->nomor = $nomor;
    //         }
    //     });
    // }
}
