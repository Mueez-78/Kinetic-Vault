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
* Relationship: A User can have many rental records (Rentals).
*/
    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    /**
* Relationship: A User can have many Notification records.
*/
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    /**
* Specific relationship: Counts only unread notifications (is_read = 0).
*/
    public function unreadNotifications()
    {
        return $this->hasMany(Notification::class)->where('is_read', 0);
    }

    
}
