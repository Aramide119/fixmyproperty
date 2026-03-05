<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Display a listing of conversations.
     */
    public function index()
    {
        $user = Auth::user();

        // Get all conversations for the authenticated user
        $conversations = Conversation::where(function($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->orWhere('artisan_user_id', $user->id);
        })
        ->with(['client', 'artisan', 'lastMessage'])
        ->withCount(['messages as unread_count' => function($query) use ($user) {
            $query->where('receiver_id', $user->id)
                  ->whereNull('read_at');
        }])
        ->orderBy('updated_at', 'desc')
        ->get();

        // Get the first conversation or null
        $activeConversation = $conversations->first();
        $messages = [];

        if ($activeConversation) {
            $messages = Message::where('conversation_id', $activeConversation->id)
                ->with('sender', 'receiver')
                ->orderBy('created_at', 'asc')
                ->get();

            // Mark messages as read
            Message::where('conversation_id', $activeConversation->id)
                ->where('receiver_id', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        return view('messages.index', compact('conversations', 'activeConversation', 'messages'));
    }

    /**
     * Display a specific conversation.
     */
    public function show(User $user)
    {
        $currentUser = Auth::user();

        // Find or create conversation between these two users
        $conversation = Conversation::where(function($query) use ($currentUser, $user) {
            $query->where('user_id', $currentUser->id)
                  ->where('artisan_user_id', $user->id);
        })
        ->orWhere(function($query) use ($currentUser, $user) {
            $query->where('user_id', $user->id)
                  ->where('artisan_user_id', $currentUser->id);
        })
        ->first();

        if (!$conversation) {
            // Create new conversation
            $conversation = Conversation::create([
                'user_id' => $currentUser->user_type === 'client' ? $currentUser->id : $user->id,
                'artisan_user_id' => $currentUser->user_type === 'artisan' ? $currentUser->id : $user->id,
            ]);
        }

        // Get all messages in this conversation
        $messages = Message::where('conversation_id', $conversation->id)
            ->with('sender', 'receiver')
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark messages as read
        Message::where('conversation_id', $conversation->id)
            ->where('receiver_id', $currentUser->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        // Get all conversations for sidebar
        $conversations = Conversation::where(function($query) use ($currentUser) {
            $query->where('user_id', $currentUser->id)
                  ->orWhere('artisan_user_id', $currentUser->id);
        })
        ->with(['client', 'artisan', 'lastMessage'])
        ->withCount(['messages as unread_count' => function($query) use ($currentUser) {
            $query->where('receiver_id', $currentUser->id)
                  ->whereNull('read_at');
        }])
        ->orderBy('updated_at', 'desc')
        ->get();

        return view('messages.index', compact('conversations', 'conversation', 'messages'))
            ->with('activeConversation', $conversation);
    }

    /**
     * Store a new message.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'message' => 'required|string|max:5000',
            'attachment' => 'nullable|file|max:10240', // 10MB
        ]);

        $user = Auth::user();
        
        // Get conversation
        $conversation = Conversation::findOrFail($request->conversation_id);

        // Determine receiver
        $receiverId = $conversation->user_id === $user->id 
            ? $conversation->artisan_user_id 
            : $conversation->user_id;

        // Create message
        $message = new Message([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'receiver_id' => $receiverId,
            'message' => $request->message,
        ]);

        // Handle attachment
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('message-attachments', 'public');
            
            $message->attachment_path = $path;
            $message->attachment_name = $file->getClientOriginalName();
            $message->attachment_type = $file->getClientMimeType();
            $message->attachment_size = $file->getSize();
        }

        $message->save();

        // Update conversation timestamp
        $conversation->touch();

        // Send notification to receiver
        $receiver = User::find($receiverId);
        $receiver->notify(new \App\Notifications\NewMessageReceived($message));

        // Return JSON for AJAX requests
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message->load('sender', 'receiver')
            ]);
        }

        return back();
    }

    /**
     * Mark message as read.
     */
    public function markAsRead(Message $message)
    {
        $user = Auth::user();

        // Only the receiver can mark as read
        if ($message->receiver_id === $user->id) {
            $message->update(['read_at' => now()]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Get unread message count.
     */
    public function unreadCount()
    {
        $user = Auth::user();

        $count = Message::where('receiver_id', $user->id)
            ->whereNull('read_at')
            ->count();

        return response()->json(['count' => $count]);
    }
}