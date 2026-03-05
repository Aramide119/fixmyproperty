<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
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
        'user_type', // 'client' or 'artisan'
        'is_active',
        'email_verified_at',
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
        'is_active' => 'boolean',
    ];

    /**
     * Check if user is a client.
     */
    public function isClient(): bool
    {
        return $this->user_type === 'client';
    }

    /**
     * Check if user is an artisan.
     */
    public function isArtisan(): bool
    {
        return $this->user_type === 'artisan';
    }

    /**
     * Get the artisan profile for this user.
     */
    public function artisan()
    {
        return $this->hasOne(Artisan::class);
    }

    /**
     * Get all jobs posted by this user (if client).
     */
    public function jobs()
    {
        return $this->hasMany(Job::class);
    }

    /**
     * Get favorite artisans for this user (if client).
     */
    public function favoriteArtisans()
    {
        return $this->belongsToMany(Artisan::class, 'favorites', 'user_id', 'artisan_id')
            ->withTimestamps();
    }

    /**
     * Get all conversations where user is a participant.
     */
    public function conversations()
    {
        return $this->hasMany(Conversation::class, 'user_id')
            ->orWhere('artisan_user_id', $this->id);
    }

    /**
     * Get all messages sent by this user.
     */
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /**
     * Get all messages received by this user.
     */
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    /**
     * Get all reviews written by this user.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get unread messages count.
     */
    public function unreadMessagesCount()
    {
        return $this->receivedMessages()
            ->whereNull('read_at')
            ->count();
    }
}