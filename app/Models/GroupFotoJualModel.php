<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupFotoJualModel extends Model
{
    use HasFactory;

    protected $table = 'group_foto_jual';
    protected $fillable = [
        'jual_id',
        'group_item_jual_id',
        'foto',
    ];
}
