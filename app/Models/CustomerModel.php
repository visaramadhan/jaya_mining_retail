<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerModel extends Model
{
    use HasFactory;
    protected $table = 'customer';

    protected $fillable = [
        'tipe_identitas',
        'no_identitas',
        'nama_customer',
        'alamat_customer',
        'email_customer',
        'no_hp_customer',
        'nama_perusahaan',
    ];

    public function sewa()
    {
        return $this->hasMany(SewaModel::class, 'customer_id', 'id');
    }

    public function jual()
    {
        return $this->hasMany(JualModel::class, 'customer_id', 'id');
    }

    public function jasa()
    {
        return $this->hasMany(JasaModel::class, 'customer_id', 'id');
    }

    public function service_kalibrasi()
    {
        return $this->hasMany(ServiceKalibrasiModel::class, 'customer_id', 'id');
    }
}
