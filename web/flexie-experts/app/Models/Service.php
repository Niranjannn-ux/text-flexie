<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'provider_id',
        'category_id',
        'title',
        'slug',
        'description',
        'short_description',
        'images',
        'base_price',
        'price_unit',
        'pricing_options',
        'features',
        'requirements',
        'location',
        'latitude',
        'longitude',
        'min_duration',
        'max_duration',
        'is_available',
        'is_featured',
        'rating',
        'review_count',
        'booking_count',
        'availability_schedule',
    ];

    protected $casts = [
        'images' => 'array',
        'pricing_options' => 'array',
        'features' => 'array',
        'requirements' => 'array',
        'availability_schedule' => 'array',
        'base_price' => 'decimal:2',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'rating' => 'decimal:2',
        'is_available' => 'boolean',
        'is_featured' => 'boolean',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($service) {
            if (empty($service->slug)) {
                $service->slug = Str::slug($service->title);
            }
        });
    }

    /**
     * Get the provider of this service
     */
    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }

    /**
     * Get the category of this service
     */
    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    /**
     * Get bookings for this service
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get reviews for this service
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Scope for available services
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    /**
     * Scope for featured services
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for services by category
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope for services by provider
     */
    public function scopeByProvider($query, $providerId)
    {
        return $query->where('provider_id', $providerId);
    }

    /**
     * Scope for services by location
     */
    public function scopeNearLocation($query, $latitude, $longitude, $radius = 50)
    {
        return $query->whereRaw(
            "ST_Distance_Sphere(POINT(longitude, latitude), POINT(?, ?)) <= ?",
            [$longitude, $latitude, $radius * 1000]
        );
    }

    /**
     * Get service images URLs
     */
    public function getImageUrlsAttribute(): array
    {
        if (!$this->images) {
            return [asset('images/service-placeholder.jpg')];
        }
        
        return array_map(function ($image) {
            return asset('storage/' . $image);
        }, $this->images);
    }

    /**
     * Get primary image URL
     */
    public function getPrimaryImageUrlAttribute(): string
    {
        $images = $this->image_urls;
        return $images[0] ?? asset('images/service-placeholder.jpg');
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->base_price, 2);
    }

    /**
     * Get price per unit text
     */
    public function getPricePerUnitAttribute(): string
    {
        $units = [
            'per_hour' => 'per hour',
            'per_day' => 'per day',
            'per_project' => 'per project',
            'per_person' => 'per person',
            'per_event' => 'per event',
        ];
        
        return $units[$this->price_unit] ?? $this->price_unit;
    }

    /**
     * Get service URL
     */
    public function getUrlAttribute(): string
    {
        return route('services.show', $this->slug);
    }

    /**
     * Update rating and review count
     */
    public function updateRating(): void
    {
        $reviews = $this->reviews();
        $this->update([
            'rating' => $reviews->avg('rating') ?? 0,
            'review_count' => $reviews->count(),
        ]);
    }

    /**
     * Increment booking count
     */
    public function incrementBookingCount(): void
    {
        $this->increment('booking_count');
    }
}
