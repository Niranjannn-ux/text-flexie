<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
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
        'phone',
        'avatar',
        'role',
        'is_active',
        'is_verified',
        'profile_data',
        'timezone',
        'language',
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
        'password' => 'hashed',
        'profile_data' => 'array',
        'is_active' => 'boolean',
        'is_verified' => 'boolean',
    ];

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is provider
     */
    public function isProvider(): bool
    {
        return $this->role === 'provider';
    }

    /**
     * Check if user is serviceman
     */
    public function isServiceman(): bool
    {
        return $this->role === 'serviceman';
    }

    /**
     * Check if user is client
     */
    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    /**
     * Get services provided by this user (if provider)
     */
    public function services()
    {
        return $this->hasMany(Service::class, 'provider_id');
    }

    /**
     * Get bookings as client
     */
    public function clientBookings()
    {
        return $this->hasMany(Booking::class, 'client_id');
    }

    /**
     * Get bookings as provider
     */
    public function providerBookings()
    {
        return $this->hasMany(Booking::class, 'provider_id');
    }

    /**
     * Get bookings as serviceman
     */
    public function servicemanBookings()
    {
        return $this->hasMany(Booking::class, 'serviceman_id');
    }

    /**
     * Get reviews received as provider
     */
    public function receivedReviews()
    {
        return $this->hasMany(Review::class, 'provider_id');
    }

    /**
     * Get reviews given as client
     */
    public function givenReviews()
    {
        return $this->hasMany(Review::class, 'client_id');
    }

    /**
     * Get average rating as provider
     */
    public function getAverageRatingAttribute(): float
    {
        return $this->receivedReviews()->avg('rating') ?? 0;
    }

    /**
     * Get total reviews count as provider
     */
    public function getTotalReviewsAttribute(): int
    {
        return $this->receivedReviews()->count();
    }

    /**
     * Get profile data for specific role
     */
    public function getProfileData(string $key = null)
    {
        if ($key) {
            return $this->profile_data[$key] ?? null;
        }
        return $this->profile_data ?? [];
    }

    /**
     * Set profile data for specific role
     */
    public function setProfileData(string $key, $value): void
    {
        $profileData = $this->profile_data ?? [];
        $profileData[$key] = $value;
        $this->update(['profile_data' => $profileData]);
    }

    /**
     * Get avatar URL
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=4F46E5&background=E0E7FF';
    }
}
