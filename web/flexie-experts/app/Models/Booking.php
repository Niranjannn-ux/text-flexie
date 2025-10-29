<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_number',
        'client_id',
        'provider_id',
        'service_id',
        'serviceman_id',
        'status',
        'scheduled_date',
        'start_time',
        'end_time',
        'duration_hours',
        'total_amount',
        'commission_amount',
        'provider_amount',
        'service_details',
        'client_requirements',
        'special_instructions',
        'location',
        'latitude',
        'longitude',
        'cancellation_reason',
        'cancelled_at',
        'completed_at',
    ];

    protected $casts = [
        'scheduled_date' => 'datetime',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'cancelled_at' => 'datetime',
        'completed_at' => 'datetime',
        'service_details' => 'array',
        'client_requirements' => 'array',
        'total_amount' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'provider_amount' => 'decimal:2',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($booking) {
            if (empty($booking->booking_number)) {
                $booking->booking_number = 'FE' . strtoupper(Str::random(8));
            }
        });
    }

    /**
     * Get the client
     */
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    /**
     * Get the provider
     */
    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }

    /**
     * Get the serviceman
     */
    public function serviceman()
    {
        return $this->belongsTo(User::class, 'serviceman_id');
    }

    /**
     * Get the service
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Get payments for this booking
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get reviews for this booking
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Scope for bookings by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for bookings by client
     */
    public function scopeByClient($query, $clientId)
    {
        return $query->where('client_id', $clientId);
    }

    /**
     * Scope for bookings by provider
     */
    public function scopeByProvider($query, $providerId)
    {
        return $query->where('provider_id', $providerId);
    }

    /**
     * Scope for bookings by serviceman
     */
    public function scopeByServiceman($query, $servicemanId)
    {
        return $query->where('serviceman_id', $servicemanId);
    }

    /**
     * Scope for upcoming bookings
     */
    public function scopeUpcoming($query)
    {
        return $query->where('scheduled_date', '>', now());
    }

    /**
     * Scope for past bookings
     */
    public function scopePast($query)
    {
        return $query->where('scheduled_date', '<', now());
    }

    /**
     * Check if booking can be cancelled
     */
    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']) && 
               $this->start_time > now()->addHours(24);
    }

    /**
     * Check if booking can be completed
     */
    public function canBeCompleted(): bool
    {
        return $this->status === 'in_progress';
    }

    /**
     * Get formatted total amount
     */
    public function getFormattedTotalAmountAttribute(): string
    {
        return '$' . number_format($this->total_amount, 2);
    }

    /**
     * Get formatted provider amount
     */
    public function getFormattedProviderAmountAttribute(): string
    {
        return '$' . number_format($this->provider_amount, 2);
    }

    /**
     * Get formatted commission amount
     */
    public function getFormattedCommissionAmountAttribute(): string
    {
        return '$' . number_format($this->commission_amount, 2);
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClassAttribute(): string
    {
        $classes = [
            'pending' => 'badge-warning',
            'confirmed' => 'badge-primary',
            'in_progress' => 'badge-primary',
            'completed' => 'badge-success',
            'cancelled' => 'badge-danger',
            'disputed' => 'badge-danger',
        ];
        
        return $classes[$this->status] ?? 'badge-secondary';
    }

    /**
     * Get status text
     */
    public function getStatusTextAttribute(): string
    {
        $texts = [
            'pending' => 'Pending',
            'confirmed' => 'Confirmed',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'disputed' => 'Disputed',
        ];
        
        return $texts[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Cancel booking
     */
    public function cancel(string $reason = null): void
    {
        $this->update([
            'status' => 'cancelled',
            'cancellation_reason' => $reason,
            'cancelled_at' => now(),
        ]);
    }

    /**
     * Complete booking
     */
    public function complete(): void
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
        
        // Update service booking count
        $this->service->incrementBookingCount();
    }
}
