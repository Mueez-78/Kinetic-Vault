<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Voucher extends Model
{
    protected $fillable = [
        'code', 'discount_amount', 'usage_limit', 'used_count', 'expires_at'
    ];

    // Fungsi untuk semak sama ada baucar sah (Voucher Validation)
    public function isValid()
    {
        // Semak 2 perkara: Belum tamat tempoh, dan kuota belum habis
        $isNotExpired = Carbon::now()->lessThanOrEqualTo($this->expires_at);
        $hasLimit = $this->used_count < $this->usage_limit;

        return $isNotExpired && $hasLimit;
    }
}