<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = ['user_id', 'action_type', 'description', 'ip_address'];

    // Hubungan dengan jadual User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Fungsi Helper: Cara mudah nak rekod log di mana-mana tempat nanti
    public static function record($action_type, $description, $userId = null)
    {
        self::create([
            'user_id' => $userId ?? auth()->id(), // Ambil ID user yang sedang login
            'action_type' => $action_type,
            'description' => $description,
        ]);
    }
}