<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VendorsModel extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'vendors';

    public function vendor_brands()
    {
        return $this->hasMany(VendorBrandsModel::class, 'vendor_id', 'id');
    }

    public function vendor_tipe_alats()
    {
        return $this->hasMany(VendorTipeAlatsModel::class, 'vendor_id', 'id');
    }
}
