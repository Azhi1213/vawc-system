<!-- File: resources/views/welcome.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VAWC Reporting System - Violence Against Women and Children</title>
    
    <!-- ito ang Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4a154b;
            --primary-dark: #350a36;
            --primary-light: #6d2c70;
            --accent-color: #8e44ad;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            z-index: 2;
            position: relative;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.05)" points="0,0 1000,300 1000,1000 0,700"/></svg>');
            z-index: 1;
        }

        .navbar {
            background: rgba(74, 21, 75, 0.95) !important;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: bold;
            margin-bottom: 2rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        .btn-hero {
            background: white;
            color: var(--primary-color);
            border: none;
            border-radius: 50px;
            padding: 15px 40px;
            font-weight: 600;
            font-size: 1.1rem;
            margin: 10px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-hero:hover {
            color: var(--primary-color);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .btn-hero-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-hero-outline:hover {
            background: white;
            color: var(--primary-color);
        }

        .features-section {
            padding: 100px 0;
            background: #f8f9fa;
        }

        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            height: 100%;
            border: none;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .feature-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 2rem;
        }

        .feature-title {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
            color: var(--primary-color);
        }

        .stats-section {
            background: var(--primary-color);
            color: white;
            padding: 80px 0;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .cta-section {
            background: linear-gradient(135deg, var(--accent-color), var(--primary-color));
            color: white;
            padding: 100px 0;
            text-align: center;
        }

        .footer {
            background: var(--primary-dark);
            color: white;
            padding: 50px 0 30px;
        }

        .footer h5 {
            color: white;
            margin-bottom: 2rem;
        }

        .footer a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer a:hover {
            color: white;
        }

        .emergency-banner {
            background: #dc3545;
            color: white;
            padding: 15px 0;
            text-align: center;
            font-weight: 600;
        }

        .emergency-banner a {
            color: white;
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .btn-hero {
                display: block;
                margin: 10px auto;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!--ito ang Emergency Banner -->
    <div class="emergency-banner">
        <div class="container">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Emergency Hotline: 8888 | Text HELP to 2366</strong>
            <span class="d-none d-md-inline"> | For immediate assistance, call your local police: 911</span>
        </div>
    </div>

    <!-- ito ang mga Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-shield-alt me-2"></i>VAWC System
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="fas fa-user-plus me-1"></i>Register
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                            </a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- ito ang Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1 class="hero-title">Protecting Our Community</h1>
                        <p class="hero-subtitle">
                            A secure, confidential platform for reporting Violence Against Women and Children. 
                            Your voice matters, and we're here to help.
                        </p>
                        <div class="hero-buttons mt-4">
                            @guest
                                <a href="{{ route('register') }}" class="btn-hero">
                                    <i class="fas fa-user-plus me-2"></i>Get Started
                                </a>
                                <a href="{{ route('login') }}" class="btn-hero btn-hero-outline">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}" class="btn-hero">
                                    <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
                                </a>
                            @endguest
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="hero-image mt-5 mt-lg-0">
                        <i class="fas fa-shield-alt" style="font-size: 15rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ito ang mga Features Section -->
    <section id="features" class="features-section">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-4 fw-bold mb-3" style="color: var(--primary-color);">How We Help</h2>
                    <p class="lead text-muted">Comprehensive tools and support for violence prevention and response</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h4 class="feature-title">Secure Reporting</h4>
                        <p class="text-muted">
                            Report incidents safely and confidentially with our secure online platform. 
                            Your privacy is our priority.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-gavel"></i>
                        </div>
                        <h4 class="feature-title">Legal Protection</h4>
                        <p class="text-muted">
                            Barangay Protection Orders (BPO) can be issued quickly to ensure 
                            immediate protection for victims.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h4 class="feature-title">Support Network</h4>
                        <p class="text-muted">
                            Connect with trained professionals and support services. 
                            You're not alone in this journey.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h4 class="feature-title">24/7 Availability</h4>
                        <p class="text-muted">
                            Access the system anytime, anywhere. Emergency support 
                            is available around the clock.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-share-square"></i>
                        </div>
                        <h4 class="feature-title">Agency Referrals</h4>
                        <p class="text-muted">
                            Seamless referrals to appropriate agencies like police, 
                            DSWD, and other support organizations.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4 class="feature-title">Mobile Friendly</h4>
                        <p class="text-muted">
                            Access the system from any device. Our responsive design 
                            works on phones, tablets, and computers.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

       <!-- About Section -->
       <section id="about" class="features-section">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-4 fw-bold mb-3" style="color: var(--primary-color);">About</h2>
                    <p class="lead text-muted">Learn more about the VAWC Reporting System and our mission.</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card feature-card">
                        <p class="mb-0 text-muted">
                            We aim to provide a secure, accessible platform to report and manage cases of
                            violence against women and children, connecting victims to immediate support and
                            protection.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Replace the existing Stats Section with this -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-number" data-count="{{ $stats['cases_handled'] ?? 0 }}">0</div>
                    <div class="stat-label">Cases Handled</div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-number" data-count="{{ $stats['hours_support'] ?? 24 }}">0</div>
                    <div class="stat-label">Hours Support</div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-number" data-count="{{ $stats['success_rate'] ?? 0 }}">0</div>
                    <div class="stat-label">% Success Rate</div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-number" data-count="{{ $stats['partner_agencies'] ?? 5 }}">0</div>
                    <div class="stat-label">Partner Agencies</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ito ang CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="display-4 fw-bold mb-4">Ready to Make a Difference?</h2>
                    <p class="lead mb-5">
                        Join our community in creating a safer environment for everyone. 
                        Your report can save lives and protect our most vulnerable community members.
                    </p>
                    @guest
                        <a href="{{ route('register') }}" class="btn-hero me-3">
                            <i class="fas fa-user-plus me-2"></i>Create Account
                        </a>
                        <a href="{{ route('login') }}" class="btn-hero btn-hero-outline">
                            <i class="fas fa-sign-in-alt me-2"></i>Login Now
                        </a>
                    @else
                        <a href="{{ route('incidents.create') }}" class="btn-hero">
                            <i class="fas fa-plus-circle me-2"></i>Report Incident
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>

    <!--ito naman ang Footer -->
    <footer class="footer text-center" id="contact">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6 mb-4 text-center">
                    <h5><i class="fas fa-shield-alt me-2"></i>VAWC System</h5>
                    <p class="text-muted">
                        Committed to protecting women and children in our community through 
                        technology, support, and compassionate response.
                    </p>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 text-center">
                    <h5>Emergency Contacts</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-phone me-2"></i>Emergency Hotline: 8888</li>
                        <li class="mb-2"><i class="fas fa-sms me-2"></i>Text HELP to: 2366</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i>Police: 911</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i>DSWD: (02) 8931-8101</li>
                    </ul>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="row align-items-center">
                <div class="col-12 text-center">
                    <p class="mb-2">&copy; 2024 VAWC Reporting System. All rights reserved.</p>
                    <div class="mb-2">
                        <a href="{{ route('privacy') }}" class="me-3">Privacy Policy</a>
                        <a href="{{ route('terms') }}" class="me-3">Terms of Service</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <style>
        /* Make muted text inside footer appear white */
        .footer .text-muted { color: rgba(255,255,255,0.85) !important; }
    </style>

    <!-- ito ang Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    
    <script>
        // Smooth scrolling for anchor links
        $('a[href^="#"]').on('click', function(event) {
            var target = $(this.getAttribute('href'));
            if( target.length ) {
                event.preventDefault();
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 70
                }, 1000);
            }
        });

        // Animate statistics
        function animateStats() {
            $('.stat-number').each(function() {
                const $this = $(this);
                const countTo = $this.attr('data-count');
                
                $({ countNum: 0 }).animate({
                    countNum: countTo
                }, {
                    duration: 2000,
                    easing: 'linear',
                    step: function() {
                        $this.text(Math.floor(this.countNum));
                    },
                    complete: function() {
                        $this.text(this.countNum);
                    }
                });
            });
        }

        // Trigger stats animation when in viewport
        $(window).scroll(function() {
            const statsSection = $('.stats-section');
            const scrollTop = $(window).scrollTop();
            const statsTop = statsSection.offset().top - $(window).height() + 200;
            
            if (scrollTop > statsTop && !statsSection.hasClass('animated')) {
                statsSection.addClass('animated');
                animateStats();
            }
        });

        // Navbar scroll effect
        $(window).scroll(function() {
            if ($(window).scrollTop() > 50) {
                $('.navbar').addClass('scrolled');
            } else {
                $('.navbar').removeClass('scrolled');
            }
        });
    </script>
</body>
</html>