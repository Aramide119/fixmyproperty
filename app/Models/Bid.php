<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bid extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'job_id',
        'artisan_id',
        'amount',
        'description',
        'estimated_duration',
        'start_date',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'start_date' => 'date',
    ];

    /**
     * Status constants.
     */
    const STATUS_PENDING = 'pending';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_REJECTED = 'rejected';
    const STATUS_WITHDRAWN = 'withdrawn';

    /**
     * Get the job this bid is for.
     */
    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    /**
     * Get the artisan who submitted this bid.
     */
    public function artisan()
    {
        return $this->belongsTo(Artisan::class);
    }

    /**
     * Scope to get pending bids.
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope to get accepted bids.
     */
    public function scopeAccepted($query)
    {
        return $query->where('status', self::STATUS_ACCEPTED);
    }

    /**
     * Check if bid is pending.
     */
    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if bid is accepted.
     */
    public function isAccepted()
    {
        return $this->status === self::STATUS_ACCEPTED;
    }

    /**
     * Accept this bid.
     */
    public function accept()
    {
        $this->update(['status' => self::STATUS_ACCEPTED]);
        
        // Update job with artisan and change status
        $this->job->update([
            'artisan_id' => $this->artisan_id,
            'status' => Job::STATUS_IN_PROGRESS,
            'final_amount' => $this->amount,
        ]);

        // Reject other bids for this job
        $this->job->bids()
            ->where('id', '!=', $this->id)
            ->where('status', self::STATUS_PENDING)
            ->update(['status' => self::STATUS_REJECTED]);
    }
}