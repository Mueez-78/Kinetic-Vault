<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Locker extends Model
{
    use HasFactory;

    protected $fillable = [
        'locker_code',
        'status',
        'location',
        'size',
        'rate', // Pastikan guna 'rate' bukan 'hourly_rate' kalau itu yang anda guna dalam migration
        'door_action',
        'reserved_until',
        'battery_voltage',
    ];

  
public function rentals()
{
    return $this->hasMany(Rental::class);
}


}
