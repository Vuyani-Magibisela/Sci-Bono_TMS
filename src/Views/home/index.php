<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Orbitron:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= asset('assets/css/main.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/auth.css') ?>">
    
    <style>
        /* Landing Page Specific Styles */
        :root {
            --sb-primary: #0056b3;
            --sb-secondary: #00a8e8;
            --sb-accent: #f0ad4e;
            --sb-dark: #1a1a1a;
            --sb-light: #f8f9fa;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--sb-light);
            color: var(--sb-dark);
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            color: var(--sb-primary);
            font-size: 1.5rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link {
            color: var(--sb-dark);
            font-weight: 500;
            margin-left: 1.5rem;
            transition: color 0.3s;
            text-decoration: none;
        }

        .nav-link:hover {
            color: var(--sb-secondary);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--sb-primary), var(--sb-secondary));
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 86, 179, 0.3);
            color: white;
        }

        /* Hero Section */
        .hero-section {
            padding: 160px 0 100px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-title {
            font-family: 'Orbitron', sans-serif;
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, var(--sb-primary), var(--sb-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: #6c757d;
            margin-bottom: 2rem;
            max-width: 600px;
        }

        /* Features Section */
        .features-section {
            padding: 100px 0;
            background: white;
        }

        .section-title {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title h2 {
            font-family: 'Orbitron', sans-serif;
            font-size: 2.5rem;
            color: var(--sb-primary);
            margin-bottom: 1rem;
        }

        .feature-card {
            padding: 2rem;
            border-radius: 20px;
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: transform 0.3s;
            height: 100%;
            text-align: center;
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: rgba(0, 86, 179, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: var(--sb-primary);
            font-size: 1.5rem;
        }

        /* Programs Section */
        .programs-section {
            padding: 100px 0;
            background: #f8f9fa;
        }

        .program-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
            margin-bottom: 30px;
        }

        .program-card:hover {
            transform: translateY(-5px);
        }

        .program-img {
            height: 200px;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #adb5bd;
        }

        .program-body {
            padding: 1.5rem;
        }

        /* Footer */
        .footer {
            background: var(--sb-dark);
            color: white;
            padding: 80px 0 30px;
        }

        .footer-logo {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            display: block;
            color: white;
            text-decoration: none;
        }

        .footer-links a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            display: block;
            margin-bottom: 0.8rem;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: var(--sb-secondary);
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: white;
            margin-right: 10px;
            transition: background 0.3s;
            text-decoration: none;
        }

        .social-links a:hover {
            background: var(--sb-primary);
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-atom"></i> Sci-Bono TMS
            </a>
            <div class="d-flex align-items-center">
                <a href="#programs" class="nav-link d-none d-md-block">Programs</a>
                <a href="#about" class="nav-link d-none d-md-block">About</a>
                <a href="<?= url('/auth/login') ?>" class="nav-link">Login</a>
                <a href="<?= url('/auth/register') ?>" class="btn-primary ms-3">Get Started</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">Empowering the Future of 4IR Skills</h1>
                    <p class="hero-subtitle">
                        A comprehensive platform for managing, delivering, and tracking world-class ICT training programs. Join the revolution in digital skills development.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="<?= url('/auth/register') ?>" class="btn btn-primary btn-lg px-4">Start Learning</a>
                        <a href="#programs" class="btn btn-outline-secondary btn-lg px-4" style="border-radius: 50px;">Explore Programs</a>
                    </div>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0">
                    <img src="https://placehold.co/600x400/0056b3/ffffff?text=Sci-Bono+TMS" alt="Platform Preview" class="img-fluid rounded-3 shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="about">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose Sci-Bono TMS?</h2>
                <p class="text-muted">Built for trainers, organizations, and learners alike.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <h4>Interactive Learning</h4>
                        <p class="text-muted">Engage with rich content, video lessons, and practical assessments designed for 4IR skills.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4>Progress Tracking</h4>
                        <p class="text-muted">Monitor your journey with detailed analytics, completion tracking, and instant feedback.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <h4>Certification</h4>
                        <p class="text-muted">Earn recognized certificates upon completion to boost your professional portfolio.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section class="programs-section" id="programs">
        <div class="container">
            <div class="section-title">
                <h2>Our Training Programs</h2>
                <p class="text-muted">Expert-led courses designed for the digital age.</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="program-card">
                        <div class="program-img">
                            <i class="fas fa-robot fa-3x"></i>
                        </div>
                        <div class="program-body">
                            <h5>Robotics & Coding</h5>
                            <p class="text-muted small">Master the fundamentals of robotics, automation, and programming logic.</p>
                            <a href="#" class="btn btn-sm btn-outline-primary rounded-pill">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="program-card">
                        <div class="program-img">
                            <i class="fas fa-network-wired fa-3x"></i>
                        </div>
                        <div class="program-body">
                            <h5>IT Essentials</h5>
                            <p class="text-muted small">Comprehensive training on hardware, software, and network fundamentals.</p>
                            <a href="#" class="btn btn-sm btn-outline-primary rounded-pill">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="program-card">
                        <div class="program-img">
                            <i class="fas fa-brain fa-3x"></i>
                        </div>
                        <div class="program-body">
                            <h5>AI for Youth</h5>
                            <p class="text-muted small">Introduction to Artificial Intelligence concepts and ethical applications.</p>
                            <a href="#" class="btn btn-sm btn-outline-primary rounded-pill">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <a href="#" class="footer-logo">Sci-Bono TMS</a>
                    <p class="text-white-50 small">
                        Advancing equitable access to science, technology, research, engineering, arts, and mathematics education.
                    </p>
                    <div class="social-links mt-3">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-md-2 mb-4">
                    <h6 class="text-white mb-3">Platform</h6>
                    <div class="footer-links">
                        <a href="#">Courses</a>
                        <a href="#">Organizations</a>
                        <a href="#">Trainers</a>
                        <a href="#">Pricing</a>
                    </div>
                </div>
                <div class="col-md-2 mb-4">
                    <h6 class="text-white mb-3">Support</h6>
                    <div class="footer-links">
                        <a href="#">Help Center</a>
                        <a href="#">Contact Us</a>
                        <a href="#">Terms of Service</a>
                        <a href="#">Privacy Policy</a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <h6 class="text-white mb-3">Contact</h6>
                    <ul class="list-unstyled text-white-50 small">
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> Sci-Bono Discovery Centre, Newtown</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i> +27 11 639 8400</li>
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i> info@sci-bono.co.za</li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="text-center text-white-50 small">
                &copy; <?= date('Y') ?> Sci-Bono Discovery Centre. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
