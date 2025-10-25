<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guide extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'experience_years',
        'is_active',
    ];

    protected $casts = [
        'experience_years' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Get all bookings for this guide.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(HuntingBooking::class);
    }

    /**
     * Check if guide is available on a specific date.
     */
    public function isAvailableOn(string $date): bool
    {
        return !$this->bookings()
            ->where('date', $date)
            ->exists();
    }

    /**
     * Scope to get only active guides.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter by minimum experience.
     */
    public function scopeMinExperience($query, int $years)
    {
        return $query->where('experience_years', '>=', $years);
    }
}

