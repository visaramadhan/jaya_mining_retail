<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupFotoSewaModel extends Model
{
    use HasFactory;
    protected $table = 'group_foto_sewa';
    protected $fillable = [
        'sewa_id',
        'group_item_sewa_id',
        'foto',
    ];
}
