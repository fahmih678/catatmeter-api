<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama',
        'alamat',
        'rt',
        'rw',
        'no_meter',
        'status',
    ];

    public function meterRecords()
    {
        return $this->hasMany(MeterRecord::class, 'customer_id');
    }
}
