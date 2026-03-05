<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Fix My Property</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-blue: #1E40AF;
            --accent-orange: #F97316;
            --bg-light: #F9FAFB;
            --text-dark: #111827;
            --border-gray: #E5E7EB;
            --success-green: #16A34A;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Work Sans', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            overflow: hidden;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Sora', sans-serif;
        }
        
        /* Layout */
        .messages-container {
            display: flex;
            height: 100vh;
        }
        
        /* Conversations Sidebar */
        .conversations-sidebar {
            width: 380px;
            background: white;
            border-right: 1px solid var(--border-gray);
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-gray);
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 1rem;
            font-size: 0.875rem;
        }
        
        .sidebar-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .search-box {
            position: relative;
        }
        
        .search-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.75rem;
            border: 2px solid var(--border-gray);
            border-radius: 0.5rem;
            font-size: 0.875rem;
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--primary-blue);
        }
        
        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6B7280;
        }
        
        .conversations-list {
            flex: 1;
            overflow-y: auto;
        }
        
        .conversation-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.5rem;
            cursor: pointer;
            transition: background 0.3s;
            border-left: 3px solid transparent;
        }
        
        .conversation-item:hover {
            background: var(--bg-light);
        }
        
        .conversation-item.active {
            background: rgba(30, 64, 175, 0.05);
            border-left-color: var(--primary-blue);
        }
        
        .conversation-avatar {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--border-gray);
            position: relative;
            flex-shrink: 0;
        }
        
        .online-indicator {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 12px;
            height: 12px;
            background: var(--success-green);
            border: 2px solid white;
            border-radius: 50%;
        }
        
        .conversation-content {
            flex: 1;
            min-width: 0;
        }
        
        .conversation-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 0.25rem;
        }
        
        .conversation-name {
            font-weight: 700;
            font-size: 0.938rem;
        }
        
        .conversation-time {
            font-size: 0.75rem;
            color: #6B7280;
        }
        
        .conversation-preview {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem;
        }
        
        .conversation-message {
            font-size: 0.875rem;
            color: #6B7280;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .conversation-item.active .conversation-message,
        .unread .conversation-message {
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .unread-badge {
            background: var(--primary-blue);
            color: white;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.25rem 0.625rem;
            border-radius: 2rem;
            min-width: 24px;
            text-align: center;
        }
        
        /* Chat Area */
        .chat-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: white;
        }
        
        .chat-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-gray);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .chat-user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .chat-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .chat-user-details h3 {
            font-size: 1.125rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }
        
        .chat-user-status {
            font-size: 0.875rem;
            color: #6B7280;
        }
        
        .online-status {
            color: var(--success-green);
        }
        
        .chat-actions {
            display: flex;
            gap: 0.75rem;
        }
        
        .action-btn {
            width: 40px;
            height: 40px;
            border: 1px solid var(--border-gray);
            border-radius: 0.5rem;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            color: var(--text-dark);
        }
        
        .action-btn:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }
        
        /* Messages */
        .messages-area {
            flex: 1;
            overflow-y: auto;
            padding: 2rem;
            background: var(--bg-light);
        }
        
        .date-divider {
            text-align: center;
            margin: 1.5rem 0;
        }
        
        .date-divider span {
            background: white;
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            color: #6B7280;
            font-weight: 600;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        
        .message {
            display: flex;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }
        
        .message.sent {
            flex-direction: row-reverse;
        }
        
        .message-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }
        
        .message-content {
            max-width: 60%;
        }
        
        .message.sent .message-content {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }
        
        .message-bubble {
            background: white;
            padding: 0.875rem 1.125rem;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            margin-bottom: 0.375rem;
        }
        
        .message.sent .message-bubble {
            background: var(--primary-blue);
            color: white;
        }
        
        .message-text {
            line-height: 1.5;
            font-size: 0.938rem;
        }
        
        .message-time {
            font-size: 0.75rem;
            color: #6B7280;
            padding: 0 0.5rem;
        }
        
        .message-attachment {
            background: white;
            border: 1px solid var(--border-gray);
            border-radius: 0.75rem;
            padding: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 0.5rem;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .message-attachment:hover {
            border-color: var(--primary-blue);
        }
        
        .attachment-icon {
            width: 45px;
            height: 45px;
            background: rgba(30, 64, 175, 0.1);
            color: var(--primary-blue);
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        
        .attachment-info {
            flex: 1;
        }
        
        .attachment-name {
            font-weight: 600;
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }
        
        .attachment-size {
            font-size: 0.75rem;
            color: #6B7280;
        }
        
        /* Input Area */
        .input-area {
            padding: 1.5rem;
            border-top: 1px solid var(--border-gray);
            background: white;
        }
        
        .input-container {
            display: flex;
            gap: 1rem;
            align-items: flex-end;
        }
        
        .attach-btn {
            width: 45px;
            height: 45px;
            border: 1px solid var(--border-gray);
            border-radius: 0.5rem;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            color: var(--text-dark);
            flex-shrink: 0;
        }
        
        .attach-btn:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }
        
        .message-input-wrapper {
            flex: 1;
            position: relative;
        }
        
        .message-input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid var(--border-gray);
            border-radius: 0.75rem;
            font-size: 0.938rem;
            resize: none;
            max-height: 120px;
            font-family: 'Work Sans', sans-serif;
        }
        
        .message-input:focus {
            outline: none;
            border-color: var(--primary-blue);
        }
        
        .send-btn {
            width: 45px;
            height: 45px;
            background: var(--primary-blue);
            border: none;
            border-radius: 0.5rem;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            flex-shrink: 0;
        }
        
        .send-btn:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
        }
        
        .send-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        /* Empty State */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: #6B7280;
        }
        
        .empty-icon {
            font-size: 5rem;
            margin-bottom: 1.5rem;
            opacity: 0.3;
        }
        
        .empty-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }
        
        .empty-text {
            font-size: 1rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .conversations-sidebar {
                width: 100%;
            }
            
            .chat-area {
                display: none;
            }
            
            .conversations-sidebar.hide-mobile {
                display: none;
            }
            
            .chat-area.show-mobile {
                display: flex;
            }
        }
    </style>
