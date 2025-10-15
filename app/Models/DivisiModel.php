<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DivisiModel extends Model
{
    use HasFactory;

    protected $table = 'divisis';

    public function roles()
    {
        $this->hasMany(RoleModel::class, 'divisi_id', 'id');
    }

    public function kode_rfp_reimburse()
    {
        return $this->hasOne(KodeRfpReimburseModel::class, 'divisi_id', 'id');
    }
}
