<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post a Job - Fix My Property</title>
    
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
        
        /* Container */
        .form-container {
            max-width: 900px;
            margin: 3rem auto;
            padding: 0 1.5rem;
        }
        
        /* Header */
        .page-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }
        
        .page-header p {
            color: #6B7280;
            font-size: 1.125rem;
        }
        
        /* Progress Bar */
        .progress-container {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            margin-bottom: 2rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        
        .progress-steps {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            margin-bottom: 1rem;
        }
        
        .progress-line {
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--border-gray);
            z-index: 0;
        }
        
        .progress-line-fill {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            background: var(--primary-blue);
            transition: width 0.5s;
            width: 0%;
        }
        
        .progress-step {
            position: relative;
            z-index: 1;
            text-align: center;
            flex: 1;
        }
        
        .step-circle {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: white;
            border: 3px solid var(--border-gray);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            font-weight: 700;
            transition: all 0.3s;
        }
        
        .progress-step.active .step-circle {
            border-color: var(--primary-blue);
            background: var(--primary-blue);
            color: white;
        }
        
        .progress-step.completed .step-circle {
            border-color: var(--success-green);
            background: var(--success-green);
            color: white;
        }
        
        .step-label {
            font-size: 0.875rem;
            color: #6B7280;
            font-weight: 600;
        }
        
        .progress-step.active .step-label {
            color: var(--primary-blue);
        }
        
        /* Form Card */
        .form-card {
            background: white;
            padding: 2.5rem;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        
        .form-section {
            display: none;
        }
        
        .form-section.active {
            display: block;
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
        
        /* Form Elements */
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
        
        /* Category Grid */
        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .category-option {
            position: relative;
        }
        
        .category-input {
            display: none;
        }
        
        .category-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1.5rem 1rem;
            border: 2px solid var(--border-gray);
            border-radius: 0.75rem;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }
        
        .category-label:hover {
            border-color: var(--primary-blue);
            background: rgba(30, 64, 175, 0.05);
        }
        
        .category-input:checked + .category-label {
            border-color: var(--primary-blue);
            background: rgba(30, 64, 175, 0.1);
        }
        
        .category-icon {
            font-size: 2rem;
            margin-bottom: 0.75rem;
            color: var(--primary-blue);
        }
        
        .category-name {
            font-weight: 600;
            font-size: 0.875rem;
        }
        
        /* File Upload */
        .file-upload-area {
            border: 2px dashed var(--border-gray);
            border-radius: 0.75rem;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .file-upload-area:hover {
            border-color: var(--primary-blue);
            background: rgba(30, 64, 175, 0.05);
        }
        
        .file-input {
            display: none;
        }
        
        .upload-icon {
            font-size: 3rem;
            color: var(--primary-blue);
            margin-bottom: 1rem;
        }
        
        .upload-text {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .upload-hint {
            font-size: 0.875rem;
            color: #6B7280;
        }
        
        /* Budget Options */
        .budget-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .budget-option {
            padding: 1.25rem;
            border: 2px solid var(--border-gray);
            border-radius: 0.75rem;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .budget-option:hover {
            border-color: var(--primary-blue);
        }
        
        .budget-option.selected {
            border-color: var(--primary-blue);
            background: rgba(30, 64, 175, 0.05);
        }
        
        .budget-label {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .budget-desc {
            font-size: 0.875rem;
            color: #6B7280;
        }
        
        /* Form Actions */
        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 2.5rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border-gray);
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
        
        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 2rem;
            }
            
            .category-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .budget-options {
                grid-template-columns: 1fr;
            }
            
            .form-card {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    
    <div class="form-container">
        
        <!-- Header -->
        <div class="page-header">
            <a href="{{route('client.dashboard')}}" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
            <h1>Post a New Job</h1>
            <p>Tell us what you need and we'll match you with the right professionals</p>
        </div>
        
        <!-- Progress Bar -->
        <div class="progress-container">
            <div class="progress-steps">
                <div class="progress-line">
                    <div class="progress-line-fill" id="progressFill"></div>
                </div>
                <div class="progress-step active" data-step="1">
                    <div class="step-circle">1</div>
                    <div class="step-label">Category</div>
                </div>
                <div class="progress-step" data-step="2">
                    <div class="step-circle">2</div>
                    <div class="step-label">Details</div>
                </div>
                <div class="progress-step" data-step="3">
                    <div class="step-circle">3</div>
                    <div class="step-label">Budget</div>
                </div>
                <div class="progress-step" data-step="4">
                    <div class="step-circle">4</div>
                    <div class="step-label">Review</div>
                </div>
            </div>
        </div>
        
        <!-- Form -->
        <div class="form-card">
            <form id="jobForm">
                
                <!-- Step 1: Category Selection -->
                <div class="form-section active" data-section="1">
                    <h2 class="section-title">What type of work do you need?</h2>
                    <p class="section-subtitle">Select the category that best fits your job</p>
                    
                    <div class="category-grid">
                        <div class="category-option">
                            <input type="radio" name="category" value="electrician" id="cat-electrician" class="category-input" required>
                            <label for="cat-electrician" class="category-label">
                                <div class="category-icon"><i class="fas fa-bolt"></i></div>
                                <div class="category-name">Electrician</div>
                            </label>
                        </div>
                        <div class="category-option">
                            <input type="radio" name="category" value="plumber" id="cat-plumber" class="category-input">
                            <label for="cat-plumber" class="category-label">
                                <div class="category-icon"><i class="fas fa-faucet"></i></div>
                                <div class="category-name">Plumber</div>
                            </label>
                        </div>
                        <div class="category-option">
                            <input type="radio" name="category" value="carpenter" id="cat-carpenter" class="category-input">
                            <label for="cat-carpenter" class="category-label">
                                <div class="category-icon"><i class="fas fa-hammer"></i></div>
                                <div class="category-name">Carpenter</div>
                            </label>
                        </div>
                        <div class="category-option">
                            <input type="radio" name="category" value="painter" id="cat-painter" class="category-input">
                            <label for="cat-painter" class="category-label">
                                <div class="category-icon"><i class="fas fa-paint-roller"></i></div>
                                <div class="category-name">Painter</div>
                            </label>
                        </div>
                        <div class="category-option">
                            <input type="radio" name="category" value="architect" id="cat-architect" class="category-input">
                            <label for="cat-architect" class="category-label">
                                <div class="category-icon"><i class="fas fa-drafting-compass"></i></div>
                                <div class="category-name">Architect</div>
                            </label>
                        </div>
                        <div class="category-option">
                            <input type="radio" name="category" value="ac-tech" id="cat-ac" class="category-input">
                            <label for="cat-ac" class="category-label">
                                <div class="category-icon"><i class="fas fa-wind"></i></div>
                                <div class="category-name">AC Technician</div>
                            </label>
                        </div>
                        <div class="category-option">
                            <input type="radio" name="category" value="tiler" id="cat-tiler" class="category-input">
                            <label for="cat-tiler" class="category-label">
                                <div class="category-icon"><i class="fas fa-border-all"></i></div>
                                <div class="category-name">Tiler</div>
                            </label>
                        </div>
                        <div class="category-option">
                            <input type="radio" name="category" value="handyman" id="cat-handyman" class="category-input">
                            <label for="cat-handyman" class="category-label">
                                <div class="category-icon"><i class="fas fa-wrench"></i></div>
                                <div class="category-name">Handyman</div>
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Step 2: Job Details -->
                <div class="form-section" data-section="2">
                    <h2 class="section-title">Tell us about your job</h2>
                    <p class="section-subtitle">Provide details to help artisans understand your needs</p>
                    
                    <div class="form-group">
                        <label class="form-label">Job Title <span class="required">*</span></label>
                        <input type="text" class="form-control" placeholder="e.g., Electrical wiring for new apartment" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Job Description <span class="required">*</span></label>
                        <textarea class="form-textarea" placeholder="Describe the work you need done in detail..." required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Location <span class="required">*</span></label>
                        <input type="text" class="form-control" placeholder="Enter your location in Abuja" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Preferred Start Date</label>
                                <input type="date" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Expected Duration</label>
                                <select class="form-select">
                                    <option value="">Select duration</option>
                                    <option value="1-day">1 Day</option>
                                    <option value="2-3-days">2-3 Days</option>
                                    <option value="1-week">1 Week</option>
                                    <option value="2-weeks">2 Weeks</option>
                                    <option value="1-month">1 Month</option>
                                    <option value="more">More than 1 Month</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Upload Photos (Optional)</label>
                        <div class="file-upload-area" onclick="document.getElementById('fileInput').click()">
                            <input type="file" id="fileInput" class="file-input" multiple accept="image/*">
                            <div class="upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                            <div class="upload-text">Click to upload or drag and drop</div>
                            <div class="upload-hint">PNG, JPG up to 10MB (Max 5 files)</div>
                        </div>
                    </div>
                </div>
                
                <!-- Step 3: Budget -->
                <div class="form-section" data-section="3">
                    <h2 class="section-title">What's your budget?</h2>
                    <p class="section-subtitle">Set a budget range for your project</p>
                    
                    <div class="budget-options">
                        <div class="budget-option" onclick="selectBudget(this, 'fixed')">
                            <div class="budget-label"><i class="fas fa-tag"></i> Fixed Price</div>
                            <div class="budget-desc">I know exactly what I want to pay</div>
                        </div>
                        <div class="budget-option" onclick="selectBudget(this, 'range')">
                            <div class="budget-label"><i class="fas fa-sliders-h"></i> Price Range</div>
                            <div class="budget-desc">I'm flexible within a range</div>
                        </div>
                        <div class="budget-option" onclick="selectBudget(this, 'hourly')">
                            <div class="budget-label"><i class="fas fa-clock"></i> Hourly Rate</div>
                            <div class="budget-desc">Pay by the hour</div>
                        </div>
                    </div>
                    
                    <div class="form-group" style="margin-top: 2rem;">
                        <label class="form-label">Enter Your Budget <span class="required">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">₦</span>
                            <input type="number" class="form-control" placeholder="e.g., 50000" required>
                        </div>
                    </div>
                    
                    <div class="alert alert-info mt-3">
                        <i class="fas fa-info-circle"></i> <strong>Tip:</strong> Setting a realistic budget helps attract quality professionals. You can always negotiate the final price.
                    </div>
                </div>
                
                <!-- Step 4: Review & Submit -->
                <div class="form-section" data-section="4">
                    <h2 class="section-title">Review Your Job Post</h2>
                    <p class="section-subtitle">Make sure everything looks good before posting</p>
                    
                    <div class="review-card" style="background: var(--bg-light); padding: 1.5rem; border-radius: 0.75rem; margin-bottom: 1.5rem;">
                        <h4 style="font-weight: 700; margin-bottom: 1rem;">Job Summary</h4>
                        <div style="display: grid; gap: 1rem;">
                            <div>
                                <strong>Category:</strong>
                                <span id="reviewCategory">Not selected</span>
                            </div>
                            <div>
                                <strong>Location:</strong>
                                <span id="reviewLocation">Not provided</span>
                            </div>
                            <div>
                                <strong>Budget:</strong>
                                <span id="reviewBudget">Not set</span>
                            </div>
                            <div>
                                <strong>Timeline:</strong>
                                <span id="reviewTimeline">Not specified</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-check-label" style="display: flex; align-items: start; gap: 0.75rem;">
                            <input type="checkbox" class="form-check-input" required style="margin-top: 0.25rem;">
                            <span>I agree to the <a href="#" style="color: var(--primary-blue);">Terms of Service</a> and <a href="#" style="color: var(--primary-blue);">Privacy Policy</a></span>
                        </label>
                    </div>
                    
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <strong>Ready to post!</strong> Your job will be visible to verified artisans in your area.
                    </div>
                </div>
                
                <!-- Form Navigation -->
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" id="prevBtn" style="display: none;">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <div style="margin-left: auto; display: flex; gap: 1rem;">
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='client-dashboard.html'">
                            Cancel
                        </button>
                        <button type="button" class="btn btn-primary" id="nextBtn">
                            Next <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
                
            </form>
        </div>
        
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentStep = 1;
        const totalSteps = 4;
        
        function updateProgress() {
            const progressFill = document.getElementById('progressFill');
            const progress = ((currentStep - 1) / (totalSteps - 1)) * 100;
            progressFill.style.width = progress + '%';
            
            document.querySelectorAll('.progress-step').forEach((step, index) => {
                const stepNum = index + 1;
                if (stepNum < currentStep) {
                    step.classList.add('completed');
                    step.classList.remove('active');
                } else if (stepNum === currentStep) {
                    step.classList.add('active');
                    step.classList.remove('completed');
                } else {
                    step.classList.remove('active', 'completed');
                }
            });
            
            document.querySelectorAll('.form-section').forEach((section, index) => {
                section.classList.remove('active');
                if (index + 1 === currentStep) {
                    section.classList.add('active');
                }
            });
            
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            
            prevBtn.style.display = currentStep === 1 ? 'none' : 'inline-flex';
            
            if (currentStep === totalSteps) {
                nextBtn.innerHTML = '<i class="fas fa-check"></i> Post Job';
            } else {
                nextBtn.innerHTML = 'Next <i class="fas fa-arrow-right"></i>';
            }
        }
        
        document.getElementById('nextBtn').addEventListener('click', function() {
            if (currentStep < totalSteps) {
                currentStep++;
                updateProgress();
            } else {
                alert('Job posted successfully!');
                window.location.href = 'client-dashboard.html';
            }
        });
        
        document.getElementById('prevBtn').addEventListener('click', function() {
            if (currentStep > 1) {
                currentStep--;
                updateProgress();
            }
        });
        
        function selectBudget(element, type) {
            document.querySelectorAll('.budget-option').forEach(opt => {
                opt.classList.remove('selected');
            });
            element.classList.add('selected');
        }
        
        updateProgress();
    </script>
    
</body>
</html>