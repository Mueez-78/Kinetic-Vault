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
        'hourly_rate',
        'location',
        'size',
        'door_action',
        'battery_voltage',
    ];

    // Hubungan: Satu Loker boleh ada banyak rekod sewaan
public function rentals()
{
    return $this->hasMany(Rental::class);
}
}