</head>
<body>
    
    <div class="messages-container">
        
        <!-- Conversations Sidebar -->
        <aside class="conversations-sidebar">
            <div class="sidebar-header">
                <a href="client-dashboard.html" class="back-link">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
                <h2 class="sidebar-title">Messages</h2>
                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="search-input" placeholder="Search conversations...">
                </div>
            </div>
            
            <div class="conversations-list">
                
                <div class="conversation-item active">
                    <div style="position: relative;">
                        <img src="https://i.pravatar.cc/150?img=12" alt="User" class="conversation-avatar">
                        <span class="online-indicator"></span>
                    </div>
                    <div class="conversation-content">
                        <div class="conversation-header">
                            <span class="conversation-name">Chinedu Okafor</span>
                            <span class="conversation-time">2 min</span>
                        </div>
                        <div class="conversation-preview">
                            <p class="conversation-message">I can start the project tomorrow morning...</p>
                        </div>
                    </div>
                </div>
                
                <div class="conversation-item unread">
                    <div style="position: relative;">
                        <img src="https://i.pravatar.cc/150?img=33" alt="User" class="conversation-avatar">
                    </div>
                    <div class="conversation-content">
                        <div class="conversation-header">
                            <span class="conversation-name">Amina Bello</span>
                            <span class="conversation-time">1 hour</span>
                        </div>
                        <div class="conversation-preview">
                            <p class="conversation-message">Thank you for considering my bid</p>
                            <span class="unread-badge">2</span>
                        </div>
                    </div>
                </div>
                
                <div class="conversation-item">
                    <div style="position: relative;">
                        <img src="https://i.pravatar.cc/150?img=68" alt="User" class="conversation-avatar">
                    </div>
                    <div class="conversation-content">
                        <div class="conversation-header">
                            <span class="conversation-name">Ibrahim Musa</span>
                            <span class="conversation-time">3 hours</span>
                        </div>
                        <div class="conversation-preview">
                            <p class="conversation-message">The job is completed. Please confirm</p>
                        </div>
                    </div>
                </div>
                
                <div class="conversation-item unread">
                    <div style="position: relative;">
                        <img src="https://i.pravatar.cc/150?img=25" alt="User" class="conversation-avatar">
                        <span class="online-indicator"></span>
                    </div>
                    <div class="conversation-content">
                        <div class="conversation-header">
                            <span class="conversation-name">Funke Adeyemi</span>
                            <span class="conversation-time">Yesterday</span>
                        </div>
                        <div class="conversation-preview">
                            <p class="conversation-message">I have submitted a quote for your project</p>
                            <span class="unread-badge">1</span>
                        </div>
                    </div>
                </div>
                
                <div class="conversation-item">
                    <div style="position: relative;">
                        <img src="https://i.pravatar.cc/150?img=51" alt="User" class="conversation-avatar">
                    </div>
                    <div class="conversation-content">
                        <div class="conversation-header">
                            <span class="conversation-name">Ahmed Yusuf</span>
                            <span class="conversation-time">2 days ago</span>
                        </div>
                        <div class="conversation-preview">
                            <p class="conversation-message">Perfect! See you then 👍</p>
                        </div>
                    </div>
                </div>
                
            </div>
        </aside>
        
        <!-- Chat Area -->
        <main class="chat-area">
            
            <!-- Chat Header -->
            <div class="chat-header">
                <div class="chat-user-info">
                    <img src="https://i.pravatar.cc/150?img=12" alt="User" class="chat-avatar">
                    <div class="chat-user-details">
                        <h3>Chinedu Okafor</h3>
                        <p class="chat-user-status online-status">
                            <i class="fas fa-circle" style="font-size: 0.5rem;"></i> Online
                        </p>
                    </div>
                </div>
                <div class="chat-actions">
                    <button class="action-btn" title="View Profile">
                        <i class="fas fa-user"></i>
                    </button>
                    <button class="action-btn" title="More Options">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                </div>
            </div>
            
            <!-- Messages Area -->
            <div class="messages-area">
                
                <div class="date-divider">
                    <span>Today</span>
                </div>
                
                <div class="message received">
                    <img src="https://i.pravatar.cc/150?img=12" alt="User" class="message-avatar">
                    <div class="message-content">
                        <div class="message-bubble">
                            <p class="message-text">Hi! I saw your job post for electrical wiring. I have over 8 years of experience with similar projects.</p>
                        </div>
                        <span class="message-time">10:30 AM</span>
                    </div>
                </div>
                
                <div class="message sent">
                    <img src="https://i.pravatar.cc/150?img=47" alt="You" class="message-avatar">
                    <div class="message-content">
                        <div class="message-bubble">
                            <p class="message-text">That's great! Can you provide more details about your experience with 3-bedroom apartments?</p>
                        </div>
                        <span class="message-time">10:32 AM</span>
                    </div>
                </div>
                
                <div class="message received">
                    <img src="https://i.pravatar.cc/150?img=12" alt="User" class="message-avatar">
                    <div class="message-content">
                        <div class="message-bubble">
                            <p class="message-text">Absolutely! I've completed over 50 residential wiring projects. Here's my portfolio and certification.</p>
                        </div>
                        <div class="message-attachment">
                            <div class="attachment-icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div class="attachment-info">
                                <div class="attachment-name">Certifications.pdf</div>
                                <div class="attachment-size">2.4 MB</div>
                            </div>
                            <i class="fas fa-download" style="color: var(--primary-blue);"></i>
                        </div>
                        <span class="message-time">10:35 AM</span>
                    </div>
                </div>
                
                <div class="message sent">
                    <img src="https://i.pravatar.cc/150?img=47" alt="You" class="message-avatar">
                    <div class="message-content">
                        <div class="message-bubble">
                            <p class="message-text">Impressive! What's your estimated timeline and cost for this project?</p>
                        </div>
                        <span class="message-time">10:40 AM</span>
                    </div>
                </div>
                
                <div class="message received">
                    <img src="https://i.pravatar.cc/150?img=12" alt="User" class="message-avatar">
                    <div class="message-content">
                        <div class="message-bubble">
                            <p class="message-text">Based on your description, I estimate 3-4 days for completion. My quote is ₦85,000 including materials.</p>
                        </div>
                        <span class="message-time">10:42 AM</span>
                    </div>
                </div>
                
                <div class="message sent">
                    <img src="https://i.pravatar.cc/150?img=47" alt="You" class="message-avatar">
                    <div class="message-content">
                        <div class="message-bubble">
                            <p class="message-text">That works for me. When can you start?</p>
                        </div>
                        <span class="message-time">11:15 AM</span>
                    </div>
                </div>
                
                <div class="message received">
                    <img src="https://i.pravatar.cc/150?img=12" alt="User" class="message-avatar">
                    <div class="message-content">
                        <div class="message-bubble">
                            <p class="message-text">I can start the project tomorrow morning at 8 AM. Does that work for you?</p>
                        </div>
                        <span class="message-time">Just now</span>
                    </div>
                </div>
                
            </div>
            
            <!-- Input Area -->
            <div class="input-area">
                <div class="input-container">
                    <button class="attach-btn" title="Attach file">
                        <i class="fas fa-paperclip"></i>
                    </button>
                    <div class="message-input-wrapper">
                        <textarea class="message-input" placeholder="Type your message..." rows="1"></textarea>
                    </div>
                    <button class="send-btn" title="Send message">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
            
        </main>
        
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-resize textarea
        const messageInput = document.querySelector('.message-input');
        messageInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 120) + 'px';
        });
        
        // Send message on Enter (Shift+Enter for new line)
        messageInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                // Send message logic here
                this.value = '';
                this.style.height = 'auto';
            }
        });
        
        // Scroll to bottom on load
        const messagesArea = document.querySelector('.messages-area');
        messagesArea.scrollTop = messagesArea.scrollHeight;
    </script>
    
</body>
</html>