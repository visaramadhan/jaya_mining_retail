<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VendorTipeAlatsModel extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'vendor_tipe_alats';

    public function vendor()
    {
        return $this->belongsTo(VendorsModel::class, 'vendor_id', 'id');
    }
}
