<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Artisans - Fix My Property</title>
    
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
        
        .container-fluid {
            padding: 0;
        }
        
        /* Top Nav */
        .top-nav {
            background: white;
            border-bottom: 1px solid var(--border-gray);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .nav-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
        }
        
        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }
        
        /* Main Layout */
        .browse-layout {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 2rem;
        }
        
        /* Filters Sidebar */
        .filters-sidebar {
            background: white;
            padding: 1.5rem;
            border-radius: 1rem;
            height: fit-content;
            position: sticky;
            top: 90px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        
        .filter-section {
            margin-bottom: 2rem;
        }
        
        .filter-section:last-child {
            margin-bottom: 0;
        }
        
        .filter-title {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }
        
        .search-box {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        .search-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.75rem;
            border: 2px solid var(--border-gray);
            border-radius: 0.5rem;
            font-size: 0.875rem;
        }
        
        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6B7280;
        }
        
        .filter-option {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
            cursor: pointer;
        }
        
        .filter-checkbox {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        
        .filter-label {
            font-size: 0.875rem;
            cursor: pointer;
            flex: 1;
        }
        
        .filter-count {
            font-size: 0.75rem;
            color: #6B7280;
        }
        
        .rating-filter {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .rating-filter:hover {
            background: var(--bg-light);
        }
        
        .rating-stars {
            color: var(--warning-yellow);
        }
        
        .price-range {
            padding: 1rem 0;
        }
        
        .price-inputs {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .price-input {
            flex: 1;
            padding: 0.5rem;
            border: 2px solid var(--border-gray);
            border-radius: 0.5rem;
            font-size: 0.875rem;
        }
        
        .btn-apply-filters {
            width: 100%;
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 0.75rem;
            border-radius: 0.5rem;
            font-weight: 600;
            margin-top: 1.5rem;
            cursor: pointer;
        }
        
        .btn-clear-filters {
            width: 100%;
            background: white;
            color: var(--text-dark);
            border: 1px solid var(--border-gray);
            padding: 0.75rem;
            border-radius: 0.5rem;
            font-weight: 600;
            margin-top: 0.75rem;
            cursor: pointer;
        }
        
        /* Artisans Grid */
        .artisans-content {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        
        .results-header {
            background: white;
            padding: 1.5rem;
            border-radius: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        
        .results-count {
            font-size: 1rem;
            color: #6B7280;
        }
        
        .sort-dropdown {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .sort-select {
            padding: 0.5rem 1rem;
            border: 1px solid var(--border-gray);
            border-radius: 0.5rem;
            font-size: 0.875rem;
        }
        
        .artisans-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
        }
        
        .artisan-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .artisan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        }
        
        .artisan-header {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .artisan-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--border-gray);
        }
        
        .artisan-info {
            flex: 1;
        }
        
        .artisan-name {
            font-size: 1.125rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }
        
        .artisan-category {
            color: var(--primary-blue);
            font-weight: 600;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }
        
        .artisan-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
        }
        
        .stars {
            color: var(--warning-yellow);
        }
        
        .rating-number {
            font-weight: 700;
            color: var(--text-dark);
        }
        
        .reviews-count {
            color: #6B7280;
        }
        
        .artisan-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--success-green);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.375rem;
        }
        
        .artisan-bio {
            color: #6B7280;
            font-size: 0.875rem;
            line-height: 1.5;
            margin-bottom: 1rem;
        }
        
        .artisan-stats {
            display: flex;
            gap: 1.5rem;
            padding: 1rem 0;
            border-top: 1px solid var(--border-gray);
            border-bottom: 1px solid var(--border-gray);
            margin-bottom: 1rem;
        }
        
        .stat {
            text-align: center;
        }
        
        .stat-value {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-blue);
        }
        
        .stat-label {
            font-size: 0.75rem;
            color: #6B7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .artisan-skills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .skill-tag {
            background: var(--bg-light);
            padding: 0.375rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            color: var(--text-dark);
            font-weight: 500;
        }
        
        .artisan-footer {
            display: flex;
            gap: 0.75rem;
        }
        
        .btn {
            flex: 1;
            padding: 0.75rem;
            border-radius: 0.5rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }
        
        .btn-outline {
            background: white;
            border: 2px solid var(--primary-blue);
            color: var(--primary-blue);
        }
        
        .btn-outline:hover {
            background: var(--primary-blue);
            color: white;
        }
        
        .btn-primary {
            background: var(--primary-blue);
            color: white;
        }
        
        .btn-primary:hover {
            background: #1e3a8a;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .browse-layout {
                grid-template-columns: 1fr;
            }
            
            .filters-sidebar {
                position: relative;
                top: 0;
            }
        }
        
        @media (max-width: 768px) {
            .browse-layout {
                padding: 1rem;
            }
            
            .artisans-grid {
                grid-template-columns: 1fr;
            }
            
            .results-header {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>
    
    <!-- Top Nav -->
    <nav class="top-nav">
        <div class="nav-content">
            <a href="client-dashboard.html" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
            <h1 class="page-title">Browse Artisans</h1>
            <div></div>
        </div>
    </nav>
    
    <!-- Main Layout -->
    <div class="browse-layout">
        
        <!-- Filters Sidebar -->
        <aside class="filters-sidebar">
            <div class="search-box">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-input" placeholder="Search artisans...">
            </div>
            
            <div class="filter-section">
                <h3 class="filter-title">Category</h3>
                <div class="filter-option">
                    <input type="checkbox" id="cat-all" class="filter-checkbox" checked>
                    <label for="cat-all" class="filter-label">All Categories</label>
                    <span class="filter-count">(247)</span>
                </div>
                <div class="filter-option">
                    <input type="checkbox" id="cat-elec" class="filter-checkbox">
                    <label for="cat-elec" class="filter-label">Electricians</label>
                    <span class="filter-count">(45)</span>
                </div>
                <div class="filter-option">
                    <input type="checkbox" id="cat-plumb" class="filter-checkbox">
                    <label for="cat-plumb" class="filter-label">Plumbers</label>
                    <span class="filter-count">(38)</span>
                </div>
                <div class="filter-option">
                    <input type="checkbox" id="cat-carp" class="filter-checkbox">
                    <label for="cat-carp" class="filter-label">Carpenters</label>
                    <span class="filter-count">(29)</span>
                </div>
                <div class="filter-option">
                    <input type="checkbox" id="cat-paint" class="filter-checkbox">
                    <label for="cat-paint" class="filter-label">Painters</label>
                    <span class="filter-count">(52)</span>
                </div>
            </div>
            
            <div class="filter-section">
                <h3 class="filter-title">Rating</h3>
                <div class="rating-filter">
                    <input type="checkbox" class="filter-checkbox">
                    <span class="rating-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </span>
                    <span style="font-size: 0.875rem;">5.0</span>
                </div>
                <div class="rating-filter">
                    <input type="checkbox" class="filter-checkbox">
                    <span class="rating-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                    </span>
                    <span style="font-size: 0.875rem;">4.0+</span>
                </div>
                <div class="rating-filter">
                    <input type="checkbox" class="filter-checkbox">
                    <span class="rating-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                        <i class="far fa-star"></i>
                    </span>
                    <span style="font-size: 0.875rem;">3.0+</span>
                </div>
            </div>
            
            <div class="filter-section">
                <h3 class="filter-title">Price Range</h3>
                <div class="price-range">
                    <div class="price-inputs">
                        <input type="number" class="price-input" placeholder="Min">
                        <input type="number" class="price-input" placeholder="Max">
                    </div>
                </div>
            </div>
            
            <div class="filter-section">
                <h3 class="filter-title">Availability</h3>
                <div class="filter-option">
                    <input type="checkbox" class="filter-checkbox">
                    <label class="filter-label">Available Now</label>
                </div>
                <div class="filter-option">
                    <input type="checkbox" class="filter-checkbox">
                    <label class="filter-label">Within 1 Week</label>
                </div>
            </div>
            
            <button class="btn-apply-filters">Apply Filters</button>
            <button class="btn-clear-filters">Clear All</button>
        </aside>
        
        <!-- Artisans Content -->
        <main class="artisans-content">
            
            <!-- Results Header -->
            <div class="results-header">
                <div class="results-count">
                    Showing <strong>247 artisans</strong> in Abuja
                </div>
                <div class="sort-dropdown">
                    <label>Sort by:</label>
                    <select class="sort-select">
                        <option>Best Match</option>
                        <option>Highest Rated</option>
                        <option>Most Reviews</option>
                        <option>Lowest Price</option>
                        <option>Highest Price</option>
                    </select>
                </div>
            </div>
            
            <!-- Artisans Grid -->
            <div class="artisans-grid">
                
                <div class="artisan-card" style="position: relative;">
                    <span class="artisan-badge"><i class="fas fa-check-circle"></i> Verified</span>
                    <div class="artisan-header">
                        <img src="https://i.pravatar.cc/150?img=12" alt="Artisan" class="artisan-avatar">
                        <div class="artisan-info">
                            <h3 class="artisan-name">Chinedu Okafor</h3>
                            <div class="artisan-category">Electrician</div>
                            <div class="artisan-rating">
                                <span class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </span>
                                <span class="rating-number">4.8</span>
                                <span class="reviews-count">(127 reviews)</span>
                            </div>
                        </div>
                    </div>
                    <p class="artisan-bio">
                        Certified electrician with 8+ years experience in residential and commercial projects. Specializing in wiring, installations, and repairs.
                    </p>
                    <div class="artisan-stats">
                        <div class="stat">
                            <div class="stat-value">156</div>
                            <div class="stat-label">Jobs Done</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">98%</div>
                            <div class="stat-label">Success Rate</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">₦8K</div>
                            <div class="stat-label">Starting At</div>
                        </div>
                    </div>
                    <div class="artisan-skills">
                        <span class="skill-tag">Wiring</span>
                        <span class="skill-tag">Installation</span>
                        <span class="skill-tag">Repair</span>
                        <span class="skill-tag">Emergency</span>
                    </div>
                    <div class="artisan-footer">
                        <button class="btn btn-outline">View Profile</button>
                        <button class="btn btn-primary">Contact</button>
                    </div>
                </div>
                
                <div class="artisan-card" style="position: relative;">
                    <span class="artisan-badge"><i class="fas fa-check-circle"></i> Verified</span>
                    <div class="artisan-header">
                        <img src="https://i.pravatar.cc/150?img=33" alt="Artisan" class="artisan-avatar">
                        <div class="artisan-info">
                            <h3 class="artisan-name">Amina Bello</h3>
                            <div class="artisan-category">Painter</div>
                            <div class="artisan-rating">
                                <span class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </span>
                                <span class="rating-number">5.0</span>
                                <span class="reviews-count">(89 reviews)</span>
                            </div>
                        </div>
                    </div>
                    <p class="artisan-bio">
                        Professional painter specializing in interior and exterior design with premium finishes and color consultation services.
                    </p>
                    <div class="artisan-stats">
                        <div class="stat">
                            <div class="stat-value">112</div>
                            <div class="stat-label">Jobs Done</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">100%</div>
                            <div class="stat-label">Success Rate</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">₦12K</div>
                            <div class="stat-label">Starting At</div>
                        </div>
                    </div>
                    <div class="artisan-skills">
                        <span class="skill-tag">Interior</span>
                        <span class="skill-tag">Exterior</span>
                        <span class="skill-tag">Design</span>
                        <span class="skill-tag">Consultation</span>
                    </div>
                    <div class="artisan-footer">
                        <button class="btn btn-outline">View Profile</button>
                        <button class="btn btn-primary">Contact</button>
                    </div>
                </div>
                
                <div class="artisan-card" style="position: relative;">
                    <span class="artisan-badge"><i class="fas fa-check-circle"></i> Verified</span>
                    <div class="artisan-header">
                        <img src="https://i.pravatar.cc/150?img=68" alt="Artisan" class="artisan-avatar">
                        <div class="artisan-info">
                            <h3 class="artisan-name">Ibrahim Musa</h3>
                            <div class="artisan-category">Plumber</div>
                            <div class="artisan-rating">
                                <span class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </span>
                                <span class="rating-number">4.7</span>
                                <span class="reviews-count">(95 reviews)</span>
                            </div>
                        </div>
                    </div>
                    <p class="artisan-bio">
                        Expert plumber handling installations, repairs, and emergency services. Fast response time and quality workmanship guaranteed.
                    </p>
                    <div class="artisan-stats">
                        <div class="stat">
                            <div class="stat-value">143</div>
                            <div class="stat-label">Jobs Done</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">95%</div>
                            <div class="stat-label">Success Rate</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">₦6K</div>
                            <div class="stat-label">Starting At</div>
                        </div>
                    </div>
                    <div class="artisan-skills">
                        <span class="skill-tag">Repair</span>
                        <span class="skill-tag">Installation</span>
                        <span class="skill-tag">Emergency</span>
                        <span class="skill-tag">Maintenance</span>
                    </div>
                    <div class="artisan-footer">
                        <button class="btn btn-outline">View Profile</button>
                        <button class="btn btn-primary">Contact</button>
                    </div>
                </div>
                
                <div class="artisan-card">
                    <div class="artisan-header">
                        <img src="https://i.pravatar.cc/150?img=25" alt="Artisan" class="artisan-avatar">
                        <div class="artisan-info">
                            <h3 class="artisan-name">Funke Adeyemi</h3>
                            <div class="artisan-category">Carpenter</div>
                            <div class="artisan-rating">
                                <span class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                </span>
                                <span class="rating-number">4.3</span>
                                <span class="reviews-count">(64 reviews)</span>
                            </div>
                        </div>
                    </div>
                    <p class="artisan-bio">
                        Skilled carpenter creating custom furniture and doing home renovations. Quality craftsmanship with attention to detail.
                    </p>
                    <div class="artisan-stats">
                        <div class="stat">
                            <div class="stat-value">87</div>
                            <div class="stat-label">Jobs Done</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">92%</div>
                            <div class="stat-label">Success Rate</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">₦15K</div>
                            <div class="stat-label">Starting At</div>
                        </div>
                    </div>
                    <div class="artisan-skills">
                        <span class="skill-tag">Custom Furniture</span>
                        <span class="skill-tag">Renovation</span>
                        <span class="skill-tag">Repair</span>
                    </div>
                    <div class="artisan-footer">
                        <button class="btn btn-outline">View Profile</button>
                        <button class="btn btn-primary">Contact</button>
                    </div>
                </div>
                
                <div class="artisan-card" style="position: relative;">
                    <span class="artisan-badge"><i class="fas fa-check-circle"></i> Verified</span>
                    <div class="artisan-header">
                        <img src="https://i.pravatar.cc/150?img=51" alt="Artisan" class="artisan-avatar">
                        <div class="artisan-info">
                            <h3 class="artisan-name">Ahmed Yusuf</h3>
                            <div class="artisan-category">AC Technician</div>
                            <div class="artisan-rating">
                                <span class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </span>
                                <span class="rating-number">4.9</span>
                                <span class="reviews-count">(103 reviews)</span>
                            </div>
                        </div>
                    </div>
                    <p class="artisan-bio">
                        AC installation, repair and maintenance specialist. Quick diagnostics and efficient service with warranty on all work.
                    </p>
                    <div class="artisan-stats">
                        <div class="stat">
                            <div class="stat-value">168</div>
                            <div class="stat-label">Jobs Done</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">99%</div>
                            <div class="stat-label">Success Rate</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">₦10K</div>
                            <div class="stat-label">Starting At</div>
                        </div>
                    </div>
                    <div class="artisan-skills">
                        <span class="skill-tag">Installation</span>
                        <span class="skill-tag">Repair</span>
                        <span class="skill-tag">Maintenance</span>
                        <span class="skill-tag">Warranty</span>
                    </div>
                    <div class="artisan-footer">
                        <button class="btn btn-outline">View Profile</button>
                        <button class="btn btn-primary">Contact</button>
                    </div>
                </div>
                
                <div class="artisan-card">
                    <div class="artisan-header">
                        <img src="https://i.pravatar.cc/150?img=60" alt="Artisan" class="artisan-avatar">
                        <div class="artisan-info">
                            <h3 class="artisan-name">Blessing Nwosu</h3>
                            <div class="artisan-category">Tiler</div>
                            <div class="artisan-rating">
                                <span class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </span>
                                <span class="rating-number">4.6</span>
                                <span class="reviews-count">(72 reviews)</span>
                            </div>
                        </div>
                    </div>
                    <p class="artisan-bio">
                        Professional tiler for floors, walls, bathrooms and kitchens. Precision work with modern and classic tile patterns.
                    </p>
                    <div class="artisan-stats">
                        <div class="stat">
                            <div class="stat-value">95</div>
                            <div class="stat-label">Jobs Done</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">94%</div>
                            <div class="stat-label">Success Rate</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">₦9K</div>
                            <div class="stat-label">Starting At</div>
                        </div>
                    </div>
                    <div class="artisan-skills">
                        <span class="skill-tag">Floor Tiling</span>
                        <span class="skill-tag">Wall Tiling</span>
                        <span class="skill-tag">Bathroom</span>
                        <span class="skill-tag">Kitchen</span>
                    </div>
                    <div class="artisan-footer">
                        <button class="btn btn-outline">View Profile</button>
                        <button class="btn btn-primary">Contact</button>
                    </div>
                </div>
                
            </div>
            
        </main>
        
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>