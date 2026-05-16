<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    // Define the exact table name created by migration
    protected $table = 'notifications';

    // Define the custom primary key
    protected $primaryKey = 'noti_id';

    // Allow mass assignment for these columns
    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'is_read',
    ];
}