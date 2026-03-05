<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Job extends Model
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
        'artisan_id',
        'title',
        'description',
        'location',
        'budget_min',
        'budget_max',
        'budget_type',
        'final_amount',
        'status',
        'start_date',
        'duration',
        'completed_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'budget_min' => 'decimal:2',
        'budget_max' => 'decimal:2',
        'final_amount' => 'decimal:2',
        'start_date' => 'date',
        'completed_at' => 'datetime',
    ];

    /**
     * Status constants.
     */
    const STATUS_PENDING = 'pending';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * Get the user who posted this job.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the category of this job.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the artisan assigned to this job.
     */
    public function artisan()
    {
        return $this->belongsTo(Artisan::class);
    }

    /**
     * Get all bids for this job.
     */
    public function bids()
    {
        return $this->hasMany(Bid::class);
    }

    /**
     * Get accepted bid for this job.
     */
    public function acceptedBid()
    {
        return $this->hasOne(Bid::class)->where('status', 'accepted');
    }

    /**
     * Get all photos for this job.
     */
    public function photos()
    {
        return $this->hasMany(JobPhoto::class);
    }

    /**
     * Get the review for this job.
     */
    public function review()
    {
        return $this->hasOne(Review::class);
    }

    /**
     * Scope to get pending jobs.
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope to get in progress jobs.
     */
    public function scopeInProgress($query)
    {
        return $query->where('status', self::STATUS_IN_PROGRESS);
    }

    /**
     * Scope to get completed jobs.
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /**
     * Check if job is pending.
     */
    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if job is in progress.
     */
    public function isInProgress()
    {
        return $this->status === self::STATUS_IN_PROGRESS;
    }

    /**
     * Check if job is completed.
     */
    public function isCompleted()
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Get budget display string.
     */
    public function getBudgetDisplayAttribute()
    {
        if ($this->budget_type === 'fixed') {
            return '₦' . number_format($this->budget_min, 0);
        } elseif ($this->budget_type === 'range') {
            return '₦' . number_format($this->budget_min, 0) . ' - ₦' . number_format($this->budget_max, 0);
        } elseif ($this->budget_type === 'hourly') {
            return '₦' . number_format($this->budget_min, 0) . '/hour';
        } else {
            return 'Negotiable';
        }
    }

    /**
     * Get status badge color.
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'warning',
            'in_progress' => 'primary',
            'completed' => 'success',
            'cancelled' => 'danger',
            default => 'secondary',
        };
    }
}