<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - Fix My Property</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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
            --warning-yellow: #F59E0B;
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
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Sora', sans-serif;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 280px;
            background: white;
            border-right: 1px solid var(--border-gray);
            padding: 2rem 0;
            overflow-y: auto;
        }
        
        .logo {
            padding: 0 1.5rem 2rem;
            border-bottom: 1px solid var(--border-gray);
            margin-bottom: 2rem;
        }
        
        .logo h3 {
            color: var(--primary-blue);
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .sidebar-nav {
            list-style: none;
            padding: 0;
        }
        
        .sidebar-nav li {
            margin-bottom: 0.5rem;
        }
        
        .sidebar-nav a {
            display: flex;
            align-items: center;
            padding: 0.875rem 1.5rem;
            color: #6B7280;
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background: linear-gradient(90deg, rgba(30,64,175,0.1) 0%, transparent 100%);
            color: var(--primary-blue);
            border-right: 3px solid var(--primary-blue);
        }
        
        .sidebar-nav i {
            margin-right: 1rem;
            width: 20px;
            text-align: center;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 2rem;
        }
        
        /* Top Bar */
        .top-bar {
            background: white;
            padding: 1.5rem 2rem;
            border-radius: 1rem;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        
        .welcome-text h2 {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }
        
        .welcome-text p {
            color: #6B7280;
            margin: 0;
        }
        
        .top-actions {
            display: flex;
            gap: 1rem;
        }
        
        .btn-post-job {
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
        }
        
        .btn-post-job:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3);
        }
        
        .notification-btn {
            position: relative;
            background: white;
            border: 1px solid var(--border-gray);
            width: 45px;
            height: 45px;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .notification-btn:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--accent-orange);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.75rem;
            border-radius: 1rem;
            border-left: 4px solid var(--primary-blue);
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .stat-card.orange {
            border-left-color: var(--accent-orange);
        }
        
        .stat-card.green {
            border-left-color: var(--success-green);
        }
        
        .stat-card.yellow {
            border-left-color: var(--warning-yellow);
        }
        
        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .stat-label {
            color: #6B7280;
            font-size: 0.875rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        
        .stat-icon.blue {
            background: rgba(30, 64, 175, 0.1);
            color: var(--primary-blue);
        }
        
        .stat-icon.orange {
            background: rgba(249, 115, 22, 0.1);
            color: var(--accent-orange);
        }
        
        .stat-icon.green {
            background: rgba(22, 163, 74, 0.1);
            color: var(--success-green);
        }
        
        .stat-icon.yellow {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-yellow);
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-dark);
        }
        
        .stat-footer {
            margin-top: 0.75rem;
            font-size: 0.875rem;
            color: #6B7280;
        }
        
        /* Jobs Section */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .view-all-link {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .view-all-link:hover {
            text-decoration: underline;
        }
        
        .jobs-container {
            background: white;
            border-radius: 1rem;
            padding: 0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        
        .job-card {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-gray);
            transition: background 0.3s;
        }
        
        .job-card:last-child {
            border-bottom: none;
        }
        
        .job-card:hover {
            background: var(--bg-light);
        }
        
        .job-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }
        
        .job-title {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }
        
        .job-meta {
            display: flex;
            gap: 1.5rem;
            font-size: 0.875rem;
            color: #6B7280;
            margin-bottom: 1rem;
        }
        
        .job-meta span {
            display: flex;
            align-items: center;
            gap: 0.375rem;
        }
        
        .status-badge {
            padding: 0.375rem 0.875rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-badge.pending {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-yellow);
        }
        
        .status-badge.in-progress {
            background: rgba(30, 64, 175, 0.1);
            color: var(--primary-blue);
        }
        
        .status-badge.completed {
            background: rgba(22, 163, 74, 0.1);
            color: var(--success-green);
        }
        
        .job-description {
            color: #6B7280;
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        
        .job-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .artisan-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .artisan-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .artisan-name {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.875rem;
        }
        
        .artisan-rating {
            color: var(--warning-yellow);
            font-size: 0.75rem;
        }
        
        .job-actions {
            display: flex;
            gap: 0.75rem;
        }
        
        .btn-sm {
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-outline {
            background: white;
            border: 1px solid var(--border-gray);
            color: var(--text-dark);
        }
        
        .btn-outline:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }
        
        .btn-primary-sm {
            background: var(--primary-blue);
            color: white;
        }
        
        .btn-primary-sm:hover {
            background: #1e3a8a;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            
            .main-content {
                margin-left: 70px;
            }
            
            .sidebar-nav span {
                display: none;
            }
            
            .logo h3 {
                font-size: 1rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="logo">
            <h3><i class="fas fa-tools"></i> Fix My Property</h3>
        </div>
        <ul class="sidebar-nav">
            <li><a href="#" class="active"><i class="fas fa-th-large"></i> <span>Dashboard</span></a></li>
            <li><a href="{{route('client.jobs.index')}}"><i class="fas fa-plus-circle"></i> <span>Post a Job</span></a></li>
            <li><a href="my-jobs.html"><i class="fas fa-briefcase"></i> <span>My Jobs</span></a></li>
            <li><a href="{{route('artisan')}}"><i class="fas fa-search"></i> <span>Browse Artisans</span></a></li>
            <li><a href="{{route('messages')}}"><i class="fas fa-comment"></i> <span>Messages</span></a></li>
            <li><a href="payments.html"><i class="fas fa-wallet"></i> <span>Payments</span></a></li>
            <li><a href="favorites.html"><i class="fas fa-heart"></i> <span>Favorites</span></a></li>
            <li><a href="settings.html"><i class="fas fa-cog"></i> <span>Settings</span></a></li>
            <li><a href="{{ route('logout')}}"><i class="fas fa-sign-out-alt"></i> <span>Log Out</span></a></li>
        </ul>
    </aside>
    
    <!-- Main Content -->
    <main class="main-content">
        
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="welcome-text">
                <h2>Welcome back, Kudirat! 👋</h2>
                <p>Here's what's happening with your jobs today</p>
            </div>
            <div class="top-actions">
                <button class="notification-btn">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">3</span>
                </button>
                <button class="btn-post-job" onclick="window.location.href='post-job.html'">
                    <i class="fas fa-plus"></i> Post a Job
                </button>
            </div>
        </div>
        
        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <span class="stat-label">Active Jobs</span>
                    <div class="stat-icon blue">
                        <i class="fas fa-briefcase"></i>
                    </div>
                </div>
                <div class="stat-value">3</div>
                <div class="stat-footer">2 in progress, 1 pending</div>
            </div>
            
            <div class="stat-card orange">
                <div class="stat-header">
                    <span class="stat-label">Total Spent</span>
                    <div class="stat-icon orange">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
                <div class="stat-value">₦450K</div>
                <div class="stat-footer">Across 12 completed jobs</div>
            </div>
            
            <div class="stat-card green">
                <div class="stat-header">
                    <span class="stat-label">Completed Jobs</span>
                    <div class="stat-icon green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="stat-value">12</div>
                <div class="stat-footer">100% satisfaction rate</div>
            </div>
            
            <div class="stat-card yellow">
                <div class="stat-header">
                    <span class="stat-label">New Bids</span>
                    <div class="stat-icon yellow">
                        <i class="fas fa-hand-paper"></i>
                    </div>
                </div>
                <div class="stat-value">5</div>
                <div class="stat-footer">On pending jobs</div>
            </div>
        </div>
        
        <!-- Recent Jobs -->
        <div class="section-header">
            <h3 class="section-title">Recent Jobs</h3>
            <a href="my-jobs.html" class="view-all-link">
                View All <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        
        <div class="jobs-container">
            <div class="job-card">
                <div class="job-header">
                    <div>
                        <h4 class="job-title">Electrical Wiring Installation</h4>
                        <div class="job-meta">
                            <span><i class="fas fa-map-marker-alt"></i> Wuse 2, Abuja</span>
                            <span><i class="fas fa-calendar"></i> Posted 2 days ago</span>
                            <span><i class="fas fa-tag"></i> ₦85,000</span>
                        </div>
                    </div>
                    <span class="status-badge in-progress">In Progress</span>
                </div>
                <p class="job-description">
                    Need complete electrical rewiring for a 3-bedroom apartment. Should include new outlets, switches, and circuit breaker upgrade.
                </p>
                <div class="job-footer">
                    <div class="artisan-info">
                        <img src="https://i.pravatar.cc/150?img=12" alt="Artisan" class="artisan-avatar">
                        <div>
                            <div class="artisan-name">Chinedu Okafor</div>
                            <div class="artisan-rating">
                                <i class="fas fa-star"></i> 4.8
                            </div>
                        </div>
                    </div>
                    <div class="job-actions">
                        <button class="btn-sm btn-outline"><i class="fas fa-comment"></i> Message</button>
                        <button class="btn-sm btn-primary-sm">View Details</button>
                    </div>
                </div>
            </div>
            
            <div class="job-card">
                <div class="job-header">
                    <div>
                        <h4 class="job-title">Kitchen Plumbing Repair</h4>
                        <div class="job-meta">
                            <span><i class="fas fa-map-marker-alt"></i> Maitama, Abuja</span>
                            <span><i class="fas fa-calendar"></i> Posted 5 days ago</span>
                            <span><i class="fas fa-tag"></i> ₦45,000</span>
                        </div>
                    </div>
                    <span class="status-badge completed">Completed</span>
                </div>
                <p class="job-description">
                    Fix leaking kitchen sink, replace faulty faucet, and check all pipe connections.
                </p>
                <div class="job-footer">
                    <div class="artisan-info">
                        <img src="https://i.pravatar.cc/150?img=68" alt="Artisan" class="artisan-avatar">
                        <div>
                            <div class="artisan-name">Ibrahim Musa</div>
                            <div class="artisan-rating">
                                <i class="fas fa-star"></i> 4.7
                            </div>
                        </div>
                    </div>
                    <div class="job-actions">
                        <button class="btn-sm btn-outline"><i class="fas fa-star"></i> Rate</button>
                        <button class="btn-sm btn-primary-sm">View Details</button>
                    </div>
                </div>
            </div>
            
            <div class="job-card">
                <div class="job-header">
                    <div>
                        <h4 class="job-title">Interior House Painting</h4>
                        <div class="job-meta">
                            <span><i class="fas fa-map-marker-alt"></i> Gwarinpa, Abuja</span>
                            <span><i class="fas fa-calendar"></i> Posted 1 day ago</span>
                            <span><i class="fas fa-tag"></i> ₦120,000</span>
                        </div>
                    </div>
                    <span class="status-badge pending">Pending</span>
                </div>
                <p class="job-description">
                    Looking for a professional painter to repaint living room, dining area, and 2 bedrooms. Paint will be provided.
                </p>
                <div class="job-footer">
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-users" style="color: var(--primary-blue);"></i>
                        <span style="font-size: 0.875rem; font-weight: 600;">5 Bids Received</span>
                    </div>
                    <div class="job-actions">
                        <button class="btn-sm btn-outline">View Bids</button>
                        <button class="btn-sm btn-primary-sm">Select Artisan</button>
                    </div>
                </div>
            </div>
        </div>
        
    </main>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>