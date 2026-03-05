<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fix My Property - Find Trusted Artisans in Abuja</title>
    
    <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.svg')}}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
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
            --error-red: #DC2626;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Rubik',Rubik Fallback;
            color: var(--text-dark);
            background-color: #ffffff;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Rubik',Rubik Fallback;
        }
        
        /* Navigation */
        .navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-family: 'Rubik',Rubik Fallback;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary-blue) !important;
        }
        
        .nav-link {
            color: var(--text-dark);
            font-weight: 500;
            margin: 0 0.5rem;
            transition: color 0.3s;
        }
        
        .nav-link:hover {
            color: var(--primary-blue);
        }
        
        .btn-primary-custom {
            background-color: var(--primary-blue);
            border: none;
            color: white;
            padding: 0.625rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary-custom:hover {
            background-color: #1e3a8a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3);
        }
        
        .btn-secondary-custom {
            background-color: white;
            border: 2px solid var(--primary-blue);
            color: var(--primary-blue);
            padding: 0.625rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-secondary-custom:hover {
            background-color: var(--primary-blue);
            color: white;
        }
        
        .btn-orange {
            background-color: var(--accent-orange);
            border: none;
            color: white;
            padding: 0.625rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-orange:hover {
            background-color: #ea580c;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3);
        }
        
        /* Hero Section */
        .hero-section {
            padding: 5rem 0;
            background: linear-gradient(135deg, #f0f9ff 0%, #ffffff 100%);
        }
        
        .hero-heading {
            font-size: 3.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }
        
        .hero-subtext {
            font-size: 1.25rem;
            color: #4B5563;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .trust-indicators {
            display: flex;
            gap: 2rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }
        
        .trust-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--success-green);
            font-weight: 500;
        }
        
        .hero-image {
            width: 100%;
            height: auto;
            border-radius: 1rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        /* How It Works */
        .how-it-works {
            padding: 5rem 0;
            background-color: white;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 3rem;
            color: var(--text-dark);
        }
        
        .step-card {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 1rem;
            border: 2px solid var(--border-gray);
            transition: all 0.3s;
            height: 100%;
        }
        
        .step-card:hover {
            border-color: var(--primary-blue);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(30, 64, 175, 0.1);
        }
        
        .step-number {
            width: 60px;
            height: 60px;
            background-color: var(--primary-blue);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 auto 1.5rem;
        }
        
        .step-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }
        
        .step-description {
            color: #6B7280;
            font-size: 1rem;
            line-height: 1.6;
        }
        
        /* Categories Section */
        .categories-section {
            padding: 5rem 0;
            background-color: var(--bg-light);
        }
        
        .category-card {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
            border: 2px solid transparent;
            height: 100%;
        }
        
        .category-card:hover {
            border-color: var(--primary-blue);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .category-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-blue), #3b82f6);
            color: white;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1rem;
        }
        
        .category-label {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-dark);
        }
        
        /* Trust & Safety */
        .trust-section {
            padding: 5rem 0;
            background-color: white;
        }
        
        .feature-block {
            padding: 2rem;
            background: var(--bg-light);
            border-radius: 1rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid var(--primary-blue);
        }
        
        .feature-icon {
            width: 50px;
            height: 50px;
            background-color: var(--primary-blue);
            color: white;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .feature-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
            color: var(--text-dark);
        }
        
        .feature-description {
            color: #6B7280;
            line-height: 1.6;
        }
        
        /* Featured Artisans */
        .artisans-section {
            padding: 5rem 0;
            background-color: var(--bg-light);
        }
        
        .artisan-card {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: all 0.3s;
            height: 100%;
        }
        
        .artisan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .artisan-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: 0 auto 1.5rem;
            object-fit: cover;
            border: 4px solid var(--border-gray);
        }
        
        .artisan-name {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }
        
        .artisan-category {
            color: var(--primary-blue);
            font-weight: 500;
            margin-bottom: 0.75rem;
        }
        
        .artisan-rating {
            color: var(--warning-yellow);
            margin-bottom: 1rem;
        }
        
        .artisan-bio {
            color: #6B7280;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
            line-height: 1.5;
        }
        
        /* For Artisans Section */
        .for-artisans {
            padding: 5rem 0;
            background: linear-gradient(135deg, #dbeafe 0%, #e0f2fe 100%);
            text-align: center;
        }
        
        /* Testimonials */
        .testimonials-section {
            padding: 5rem 0;
            background-color: white;
        }
        
        .testimonial-card {
            background: var(--bg-light);
            padding: 2rem;
            border-radius: 1rem;
            border-left: 4px solid var(--accent-orange);
            height: 100%;
        }
        
        .testimonial-photo {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin-bottom: 1rem;
            object-fit: cover;
        }
        
        .testimonial-name {
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: var(--text-dark);
        }
        
        .testimonial-location {
            color: #6B7280;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }
        
        .testimonial-quote {
            color: var(--text-dark);
            font-style: italic;
            line-height: 1.6;
        }
        
        /* Final CTA */
        .final-cta {
            padding: 5rem 0;
            background: linear-gradient(135deg, var(--primary-blue) 0%, #1e3a8a 100%);
            color: white;
            text-align: center;
        }
        
        .final-cta h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: white;
        }
        
        .final-cta p {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .btn-white {
            background-color: white;
            color: var(--primary-blue);
            padding: 0.875rem 2.5rem;
            font-size: 1.125rem;
            border-radius: 0.5rem;
            font-weight: 600;
            border: none;
            transition: all 0.3s;
        }
        
        .btn-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(255,255,255,0.3);
        }
        
        /* Footer */
        footer {
            background-color: var(--text-dark);
            color: white;
            padding: 3rem 0 1.5rem;
        }
        
        .footer-title {
            font-weight: 600;
            margin-bottom: 1rem;
            font-size: 1.125rem;
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 0.75rem;
        }
        
        .footer-links a {
            color: #D1D5DB;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-links a:hover {
            color: white;
        }
        
        .social-icons {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .social-icon {
            width: 40px;
            height: 40px;
            background-color: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: all 0.3s;
            text-decoration: none;
        }
        
        .social-icon:hover {
            background-color: var(--accent-orange);
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 2rem;
            padding-top: 1.5rem;
            text-align: center;
            color: #9CA3AF;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-heading {
                font-size: 2.5rem;
            }
            
            .hero-subtext {
                font-size: 1.125rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .trust-indicators {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-tools"></i> Fix My Property
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('messages')}}">How It Works</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('profile')}}">Sign up as a Tradesperson</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('client')}}">Log In</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a href="{{route('job')}}" class="btn btn-primary-custom">Post a Job</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h1 class="hero-heading">Hire a Tradesperson in Abuja</h1>
                    <p class="hero-subtext">
                        Post a job and get matched with verified professionals near you. 
                        Secure payments. Transparent pricing.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="{{route('client.jobs.index')}}" class="btn btn-primary-custom btn-lg">Post a Job</a>
                        <a href="#artisans" class="btn btn-secondary-custom btn-lg">Browse Artisans</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=800&h=600&fit=crop" 
                         alt="Professional artisan at work" 
                         class="hero-image">
                </div>
            </div>
        </div>
    </section>
    
    <!-- How It Works -->
    <section class="how-it-works" id="how-it-works">
        <div class="container">
            <h2 class="section-title">How Fix My Property Works</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h3 class="step-title">Post Your Job</h3>
                        <p class="step-description">
                            Describe what you need and set your budget.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h3 class="step-title">Get Matched</h3>
                        <p class="step-description">
                            Receive bids from verified professionals near you.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h3 class="step-title">Get It Fixed</h3>
                        <p class="step-description">
                            Confirm, pay securely, and get the job done.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Categories Section -->
    <!-- <section class="categories-section" id="categories">
        <div class="container">
            <h2 class="section-title">Services Available</h2>
            <div class="row g-4">
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <div class="category-label">Electricians</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-faucet"></i>
                        </div>
                        <div class="category-label">Plumbers</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-hammer"></i>
                        </div>
                        <div class="category-label">Carpenters</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-paint-roller"></i>
                        </div>
                        <div class="category-label">Painters</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-drafting-compass"></i>
                        </div>
                        <div class="category-label">Architects</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-wind"></i>
                        </div>
                        <div class="category-label">AC Technicians</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-border-all"></i>
                        </div>
                        <div class="category-label">Tilers</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-wrench"></i>
                        </div>
                        <div class="category-label">Handymen</div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    
    <!-- Trust & Safety Section -->
    <section class="trust-section" id="trust">
        <div class="container">
            <h2 class="section-title">Why Choose Fix My Property?</h2>
            <div class="row align-items-center">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <p class="lead">
                        We've built a platform that prioritizes your safety, security, and satisfaction. 
                        Every professional is vetted, every payment is protected, and every job is backed 
                        by real customer reviews.
                    </p>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="feature-block">
                                <div class="feature-icon">
                                    <i class="fas fa-lock"></i>
                                </div>
                                <h4 class="feature-title">Secure Escrow Payments</h4>
                                <p class="feature-description">
                                    Your money is protected until the job is completed.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="feature-block">
                                <div class="feature-icon">
                                    <i class="fas fa-user-check"></i>
                                </div>
                                <h4 class="feature-title">Verified Professionals</h4>
                                <p class="feature-description">
                                    We screen and verify artisans before approval.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="feature-block">
                                <div class="feature-icon">
                                    <i class="fas fa-star"></i>
                                </div>
                                <h4 class="feature-title">Ratings & Reviews</h4>
                                <p class="feature-description">
                                    See feedback from real customers.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="feature-block">
                                <div class="feature-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <h4 class="feature-title">Local Experts</h4>
                                <p class="feature-description">
                                    Professionals near your location in Abuja.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Featured Artisans -->
    <section class="artisans-section" id="artisans">
        <div class="container">
            <h2 class="section-title">Featured Artisans</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="artisan-card">
                        <img src="https://i.pravatar.cc/150?img=12" alt="Artisan" class="artisan-image">
                        <h3 class="artisan-name">Chinedu Okafor</h3>
                        <p class="artisan-category">Electrician</p>
                        <div class="artisan-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <strong>4.8</strong>
                        </div>
                        <p class="artisan-bio">
                            Certified electrician with 8+ years experience in residential and commercial projects.
                        </p>
                        <a href="#" class="btn btn-secondary-custom w-100">View Profile</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="artisan-card">
                        <img src="https://i.pravatar.cc/150?img=33" alt="Artisan" class="artisan-image">
                        <h3 class="artisan-name">Amina Bello</h3>
                        <p class="artisan-category">Painter</p>
                        <div class="artisan-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <strong>5.0</strong>
                        </div>
                        <p class="artisan-bio">
                            Professional painter specializing in interior and exterior design with premium finishes.
                        </p>
                        <a href="#" class="btn btn-secondary-custom w-100">View Profile</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="artisan-card">
                        <img src="https://i.pravatar.cc/150?img=68" alt="Artisan" class="artisan-image">
                        <h3 class="artisan-name">Ibrahim Musa</h3>
                        <p class="artisan-category">Plumber</p>
                        <div class="artisan-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <strong>4.7</strong>
                        </div>
                        <p class="artisan-bio">
                            Expert plumber handling installations, repairs, and emergency services across Abuja.
                        </p>
                        <a href="#" class="btn btn-secondary-custom w-100">View Profile</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- For Artisans Section -->
    <section class="for-artisans" id="for-artisans">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">Are You a Skilled Professional?</h2>
                    <p class="lead mb-4">
                        Join Fix My Property and connect with clients across Abuja. 
                        Grow your business with verified job opportunities.
                    </p>
                    <a href="#" class="btn btn-orange btn-lg">Join as an Artisan</a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Testimonials -->
    <section class="testimonials-section">
        <div class="container">
            <h2 class="section-title">What People Are Saying</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <img src="https://i.pravatar.cc/150?img=47" alt="Customer" class="testimonial-photo">
                        <h5 class="testimonial-name">Folake Adeniji</h5>
                        <p class="testimonial-location">Wuse 2, Abuja</p>
                        <p class="testimonial-quote">
                            "Found an excellent electrician through Fix My Property. The escrow payment system 
                            gave me peace of mind. Highly recommended!"
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <img src="https://i.pravatar.cc/150?img=15" alt="Customer" class="testimonial-photo">
                        <h5 class="testimonial-name">Emeka Nwosu</h5>
                        <p class="testimonial-location">Maitama, Abuja</p>
                        <p class="testimonial-quote">
                            "Quick response, verified professionals, and transparent pricing. 
                            This is exactly what Abuja needed!"
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <img src="https://i.pravatar.cc/150?img=38" alt="Customer" class="testimonial-photo">
                        <h5 class="testimonial-name">Zainab Mohammed</h5>
                        <p class="testimonial-location">Gwarinpa, Abuja</p>
                        <p class="testimonial-quote">
                            "I was able to compare multiple bids and choose the best plumber for my project. 
                            The entire process was smooth and professional."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Final CTA -->
    <section class="final-cta" id="post-job">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2>Ready to Fix Your Property?</h2>
                    <p>Post your job today and connect with trusted professionals.</p>
                    <a href="#" class="btn btn-white btn-lg">Post a Job</a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-4">
                    <h5 class="footer-title">Company</h5>
                    <ul class="footer-links">
                        <li><a href="#">About</a></li>
                        <li><a href="#">Contact</a></li>
                        <li><a href="#">Careers</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 class="footer-title">For Clients</h5>
                    <ul class="footer-links">
                        <li><a href="#">Post a Job</a></li>
                        <li><a href="#">Browse Artisans</a></li>
                        <li><a href="#">How It Works</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 class="footer-title">For Professionals</h5>
                    <ul class="footer-links">
                        <li><a href="#">Join as Artisan</a></li>
                        <li><a href="#">How It Works</a></li>
                        <li><a href="#">Resources</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 class="footer-title">Legal</h5>
                    <ul class="footer-links">
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="social-icons">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Fix My Property. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>