<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'age',
        'gender',
        'bio',
        'location',
        'latitude',
        'longitude',
        'photos',
        'interests',
        'preferences',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'photos' => 'array',
        'interests' => 'array',
        'preferences' => 'array',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    /**
     * Get the swipes made by this user
     */
    public function swipes()
    {
        return $this->hasMany(Swipe::class, 'swiper_id');
    }

    /**
     * Get the swipes received by this user
     */
    public function swipedBy()
    {
        return $this->hasMany(Swipe::class, 'swiped_id');
    }

    /**
     * Get matches where this user is user1
     */
    public function matchesAsUser1()
    {
        return $this->hasMany(Match::class, 'user1_id');
    }

    /**
     * Get matches where this user is user2
     */
    public function matchesAsUser2()
    {
        return $this->hasMany(Match::class, 'user2_id');
    }

    /**
     * Get all matches for this user
     */
    public function matches()
    {
        return Match::where('user1_id', $this->id)
            ->orWhere('user2_id', $this->id);
    }

    /**
     * Get messages sent by this user
     */
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /**
     * Calculate distance to another user
     */
    public function distanceTo(User $user)
    {
        if (!$this->latitude || !$this->longitude || !$user->latitude || !$user->longitude) {
            return null;
        }

        $earthRadius = 6371; // km

        $lat1 = deg2rad($this->latitude);
        $lon1 = deg2rad($this->longitude);
        $lat2 = deg2rad($user->latitude);
        $lon2 = deg2rad($user->longitude);

        $dLat = $lat2 - $lat1;
        $dLon = $lon2 - $lon1;

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos($lat1) * cos($lat2) *
             sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
