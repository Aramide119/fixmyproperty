<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Artisan extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'category_id',
        'bio',
        'phone',
        'avatar',
        'experience_years',
        'service_areas',
        'service_radius',
        'availability',
        'pricing_type',
        'hourly_rate',
        'starting_rate',
        'average_rating',
        'total_jobs_completed',
        'is_verified',
        'is_active',
        'verification_status',
        'id_document',
        'verified_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
        'experience_years' => 'integer',
        'service_radius' => 'integer',
        'hourly_rate' => 'decimal:2',
        'starting_rate' => 'decimal:2',
        'average_rating' => 'decimal:2',
        'total_jobs_completed' => 'integer',
        'verified_at' => 'datetime',
    ];

    /**
     * Get the user that owns the artisan profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the category of this artisan.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the skills associated with this artisan.
     */
    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'artisan_skills')
            ->withTimestamps();
    }

    /**
     * Get all bids submitted by this artisan.
     */
    public function bids()
    {
        return $this->hasMany(Bid::class);
    }

    /**
     * Get all reviews for this artisan.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get portfolio photos for this artisan.
     */
    public function portfolioPhotos()
    {
        return $this->hasMany(PortfolioPhoto::class);
    }

    /**
     * Get certifications for this artisan.
     */
    public function certifications()
    {
        return $this->hasMany(Certification::class);
    }

    /**
     * Get clients who favorited this artisan.
     */
    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites', 'artisan_id', 'user_id')
            ->withTimestamps();
    }

    /**
     * Scope to get only verified artisans.
     */
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    /**
     * Scope to get only active artisans.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get the full name of the artisan.
     */
    public function getFullNameAttribute()
    {
        return $this->user->name;
    }

    /**
     * Update average rating when new review is added.
     */
    public function updateAverageRating()
    {
        $this->average_rating = $this->reviews()->avg('rating');
        $this->save();
    }

    /**
     * Increment total jobs completed.
     */
    public function incrementJobsCompleted()
    {
        $this->increment('total_jobs_completed');
    }
}