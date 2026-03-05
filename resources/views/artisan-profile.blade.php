<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Your Profile - Fix My Property</title>
    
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
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Sora', sans-serif;
        }
        
        /* Header */
        .page-header {
            background: linear-gradient(135deg, var(--primary-blue), #3b82f6);
            color: white;
            padding: 3rem 0;
            margin-bottom: 3rem;
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: white;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 1.5rem;
            opacity: 0.9;
        }
        
        .back-link:hover {
            opacity: 1;
        }
        
        .page-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }
        
        .page-subtitle {
            font-size: 1.125rem;
            opacity: 0.9;
        }
        
        /* Container */
        .form-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem 3rem;
        }
        
        .profile-layout {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 2rem;
        }
        
        /* Preview Card */
        .preview-card {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            position: sticky;
            top: 2rem;
            height: fit-content;
        }
        
        .preview-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .avatar-upload {
            position: relative;
            width: 150px;
            height: 150px;
            margin: 0 auto 1.5rem;
        }
        
        .avatar-preview {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--border-gray);
        }
        
        .avatar-upload-btn {
            position: absolute;
            bottom: 5px;
            right: 5px;
            width: 45px;
            height: 45px;
            background: var(--primary-blue);
            color: white;
            border-radius: 50%;
            border: 3px solid white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .avatar-upload-btn:hover {
            background: #1e3a8a;
            transform: scale(1.1);
        }
        
        .avatar-input {
            display: none;
        }
        
        .preview-info {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        
        .preview-name {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .preview-category {
            color: var(--primary-blue);
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        .completion-indicator {
            background: var(--bg-light);
            padding: 1rem;
            border-radius: 0.75rem;
            margin-bottom: 1rem;
        }
        
        .completion-label {
            font-size: 0.875rem;
            color: #6B7280;
            margin-bottom: 0.5rem;
        }
        
        .progress-bar-container {
            background: white;
            height: 8px;
            border-radius: 1rem;
            overflow: hidden;
            margin-bottom: 0.5rem;
        }
        
        .progress-bar-fill {
            background: var(--primary-blue);
            height: 100%;
            width: 60%;
            border-radius: 1rem;
            transition: width 0.5s;
        }
        
        .completion-text {
            font-weight: 700;
            color: var(--primary-blue);
            text-align: center;
        }
        
        .checklist {
            list-style: none;
            padding: 0;
        }
        
        .checklist li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 0;
            font-size: 0.875rem;
            border-bottom: 1px solid var(--border-gray);
        }
        
        .checklist li:last-child {
            border-bottom: none;
        }
        
        .checklist-icon {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .checklist-icon.complete {
            background: var(--success-green);
            color: white;
        }
        
        .checklist-icon.incomplete {
            background: var(--border-gray);
            color: #6B7280;
        }
        
        /* Form Section */
        .form-section {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
        }
        
        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .section-subtitle {
            color: #6B7280;
            margin-bottom: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }
        
        .required {
            color: var(--accent-orange);
        }
        
        .form-control,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid var(--border-gray);
            border-radius: 0.5rem;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-control:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
        }
        
        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .form-hint {
            font-size: 0.875rem;
            color: #6B7280;
            margin-top: 0.5rem;
        }
        
        /* Skills Selection */
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 1rem;
        }
        
        .skill-option {
            position: relative;
        }
        
        .skill-input {
            display: none;
        }
        
        .skill-label {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem;
            border: 2px solid var(--border-gray);
            border-radius: 0.75rem;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .skill-label:hover {
            border-color: var(--primary-blue);
            background: rgba(30, 64, 175, 0.05);
        }
        
        .skill-input:checked + .skill-label {
            border-color: var(--primary-blue);
            background: rgba(30, 64, 175, 0.1);
        }
        
        .skill-icon {
            font-size: 1.5rem;
            color: var(--primary-blue);
        }
        
        .skill-name {
            font-weight: 600;
            font-size: 0.875rem;
        }
        
        /* Portfolio Upload */
        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .portfolio-item {
            position: relative;
            aspect-ratio: 1;
            border-radius: 0.75rem;
            overflow: hidden;
            border: 2px dashed var(--border-gray);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .portfolio-item:hover {
            border-color: var(--primary-blue);
            background: rgba(30, 64, 175, 0.05);
        }
        
        .portfolio-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .upload-placeholder {
            text-align: center;
            color: #6B7280;
        }
        
        .upload-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: var(--primary-blue);
        }
        
        /* Pricing */
        .pricing-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }
        
        .pricing-card {
            padding: 1.5rem;
            border: 2px solid var(--border-gray);
            border-radius: 0.75rem;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .pricing-card:hover,
        .pricing-card.selected {
            border-color: var(--primary-blue);
            background: rgba(30, 64, 175, 0.05);
        }
        
        .pricing-title {
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .pricing-desc {
            font-size: 0.875rem;
            color: #6B7280;
        }
        
        /* Action Buttons */
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
        }
        
        .btn {
            padding: 0.875rem 2rem;
            border-radius: 0.5rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-secondary {
            background: white;
            border: 2px solid var(--border-gray);
            color: var(--text-dark);
        }
        
        .btn-secondary:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }
        
        .btn-primary {
            background: var(--primary-blue);
            color: white;
        }
        
        .btn-primary:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3);
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .profile-layout {
                grid-template-columns: 1fr;
            }
            
            .preview-card {
                position: relative;
                top: 0;
            }
        }
        
        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }
            
            .skills-grid {
                grid-template-columns: 1fr;
            }
            
            .pricing-options {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    
    <!-- Header -->
    <header class="page-header">
        <div class="header-content">
            <a href="{{route('home')}}" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
            <h1 class="page-title">Create Your Professional Profile</h1>
            <p class="page-subtitle">Stand out to clients with a complete and compelling profile</p>
        </div>
    </header>
    
    <!-- Form Container -->
    <div class="form-container">
        <div class="profile-layout">
            
            <!-- Preview Sidebar -->
            <aside class="preview-card">
                <h3 class="preview-title">Profile Preview</h3>
                
                <div class="avatar-upload">
                    <img src="https://i.pravatar.cc/150?img=12" alt="Profile" class="avatar-preview" id="avatarPreview">
                    <label for="avatarInput" class="avatar-upload-btn">
                        <i class="fas fa-camera"></i>
                    </label>
                    <input type="file" id="avatarInput" class="avatar-input" accept="image/*">
                </div>
                
                <div class="preview-info">
                    <div class="preview-name">Olawale Kudirat</div>
                    <div class="preview-category">Electrician</div>
                </div>
                
                <div class="completion-indicator">
                    <div class="completion-label">Profile Completion</div>
                    <div class="progress-bar-container">
                        <div class="progress-bar-fill" id="progressBar"></div>
                    </div>
                    <div class="completion-text" id="completionText">60% Complete</div>
                </div>
                
                <ul class="checklist">
                    <li>
                        <span class="checklist-icon complete"><i class="fas fa-check"></i></span>
                        <span>Basic Information</span>
                    </li>
                    <li>
                        <span class="checklist-icon complete"><i class="fas fa-check"></i></span>
                        <span>Skills & Services</span>
                    </li>
                    <li>
                        <span class="checklist-icon incomplete"><i class="fas fa-circle"></i></span>
                        <span>Portfolio Photos</span>
                    </li>
                    <li>
                        <span class="checklist-icon incomplete"><i class="fas fa-circle"></i></span>
                        <span>Pricing Information</span>
                    </li>
                    <li>
                        <span class="checklist-icon complete"><i class="fas fa-check"></i></span>
                        <span>Verification Documents</span>
                    </li>
                </ul>
            </aside>
            
            <!-- Form Content -->
            <div>
                <form id="profileForm">
                    
                    <!-- Personal Information -->
                    <div class="form-section">
                        <h2 class="section-title">Personal Information</h2>
                        <p class="section-subtitle">Tell clients about yourself</p>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">First Name <span class="required">*</span></label>
                                    <input type="text" class="form-control" value="Olawale" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Last Name <span class="required">*</span></label>
                                    <input type="text" class="form-control" value="Kudirat" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Phone Number <span class="required">*</span></label>
                            <input type="tel" class="form-control" value="+234 803 456 7890" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Email Address <span class="required">*</span></label>
                            <input type="email" class="form-control" value="folawale119@email.com" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Professional Bio <span class="required">*</span></label>
                            <textarea class="form-textarea" required>Certified electrician with 8+ years experience in residential and commercial projects. Specializing in wiring, installations, and repairs with a focus on safety and quality.</textarea>
                            <div class="form-hint">Tell clients what makes you unique (300 characters max)</div>
                        </div>
                    </div>
                    
                    <!-- Skills & Services -->
                    <div class="form-section">
                        <h2 class="section-title">Skills & Services</h2>
                        <p class="section-subtitle">What services do you offer?</p>
                        
                        <div class="form-group">
                            <label class="form-label">Primary Category <span class="required">*</span></label>
                            <select class="form-select" required>
                                <option value="electrician" selected>Electrician</option>
                                <option value="plumber">Plumber</option>
                                <option value="carpenter">Carpenter</option>
                                <option value="painter">Painter</option>
                                <option value="ac-tech">AC Technician</option>
                                <option value="tiler">Tiler</option>
                                <option value="handyman">Handyman</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Specific Skills <span class="required">*</span></label>
                            <div class="skills-grid">
                                <div class="skill-option">
                                    <input type="checkbox" id="skill1" class="skill-input" checked>
                                    <label for="skill1" class="skill-label">
                                        <div class="skill-icon"><i class="fas fa-bolt"></i></div>
                                        <div class="skill-name">Wiring</div>
                                    </label>
                                </div>
                                <div class="skill-option">
                                    <input type="checkbox" id="skill2" class="skill-input" checked>
                                    <label for="skill2" class="skill-label">
                                        <div class="skill-icon"><i class="fas fa-plug"></i></div>
                                        <div class="skill-name">Installation</div>
                                    </label>
                                </div>
                                <div class="skill-option">
                                    <input type="checkbox" id="skill3" class="skill-input" checked>
                                    <label for="skill3" class="skill-label">
                                        <div class="skill-icon"><i class="fas fa-tools"></i></div>
                                        <div class="skill-name">Repair</div>
                                    </label>
                                </div>
                                <div class="skill-option">
                                    <input type="checkbox" id="skill4" class="skill-input">
                                    <label for="skill4" class="skill-label">
                                        <div class="skill-icon"><i class="fas fa-lightbulb"></i></div>
                                        <div class="skill-name">Lighting</div>
                                    </label>
                                </div>
                                <div class="skill-option">
                                    <input type="checkbox" id="skill5" class="skill-input">
                                    <label for="skill5" class="skill-label">
                                        <div class="skill-icon"><i class="fas fa-exclamation-triangle"></i></div>
                                        <div class="skill-name">Emergency</div>
                                    </label>
                                </div>
                                <div class="skill-option">
                                    <input type="checkbox" id="skill6" class="skill-input">
                                    <label for="skill6" class="skill-label">
                                        <div class="skill-icon"><i class="fas fa-shield-alt"></i></div>
                                        <div class="skill-name">Safety Inspection</div>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Years of Experience <span class="required">*</span></label>
                            <select class="form-select" required>
                                <option value="">Select experience</option>
                                <option value="1-2">1-2 years</option>
                                <option value="3-5">3-5 years</option>
                                <option value="5-10" selected>5-10 years</option>
                                <option value="10+">10+ years</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Location & Availability -->
                    <div class="form-section">
                        <h2 class="section-title">Location & Availability</h2>
                        <p class="section-subtitle">Where do you provide services?</p>
                        
                        <div class="form-group">
                            <label class="form-label">Service Area <span class="required">*</span></label>
                            <input type="text" class="form-control" placeholder="e.g., Wuse, Maitama, Garki" required>
                            <div class="form-hint">List the areas in Abuja where you work</div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Service Radius <span class="required">*</span></label>
                            <select class="form-select" required>
                                <option value="">Select radius</option>
                                <option value="5">Within 5 km</option>
                                <option value="10" selected>Within 10 km</option>
                                <option value="15">Within 15 km</option>
                                <option value="20">Within 20 km</option>
                                <option value="all">All of Abuja</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Availability <span class="required">*</span></label>
                            <select class="form-select" required>
                                <option value="immediate">Available Immediately</option>
                                <option value="1-week" selected>Within 1 Week</option>
                                <option value="2-weeks">Within 2 Weeks</option>
                                <option value="1-month">Within 1 Month</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Portfolio -->
                    <div class="form-section">
                        <h2 class="section-title">Portfolio</h2>
                        <p class="section-subtitle">Showcase your best work (optional but recommended)</p>
                        
                        <div class="portfolio-grid">
                            <div class="portfolio-item">
                                <img src="https://images.unsplash.com/photo-1621905251918-48416bd8575a?w=300&h=300&fit=crop" alt="Portfolio">
                            </div>
                            <div class="portfolio-item">
                                <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=300&h=300&fit=crop" alt="Portfolio">
                            </div>
                            <div class="portfolio-item">
                                <div class="upload-placeholder">
                                    <div class="upload-icon"><i class="fas fa-plus"></i></div>
                                    <div style="font-size: 0.75rem;">Add Photo</div>
                                </div>
                            </div>
                        </div>
                        <div class="form-hint" style="margin-top: 1rem;">Upload up to 10 photos of your completed work</div>
                    </div>
                    
                    <!-- Pricing -->
                    <div class="form-section">
                        <h2 class="section-title">Pricing</h2>
                        <p class="section-subtitle">How do you charge for your services?</p>
                        
                        <div class="pricing-options">
                            <div class="pricing-card selected">
                                <div class="pricing-title">
                                    <i class="fas fa-tag"></i> Per Job
                                </div>
                                <div class="pricing-desc">Set prices for specific types of work</div>
                            </div>
                            <div class="pricing-card">
                                <div class="pricing-title">
                                    <i class="fas fa-clock"></i> Hourly Rate
                                </div>
                                <div class="pricing-desc">Charge by the hour</div>
                            </div>
                            <div class="pricing-card">
                                <div class="pricing-title">
                                    <i class="fas fa-handshake"></i> Negotiable
                                </div>
                                <div class="pricing-desc">Discuss pricing with each client</div>
                            </div>
                        </div>
                        
                        <div class="form-group" style="margin-top: 1.5rem;">
                            <label class="form-label">Starting Rate <span class="required">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₦</span>
                                <input type="number" class="form-control" placeholder="e.g., 8000" required>
                            </div>
                            <div class="form-hint">This is the minimum amount you charge</div>
                        </div>
                    </div>
                    
                    <!-- Certifications -->
                    <div class="form-section">
                        <h2 class="section-title">Certifications & Documents</h2>
                        <p class="section-subtitle">Build trust with verified credentials</p>
                        
                        <div class="form-group">
                            <label class="form-label">Professional Certifications</label>
                            <input type="file" class="form-control" multiple>
                            <div class="form-hint">Upload certificates, licenses, or training documents</div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Valid ID <span class="required">*</span></label>
                            <input type="file" class="form-control" required>
                            <div class="form-hint">Upload a government-issued ID for verification</div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='artisan-dashboard.html'">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check"></i> Save Profile
                        </button>
                    </div>
                    
                </form>
            </div>
            
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Avatar preview
        document.getElementById('avatarInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('avatarPreview').src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
        
        // Form submission
        document.getElementById('profileForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Profile saved successfully!');
            window.location.href = 'artisan-dashboard.html';
        });
    </script>
    
</body>
</html>