<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    
    protected $fillable = [
        'notify_new_reports',
        'notify_payments',
        'notify_hardware_offline',
        'auto_unlock',
        'auto_penalty',
        'auto_maintenance',
    ];
}