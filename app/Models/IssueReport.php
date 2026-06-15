<?php

namespace App\Models; 

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Locker; 

class IssueReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'locker_id',
        'category',
        'description',
        'attachment_path',
        'status',
        'admin_reply'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    public function locker(): BelongsTo
    {
        return $this->belongsTo(Locker::class);
    }
}