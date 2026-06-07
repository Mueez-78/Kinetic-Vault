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
        'reserved_until',
        'battery_voltage',
    ];

  
public function rentals()
{
    return $this->hasMany(Rental::class);
}

public function getRateAttribute()
{
    $prices = [
        'Small'  => 4.00,
        'Medium' => 6.00,
        'Large'  => 8.00
    ];
    
    // Ini akan return harga ikut saiz. Kalau saiz pelik, dia return 6.00
    return $prices[$this->size] ?? 6.00;
}
}
