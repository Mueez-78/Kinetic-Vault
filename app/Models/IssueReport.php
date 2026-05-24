<?php

namespace App\Models; // Ini adalah alamat rumah fail ini

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Locker; // <--- INILAH "IMPORT" YANG SAYA MAKSUDKAN!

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

    // Tambah fungsi ini supaya ia boleh "bercakap" dengan model Locker
    public function locker(): BelongsTo
    {
        return $this->belongsTo(Locker::class);
    }
}