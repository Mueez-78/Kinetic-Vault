<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IssueReport extends Model
{
    use HasFactory;

    // Membenarkan data diisi ke dalam column ini
    protected $fillable = [
        'user_id',
        'locker_id',
        'category',
        'description',
        'attachment_path',
        'status',
        'admin_reply'
    ];

    /**
     * Hubungan: Setiap report milik seorang user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
