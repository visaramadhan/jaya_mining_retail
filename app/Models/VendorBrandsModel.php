<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VendorBrandsModel extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'vendor_brands';

    public function vendor()
    {
        return $this->belongsTo(VendorsModel::class, 'vendor_id', 'id');
    }
}
