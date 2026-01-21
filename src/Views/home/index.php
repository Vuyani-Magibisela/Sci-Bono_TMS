<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    
    <!-- Design System CSS -->
    <link rel="stylesheet" href="<?= asset('css/design-system.css') ?>">
    
    <style>
        /* Custom styles for home page */
        .hero-section {
            background: linear-gradient(135deg, var(--neutral-50), var(--neutral-100));
            padding: var(--space-20) 0 var(--space-16);
        }
        .hero-img {
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-medium);
        }
        .feature-card {
            background: var(--white);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-soft);
            padding: var(--space-6);
            text-align: center;
            height: 100%;
            transition: all 0.3s var(--ease-in-out);
            border: 1px solid var(--neutral-200);
        }
        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-medium);
        }
        .feature-icon-wrapper {
            width: 70px;
            height: 70px;
            background: rgba(37, 99, 235, 0.1); /* Primary Blue with transparency */
            border-radius: var(--radius-full);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto var(--space-4);
            color: var(--primary-blue);
            font-size: var(--text-2xl);
        }
        .program-card {
            background: var(--white);
            border-radius: var(--radius-xl);
            overflow: hidden;
            box-shadow: var(--shadow-soft);
            transition: all 0.3s var(--ease-in-out);
            border: 1px solid var(--neutral-200);
            height: 100%; /* Ensure cards are same height */
        }
        .program-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-medium);
        }
        .program-img-placeholder {
            height: 200px;
            background: var(--neutral-100);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--neutral-400);
            font-size: var(--text-4xl);
        }
        .program-body {
            padding: var(--space-6);
        }
        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: var(--radius-full);
            color: var(--white);
            margin-right: var(--space-2);
            transition: background 0.3s var(--ease-in-out);
            text-decoration: none;
        }
        .social-links a:hover {
            background: var(--primary-blue);
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="nav-dark-demo" style="position: sticky; top: 0; z-index: 100;">
        <div class="ds-container" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
            <a class="nav-logo" href="#">Sci-Bono TMS</a>
            <div style="display: flex; align-items: center; gap: var(--space-2);">
                <a href="#programs" class="nav-item">Programs</a>
                <a href="#about" class="nav-item">About</a>
                <?php if (!auth()->check()): ?>
                    <a href="<?= url('/auth/login') ?>" class="nav-item">Login</a>
                    <a href="<?= url('/auth/register') ?>" class="btn btn-primary" style="margin-left: var(--space-3);">Get Started</a>
                <?php else: ?>
                    <a href="<?= url('/dashboard') ?>" class="nav-item">Dashboard</a>
                    <a href="<?= url('/auth/logout') ?>" class="btn btn-secondary" style="margin-left: var(--space-3);">Logout</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="ds-container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); align-items: center; gap: var(--space-8);">
                <div>
                    <h1 class="ds-section-title" style="font-size: var(--text-5xl); font-weight: var(--font-extrabold); margin-bottom: var(--space-4);">Empowering the Future of 4IR Skills</h1>
                    <p class="ds-section-desc" style="max-width: 600px; margin-bottom: var(--space-6);">
                        A comprehensive platform for managing, delivering, and tracking world-class ICT training programs. Join the revolution in digital skills development.
                    </p>
                    <div style="display: flex; gap: var(--space-4);">
                        <a href="<?= url('/auth/register') ?>" class="btn btn-primary btn-lg">Start Learning</a>
                        <a href="#programs" class="btn btn-secondary btn-lg">Explore Programs</a>
                    </div>
                </div>
                <div>
                    <img src="https://placehold.co/600x400/0056b3/ffffff?text=Sci-Bono+TMS" alt="Platform Preview" class="hero-img" style="max-width: 100%; height: auto;">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="ds-section" id="about">
        <div class="ds-container">
            <div style="text-align: center; margin-bottom: var(--space-12);">
                <h2 class="ds-section-title">Why Choose Sci-Bono TMS?</h2>
                <p class="ds-section-desc">Built for trainers, organizations, and learners alike.</p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: var(--space-6);">
                <div class="feature-card">
                    <div class="feature-icon-wrapper">
                        💻
                    </div>
                    <h3 class="card-title">Interactive Learning</h3>
                    <p class="card-desc">Engage with rich content, video lessons, and practical assessments designed for 4IR skills.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon-wrapper">
                        📈
                    </div>
                    <h3 class="card-title">Progress Tracking</h3>
                    <p class="card-desc">Monitor your journey with detailed analytics, completion tracking, and instant feedback.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon-wrapper">
                        🏆
                    </div>
                    <h3 class="card-title">Certification</h3>
                    <p class="card-desc">Earn recognized certificates upon completion to boost your professional portfolio.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section class="ds-section" id="programs" style="background-color: var(--neutral-50);">
        <div class="ds-container">
            <div style="text-align: center; margin-bottom: var(--space-12);">
                <h2 class="ds-section-title">Our Training Programs</h2>
                <p class="ds-section-desc">Expert-led courses designed for the digital age.</p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: var(--space-6);">
                <div class="program-card">
                    <div class="program-img-placeholder">
                        🤖
                    </div>
                    <div class="program-body">
                        <h3 class="card-title">Robotics & Coding</h3>
                        <p class="card-desc" style="margin-bottom: var(--space-4);">Master the fundamentals of robotics, automation, and programming logic.</p>
                        <a href="#" class="btn btn-sm btn-secondary">Learn More</a>
                    </div>
                </div>
                <div class="program-card">
                    <div class="program-img-placeholder">
                        🌐
                    </div>
                    <div class="program-body">
                        <h3 class="card-title">IT Essentials</h3>
                        <p class="card-desc" style="margin-bottom: var(--space-4);">Comprehensive training on hardware, software, and network fundamentals.</p>
                        <a href="#" class="btn btn-sm btn-secondary">Learn More</a>
                    </div>
                </div>
                <div class="program-card">
                    <div class="program-img-placeholder">
                        🧠
                    </div>
                    <div class="program-body">
                        <h3 class="card-title">AI for Youth</h3>
                        <p class="card-desc" style="margin-bottom: var(--space-4);">Introduction to Artificial Intelligence concepts and ethical applications.</p>
                        <a href="#" class="btn btn-sm btn-secondary">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="ds-footer">
        <div class="ds-container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-8); padding-bottom: var(--space-8);">
                <div>
                    <a href="#" class="nav-logo" style="color: var(--white); margin-bottom: var(--space-4);">Sci-Bono TMS</a>
                    <p style="color: var(--neutral-400); font-size: var(--text-sm);">
                        Advancing equitable access to science, technology, research, engineering, arts, and mathematics education.
                    </p>
                    <div class="social-links" style="margin-top: var(--space-6);">
                        <a href="#">📘</a>
                        <a href="#">🐦</a>
                        <a href="#">💼</a>
                        <a href="#">📸</a>
                    </div>
                </div>
                <div>
                    <h6 style="color: var(--white); font-size: var(--text-lg); margin-bottom: var(--space-4);">Platform</h6>
                    <div style="display: flex; flex-direction: column; gap: var(--space-2);">
                        <a href="#" style="color: var(--neutral-400); text-decoration: none;">Courses</a>
                        <a href="#" style="color: var(--neutral-400); text-decoration: none;">Organizations</a>
                        <a href="#" style="color: var(--neutral-400); text-decoration: none;">Trainers</a>
                        <a href="#" style="color: var(--neutral-400); text-decoration: none;">Pricing</a>
                    </div>
                </div>
                <div>
                    <h6 style="color: var(--white); font-size: var(--text-lg); margin-bottom: var(--space-4);">Support</h6>
                    <div style="display: flex; flex-direction: column; gap: var(--space-2);">
                        <a href="#" style="color: var(--neutral-400); text-decoration: none;">Help Center</a>
                        <a href="#" style="color: var(--neutral-400); text-decoration: none;">Contact Us</a>
                        <a href="#" style="color: var(--neutral-400); text-decoration: none;">Terms of Service</a>
                        <a href="#" style="color: var(--neutral-400); text-decoration: none;">Privacy Policy</a>
                    </div>
                </div>
                <div>
                    <h6 style="color: var(--white); font-size: var(--text-lg); margin-bottom: var(--space-4);">Contact</h6>
                    <ul style="list-style: none; padding: 0; color: var(--neutral-400); font-size: var(--text-sm);">
                        <li style="margin-bottom: var(--space-2);">📍 Sci-Bono Discovery Centre, Newtown</li>
                        <li style="margin-bottom: var(--space-2);">📞 +27 11 639 8400</li>
                        <li style="margin-bottom: var(--space-2);">📧 info@sci-bono.co.za</li>
                    </ul>
                </div>
            </div>
            <hr style="border-color: var(--neutral-700); margin: var(--space-8) 0;">
            <div style="text-align: center; color: var(--neutral-500); font-size: var(--text-sm);">
                &copy; <?= date('Y') ?> Sci-Bono Discovery Centre. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
