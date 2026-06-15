<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Voucher extends Model
{
    protected $fillable = [
        'code', 'discount_amount', 'usage_limit', 'used_count', 'expires_at'
    ];

    // Voucher Validation
    public function isValid()
    {
       
        $isNotExpired = Carbon::now()->lessThanOrEqualTo($this->expires_at);
        $hasLimit = $this->used_count < $this->usage_limit;

        return $isNotExpired && $hasLimit;
    }
}