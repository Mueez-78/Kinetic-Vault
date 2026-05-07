<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penalty extends Model
{
    use HasFactory;

    // Senarai kolum yang dibenarkan untuk diisi (Mass Assignment)
    protected $fillable = [
        'user_id',
        'rental_id',
        'overstay_minutes',
        'penalty_amount',
        'status',
    ];

    // Hubungan (Relationship) dengan jadual User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Hubungan (Relationship) dengan jadual Rental
    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }
}