<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
    

/**
 * @property string|null $google_id
 * @property string|null $username
 * @mixin IdeHelperUser
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'google_id',
        'phone_number',
        'profile_image',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Hubungan: Seorang User boleh mempunyai banyak rekod sewaan (Rentals).
     */
    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    /**
     * Hubungan: Seorang User boleh mempunyai banyak rekod Notifikasi.
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Hubungan spesifik: Mengira notifikasi yang belum dibaca sahaja (is_read = 0).
     */
    public function unreadNotifications()
    {
        return $this->hasMany(Notification::class)->where('is_read', 0);
    }

    
}
