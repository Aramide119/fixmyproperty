<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// class Conversation extends Model
// {
//     use HasFactory;

//     /**
//      * The attributes that are mass assignable.
//      *
//      * @var array<int, string>
//      */
//     protected $fillable = [
//         'user_id',
//         'artisan_user_id',
//     ];

//     /**
//      * Get the client user in this conversation.
//      */
//     public function client()
//     {
//         return $this->belongsTo(User::class, 'user_id');
//     }

//     /**
//      * Get the artisan user in this conversation.
//      */
//     public function artisan()
//     {
//         return $this->belongsTo(User::class, 'artisan_user_id');
//     }

//     /**
//      * Get all messages in this conversation.
//      */
//     public function messages()
//     {
//         return $this->hasMany(Message::class);
//     }

//     /**
//      * Get the last message in this conversation.
//      */
//     public function lastMessage()
//     {
//         return $this->hasOne(Message::class)->latestOfMany();
//     }

//     /**
//      * Get the other participant in the conversation.
//      */
//     public function otherParticipant($userId)
//     {
//         return $this->user_id === $userId 
//             ? $this->artisan 
//             : $this->client;
//     }
// }

// Message Model
class Message extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'conversation_id',
        'sender_id',
        'receiver_id',
        'message',
        'attachment_path',
        'attachment_name',
        'attachment_type',
        'attachment_size',
        'read_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'read_at' => 'datetime',
        'attachment_size' => 'integer',
    ];

    /**
     * Get the conversation this message belongs to.
     */
    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    /**
     * Get the sender of this message.
     */
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Get the receiver of this message.
     */
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    /**
     * Check if message is read.
     */
    public function isRead()
    {
        return !is_null($this->read_at);
    }

    /**
     * Mark message as read.
     */
    public function markAsRead()
    {
        if (!$this->isRead()) {
            $this->update(['read_at' => now()]);
        }
    }

    /**
     * Scope to get unread messages.
     */
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }
}