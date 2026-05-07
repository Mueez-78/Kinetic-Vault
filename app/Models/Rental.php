<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{

    public function payments()
{
    return $this->hasMany(Payment::class);
}
    protected $guarded = [];

    // Hubungan: Satu sewaan dimiliki oleh satu Loker
    public function locker()
    {
        return $this->belongsTo(Locker::class);
    }
}
