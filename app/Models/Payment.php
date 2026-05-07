<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    // Hubungan (Relationship) dengan jadual Rental
    public function rental()
    {
        return $this->belongsTo(Rental::class, 'rental_id');
    }

    // Hubungan (Relationship) dengan jadual User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    //
    protected $guarded = [];
}
