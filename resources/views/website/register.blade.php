<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - InfluenceHub</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f3f6fa;
            font-family: 'Inter', sans-serif;
            color: #334155;
            margin: 0;
        }
        h1, h2, h3, h4, h5, h6, .font-poppins {
            font-family: 'Poppins', sans-serif;
        }
        
        /* Layout Structure */
        .register-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Left Hero Section */
        .hero-section {
            display: none;
            flex: 1;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.9) 0%, rgba(236, 72, 153, 0.9) 100%), 
                        url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1400&q=80') center/cover;
            padding: 4rem;
            color: white;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        @media (min-width: 992px) {
            .hero-section {
                display: flex;
            }
        }
        
        /* Floating shapes in hero */
        .shape-1 {
            position: absolute; width: 300px; height: 300px; border-radius: 50%;
            background: rgba(255,255,255,0.1); top: -100px; right: -100px; filter: blur(20px);
        }
        .shape-2 {
            position: absolute; width: 250px; height: 250px; border-radius: 50%;
            background: rgba(255,255,255,0.05); bottom: 10%; left: -50px; filter: blur(15px);
        }

        .form-section {
            flex: 1.2;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 4rem 1.5rem;
            background-color: #ffffff;
            overflow-y: auto;
            max-height: 100vh;
        }
        .form-wrapper {
            width: 100%;
            max-width: 600px;
            margin: auto;
        }

        /* Role Selection Cards */
        .role-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 2.5rem;
        }
        .role-card {
            cursor: pointer;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            padding: 1.25rem;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: white;
            position: relative;
            overflow: hidden;
        }
        .role-card::after {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.05) 0%, rgba(236, 72, 153, 0.05) 100%);
            opacity: 0; transition: opacity 0.3s;
        }
        .role-card:hover {
            border-color: #cbd5e1;
            transform: translateY(-2px);
        }
        .role-card:hover::after { opacity: 1; }
        .role-input:checked + .role-card {
            border-color: #4f46e5;
            box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.15);
        }
        .role-input:checked + .role-card .role-icon {
            color: #4f46e5;
            transform: scale(1.1);
        }
        .role-icon {
            font-size: 2.25rem;
            color: #94a3b8;
            margin-bottom: 0.75rem;
            transition: all 0.3s ease;
            display: inline-block;
        }
        .check-badge {
            position: absolute;
            top: 10px; right: 10px;
            color: #4f46e5;
            font-size: 1.25rem;
            opacity: 0;
            transform: scale(0.5);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .role-input:checked + .role-card .check-badge {
            opacity: 1;
            transform: scale(1);
        }

        /* Form Inputs */
        .form-label {
            font-weight: 500;
            color: #475569;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        .input-group-text {
            background-color: #f8fafc;
            border-color: #e2e8f0;
            color: #94a3b8;
            border-right: none;
            transition: all 0.2s;
        }
        .form-control, .form-select {
            border-color: #e2e8f0;
            padding: 0.75rem 1rem;
            border-left: none;
            background-color: #f8fafc;
            color: #334155;
            transition: all 0.2s;
        }
        /* Custom left border for selects */
        .form-select { border-left: 1px solid #e2e8f0; }
        
        .form-control:focus, .form-select:focus {
            box-shadow: none;
            background-color: #ffffff;
            border-color: #4f46e5;
        }
        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control {
            border-color: #4f46e5;
            background-color: #ffffff;
        }
        .input-group:focus-within .input-group-text {
            color: #4f46e5;
        }
        .input-group-text.password-toggle {
            cursor: pointer;
            border-left: none;
            border-right: 1px solid #e2e8f0;
        }
        .input-group:focus-within .password-toggle {
            border-right-color: #4f46e5;
        }

        /* Dynamic Sections */
        .dynamic-section {
            display: none;
            opacity: 0;
            transform: translateY(15px);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .dynamic-section.active {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }

        /* Section Headers */
        .section-header {
            display: flex;
            align-items: center;
            margin: 2rem 0 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .section-header h5 {
            margin: 0;
            color: #1e293b;
            font-weight: 600;
        }
        .badge-step {
            background: rgba(79, 70, 229, 0.1);
            color: #4f46e5;
            width: 32px; height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 0.85rem;
            font-weight: 700;
            margin-right: 12px;
            font-family: inherit;
        }

        /* Submit Button */
        .btn-brand {
            background: linear-gradient(to right, #4f46e5, #ec4899);
            border: none;
            color: #ffffff;
            font-weight: 600;
            padding: 0.85rem;
            border-radius: 12px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }
        .btn-brand:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(79, 70, 229, 0.4);
            color: white;
        }

        /* File Input Styling */
        .custom-file-upload {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.2s;
        }
        .custom-file-upload:hover {
            border-color: #4f46e5;
            background: #f1f5f9;
        }
        .file-input { display: none; }

        .required-mark { color: #ef4444; }
        
        /* Custom Checkbox */
        .custom-checkbox .form-check-input {
            width: 1.25em; height: 1.25em;
            margin-top: 0.15em;
            border-color: #cbd5e1;
            cursor: pointer;
        }
        .custom-checkbox .form-check-input:checked {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }
        .custom-checkbox label { cursor: pointer; color: #64748b; font-size: 0.95rem; }

        /* Animation for validation text */
        .invalid-feedback { font-size: 0.8rem; }
    </style>
</head>
<body>

    <div class="register-container">
        
        <!-- Left Hero Area (Desktop Only) -->
        <div class="hero-section">
            <div class="shape-1"></div>
            <div class="shape-2"></div>
            
            <div class="position-relative z-1">
                <a href="/" class="text-white text-decoration-none d-flex align-items-center gap-3 mb-5" style="transition: transform 0.3s; transform-origin: left;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                    <svg style="width: 56px; height: 56px; flex-shrink: 0;" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="ihub-grad1-reg" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#ffffff" /><stop offset="100%" stop-color="#f472b6" /></linearGradient>
                            <linearGradient id="ihub-grad2-reg" x1="100%" y1="0%" x2="0%" y2="100%"><stop offset="0%" stop-color="#38bdf8" /><stop offset="100%" stop-color="#a855f7" /></linearGradient>
                        </defs>
                        <path d="M50 15 L85 35 L85 75 L50 95 L15 75 L15 35 Z" fill="url(#ihub-grad1-reg)" opacity="0.3"/>
                        <path d="M50 15 L85 35 L85 75 L50 95 L15 75 L15 35 Z" stroke="url(#ihub-grad1-reg)" stroke-width="4" stroke-linejoin="round"/>
                        <circle cx="50" cy="55" r="18" fill="url(#ihub-grad2-reg)"/>
                        <path d="M50 55 L50 15 M50 55 L15 75 M50 55 L85 75" stroke="rgba(0,0,0,0.2)" stroke-width="4" stroke-linecap="round"/>
                        <circle cx="50" cy="15" r="6" fill="#ffffff"/><circle cx="15" cy="75" r="6" fill="#f472b6"/><circle cx="85" cy="75" r="6" fill="#38bdf8"/>
                        <circle cx="50" cy="55" r="8" fill="#ffffff"/>
                    </svg>
                    <div class="position-relative d-flex align-items-center" style="font-family: 'Poppins', sans-serif;">
                        <span class="text-uppercase d-flex align-items-center" style="font-size: 3rem; letter-spacing: 0.08em; transition: all 0.3s;">
                            <span class="fw-black text-white">INFLUENCE</span>
                            <span style="font-weight: 500; color: #cbd5e1; margin-left: 0.5rem;">HUB</span>
                        </span>
                    </div>
                </a>
                
                <h1 class="display-4 fw-bolder mb-4">The ultimate<br>influencer hub.</h1>
                <p class="fs-5 text-white-50 mb-0" style="max-width: 400px;">
                    Join thousands of creators and premium brands making impactful campaigns together. Your next big collaboration starts right here.
                </p>
            </div>

            <div class="position-relative z-1 mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex">
                        <img src="https://ui-avatars.com/api/?name=Alex&background=random" class="rounded-circle border border-2 border-white" width="45" style="z-index:3;">
                        <img src="https://ui-avatars.com/api/?name=Sam&background=random" class="rounded-circle border border-2 border-white ms-n2" width="45" style="z-index:2; margin-left:-15px;">
                        <img src="https://ui-avatars.com/api/?name=Jane&background=random" class="rounded-circle border border-2 border-white ms-n2" width="45" style="z-index:1; margin-left:-15px;">
                    </div>
                    <div>
                        <p class="mb-0 fw-bold">10,000+</p>
                        <p class="mb-0 text-white-50 small">Active Members</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Form Area -->
        <div class="form-section shadow-sm">
            <div class="form-wrapper">
                
                <div class="mb-5 text-center text-md-start">
                    <h2 class="fw-bolder mb-2" style="color: #0f172a;">Create your account</h2>
                    <p class="text-secondary">Get started in just a few minutes.</p>
                </div>

                <form action="{{ route('register.post') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate id="registerForm">
                    @csrf
                    
                    <!-- Role Selection -->
                    <div class="mb-4">
                        <label class="form-label d-block mb-3">I want to join as a <span class="required-mark">*</span></label>
                        <div class="role-selector">
                            <!-- Influencer Option -->
                            <div>
                                <input class="d-none role-input" type="radio" name="role" id="roleInfluencer" value="influencer" required>
                                <label class="role-card d-block" for="roleInfluencer">
                                    <i class="fa-solid fa-circle-check check-badge"></i>
                                    <i class="fa-solid fa-camera-retro role-icon mt-2"></i>
                                    <h6 class="font-poppins fw-bold mb-1 text-dark">Creator</h6>
                                    <p class="small text-muted mb-0">Find brand deals</p>
                                </label>
                            </div>
                            <!-- Brand Option -->
                            <div>
                                <input class="d-none role-input" type="radio" name="role" id="roleBrand" value="brand" required>
                                <label class="role-card d-block" for="roleBrand">
                                    <i class="fa-solid fa-circle-check check-badge"></i>
                                    <i class="fa-solid fa-store role-icon mt-2"></i>
                                    <h6 class="font-poppins fw-bold mb-1 text-dark">Brand</h6>
                                    <p class="small text-muted mb-0">Hire influencers</p>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 1: Basic Info -->
                    <div class="section-header">
                        <span class="badge-step">1</span>
                        <h5>Personal Details</h5>
                    </div>
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full Name <span class="required-mark">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
                                <input type="text" class="form-control" id="name" name="name" placeholder="John Doe" required>
                                <div class="invalid-feedback">Required.</div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address <span class="required-mark">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required>
                                <div class="invalid-feedback">Valid email required.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label">Password <span class="required-mark">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required minlength="8">
                                <span class="input-group-text password-toggle" onclick="togglePassword('password', 'eye-pass')">
                                    <i class="fa-regular fa-eye" id="eye-pass"></i>
                                </span>
                                <div class="invalid-feedback">At least 8 chars.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Confirm Password <span class="required-mark">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required>
                                <span class="input-group-text password-toggle" onclick="togglePassword('password_confirmation', 'eye-confirm')">
                                    <i class="fa-regular fa-eye" id="eye-confirm"></i>
                                </span>
                                <div class="invalid-feedback">Must match.</div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 2: Influencer Fields -->
                    <div id="influencerSection" class="dynamic-section">
                        <div class="section-header">
                            <span class="badge-step"><i class="fa-solid fa-star" style="font-size:0.7rem;"></i></span>
                            <h5>Creator Profile</h5>
                        </div>
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="username" class="form-label">Social Username <span class="required-mark">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">@</span>
                                    <input type="text" class="form-control dyn-inf" id="username" name="username" placeholder="johndoe">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="platform" class="form-label">Main Platform <span class="required-mark">*</span></label>
                                <select class="form-select dyn-inf" id="platform" name="platform">
                                    <option value="" selected disabled>Select...</option>
                                    <option value="instagram">Instagram</option>
                                    <option value="tiktok">TikTok</option>
                                    <option value="youtube">YouTube</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="category" class="form-label">Category / Niche <span class="required-mark">*</span></label>
                                <select class="form-select dyn-inf" id="category" name="category">
                                    <option value="" selected disabled>Select Niche...</option>
                                    <option value="fashion">Fashion & Style</option>
                                    <option value="tech">Technology</option>
                                    <option value="fitness">Fitness & Health</option>
                                    <option value="food">Food & Travel</option>
                                    <option value="gaming">Gaming</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="followers" class="form-label">Follower Count <span class="required-mark">*</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control dyn-inf" id="followers" name="followers" placeholder="e.g. 50000" min="0">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="location" class="form-label">Location (Optional)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-location-dot"></i></span>
                                    <input type="text" class="form-control" id="location" name="location" placeholder="e.g. Mumbai, India">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="tiktok_link" class="form-label">TikTok URL (Optional)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-brands fa-tiktok"></i></span>
                                    <input type="url" class="form-control" id="tiktok_link" name="tiktok_link" placeholder="https://tiktok.com/@user">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="youtube_link" class="form-label">YouTube URL (Optional)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-brands fa-youtube"></i></span>
                                    <input type="url" class="form-control" id="youtube_link" name="youtube_link" placeholder="https://youtube.com/@channel">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="package_price" class="form-label">Collab Starting Price (₹) (Optional)</label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" class="form-control" id="package_price" name="package_price" placeholder="15000" min="0">
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="influencer_bio" class="form-label">Short Bio <span class="required-mark">*</span></label>
                                <textarea class="form-control dyn-inf rounded-3" id="influencer_bio" name="bio" rows="3" placeholder="Tell brands why they should work with you..."></textarea>
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">Profile Photo</label>
                                <label class="custom-file-upload d-block">
                                    <i class="fa-solid fa-cloud-arrow-up fs-3 text-secondary mb-2"></i>
                                    <p class="mb-0 fw-medium text-dark">Click to upload image</p>
                                    <p class="small text-muted mt-1 mb-0">JPG, PNG up to 2MB</p>
                                    <input type="file" class="file-input" id="profile_image" name="profile_image" accept="image/*" onchange="updateFileName(this, 'inf-file-name')">
                                </label>
                                <div id="inf-file-name" class="mt-2 small text-primary fw-medium text-center"></div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 2: Brand Fields -->
                    <div id="brandSection" class="dynamic-section">
                        <div class="section-header">
                            <span class="badge-step"><i class="fa-solid fa-briefcase" style="font-size:0.75rem;"></i></span>
                            <h5>Company Details</h5>
                        </div>
                        
                        <div class="row g-4">
                            <div class="col-12">
                                <label for="company_name" class="form-label">Company / Brand Name <span class="required-mark">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-building"></i></span>
                                    <input type="text" class="form-control dyn-brand" id="company_name" name="company_name" placeholder="Acme Corporation">
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="industry" class="form-label">Industry (Optional)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-industry"></i></span>
                                    <input type="text" class="form-control" id="industry" name="industry" placeholder="e.g. Consumer Tech">
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="website_url" class="form-label">Website URL <span class="required-mark">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-globe"></i></span>
                                    <input type="url" class="form-control dyn-brand" id="website_url" name="website_url" placeholder="https://www.example.com">
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="brand_description" class="form-label">Brand Description <span class="required-mark">*</span></label>
                                <textarea class="form-control dyn-brand rounded-3" id="brand_description" name="brand_description" rows="3" placeholder="What does your company do? What kind of campaigns are you looking to run?"></textarea>
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">Company Logo</label>
                                <label class="custom-file-upload d-block">
                                    <i class="fa-solid fa-cloud-arrow-up fs-3 text-secondary mb-2"></i>
                                    <p class="mb-0 fw-medium text-dark">Click to upload logo</p>
                                    <p class="small text-muted mt-1 mb-0">Transparent PNG recommended</p>
                                    <input type="file" class="file-input" id="logo_upload" name="logo_upload" accept="image/*" onchange="updateFileName(this, 'brand-file-name')">
                                </label>
                                <div id="brand-file-name" class="mt-2 small text-primary fw-medium text-center"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit & Footer -->
                    <div class="mt-5">
                        <div class="form-check custom-checkbox mb-4">
                            <input class="form-check-input" type="checkbox" id="termsCheck" required>
                            <label class="form-check-label ps-2" for="termsCheck">
                                I agree to the <a href="#" class="text-decoration-none" style="color:#4f46e5;">Terms of Service</a> and <a href="#" class="text-decoration-none" style="color:#4f46e5;">Privacy Policy</a>.
                            </label>
                            <div class="invalid-feedback">You must accept the terms.</div>
                        </div>

                        <button class="btn btn-brand w-100 mb-4" type="submit">
                            Create My Account <i class="fa-solid fa-arrow-right ms-2"></i>
                        </button>
                        
                        <p class="text-center text-secondary mb-0">
                            Already have an account? 
                            <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color:#4f46e5;">Log in instead</a>
                        </p>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Interactions Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            const roleInputs = document.querySelectorAll('.role-input');
            const infSection = document.getElementById('influencerSection');
            const brandSection = document.getElementById('brandSection');
            
            const infFields = document.querySelectorAll('.dyn-inf');
            const brandFields = document.querySelectorAll('.dyn-brand');

            // Handle Dynamic Sections
            roleInputs.forEach(input => {
                input.addEventListener('change', function() {
                    const role = this.value;
                    
                    if (role === 'influencer') {
                        brandSection.classList.remove('active');
                        setTimeout(() => infSection.classList.add('active'), 50);
                        
                        infFields.forEach(f => f.setAttribute('required', 'required'));
                        brandFields.forEach(f => { f.removeAttribute('required'); f.classList.remove('is-invalid'); });
                        
                    } else if (role === 'brand') {
                        infSection.classList.remove('active');
                        setTimeout(() => brandSection.classList.add('active'), 50);
                        
                        brandFields.forEach(f => f.setAttribute('required', 'required'));
                        infFields.forEach(f => { f.removeAttribute('required'); f.classList.remove('is-invalid'); });
                    }
                });
            });

            // Trigger if pre-selected
            const checkedRole = document.querySelector('.role-input:checked');
            if (checkedRole) checkedRole.dispatchEvent(new Event('change'));
        });

        // Show selected file name in custom upload
        function updateFileName(input, textId) {
            const display = document.getElementById(textId);
            if(input.files && input.files[0]) {
                display.innerHTML = '<i class="fa-solid fa-check-circle me-1"></i> ' + input.files[0].name;
            } else {
                display.innerHTML = '';
            }
        }

        // Toggle Password Visibility
        function togglePassword(inputId, iconId) {
            const inp = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (inp.type === 'password') {
                inp.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                inp.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        // Bootstrap Validation with Custom Password Match Logic
        (() => {
            'use strict'
            const forms = document.querySelectorAll('.needs-validation')
            
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    
                    const pass = document.getElementById('password').value;
                    const confirmInput = document.getElementById('password_confirmation');
                    
                    if (pass !== confirmInput.value && confirmInput.value !== '') {
                        confirmInput.setCustomValidity('Passwords do not match');
                    } else {
                        confirmInput.setCustomValidity('');
                    }

                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                    
                }, false)
            })
        })()
    </script>
</body>
</html>
