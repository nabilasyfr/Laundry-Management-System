<?php
session_start();
// Cek apakah pengguna sudah login
$loggedIn = isset($_SESSION['user_id']) ? true : false;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry Shop - Bersih, Cepat, dan Terpercaya</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1e88e5;
            --secondary-color: #e3f2fd;
            --text-dark: #333;
            --text-light: #666;
            --white: #fff;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
        }
        
        /* Header styles */
        .navbar {
            background-color: var(--white);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            padding: 15px 0;
        }
        
        .navbar-brand {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 24px;
        }
        
        .nav-link {
            color: var(--text-dark);
            font-weight: 500;
            margin: 0 10px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            color: var(--primary-color);
        }
        
        .btn-get-started {
            background-color: var(--primary-color);
            color: var(--white);
            border-radius: 4px;
            padding: 8px 20px;
            font-weight: 500;
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-get-started:hover {
            background-color: #1565c0;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        /* Hero section */
        .hero-section {
            background-color: var(--secondary-color);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-title {
            font-size: 42px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        
        .hero-subtitle {
            font-size: 18px;
            margin-bottom: 30px;
            color: var(--text-light);
        }
        
        .bubble {
            position: absolute;
            border-radius: 50%;
            background-color: rgba(30, 136, 229, 0.1);
            z-index: 0;
        }
        
        .bubble-1 {
            width: 100px;
            height: 100px;
            top: 20%;
            right: 10%;
        }
        
        .bubble-2 {
            width: 60px;
            height: 60px;
            top: 60%;
            right: 5%;
        }
        
        .bubble-3 {
            width: 40px;
            height: 40px;
            top: 40%;
            right: 20%;
        }
        
        /* Services Section */
        .services-section {
            padding: 80px 0;
            background-color: var(--white);
        }
        
        .section-title {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 15px;
        }
        
        .section-subtitle {
            font-size: 18px;
            text-align: center;
            color: var(--text-light);
            margin-bottom: 50px;
        }
        
        .service-card {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }
        
        .service-img {
            height: 200px;
            object-fit: cover;
        }
        
        .service-title {
            font-size: 20px;
            font-weight: 600;
            margin: 15px 0 10px;
        }
        
        .service-desc {
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 15px;
        }
        
        .learn-more {
            color: var(--primary-color);
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        
        .learn-more i {
            margin-left: 5px;
            transition: all 0.3s ease;
        }
        
        .learn-more:hover i {
            transform: translateX(5px);
        }
        
        /* Why Choose Us */
        .why-choose-section {
            padding: 80px 0;
            background-color: var(--primary-color);
            color: var(--white);
        }
        
        .why-choose-title {
            color: var(--white);
            text-align: center;
            margin-bottom: 15px;
            font-size: 32px;
            font-weight: 700;
        }
        
        .why-choose-subtitle {
            color: rgba(255, 255, 255, 0.8);
            text-align: center;
            margin-bottom: 50px;
        }
        
        .feature-icon {
            width: 120px;
            height: 120px;
            background-color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .feature-icon img {
            width: 60px;
            height: 60px;
        }
        
        .feature-title {
            text-align: center;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        /* Testimonials */
        .testimonials-section {
            padding: 80px 0;
            background-color: var(--white);
        }
        
        .testimonial-card {
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
            position: relative;
        }
        
        .testimonial-text {
            font-style: italic;
            margin-bottom: 20px;
            color: var(--text-light);
        }
        
        .testimonial-user {
            display: flex;
            align-items: center;
        }
        
        .testimonial-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 10px;
        }
        
        .testimonial-name {
            font-weight: 600;
            margin-bottom: 0;
        }
        
        .testimonial-rating {
            color: #ffc107;
            margin-top: 5px;
        }
        
        .testimonial-quote {
            position: absolute;
            left: 20px;
            top: 20px;
            color: var(--primary-color);
            opacity: 0.2;
            font-size: 32px;
        }
        
        /* Gallery Section */
        .gallery-section {
            padding: 0;
            margin-bottom: 80px;
        }
        
        .gallery-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        
        /* CTA Button */
        .btn-schedule {
            background-color: var(--primary-color);
            color: var(--white);
            padding: 12px 30px;
            border-radius: 4px;
            font-weight: 500;
            border: none;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .btn-schedule:hover {
            background-color: #1565c0;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            color: var(--white);
            text-decoration: none;
        }
        
        /* Footer */
        .footer {
            background-color: #f8f9fa;
            padding: 30px 0;
            color: var(--text-light);
        }
        
        .footer-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .footer-links a {
            display: block;
            color: var(--text-light);
            margin-bottom: 10px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer-links a:hover {
            color: var(--primary-color);
            text-decoration: none;
        }
        
        .footer-social a {
            display: inline-flex;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: var(--white);
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        
        .footer-social a:hover {
            background-color: #1565c0;
            transform: translateY(-2px);
        }
        
        .footer-bottom {
            padding-top: 20px;
            border-top: 1px solid #eee;
            margin-top: 30px;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">Laundry Shop</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto me-4">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="services.php">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pricing.php">Pricing</a>
                    </li>
                </ul>
                <?php if($loggedIn): ?>
                    <a href="registration.php" class="btn btn-get-started">Get Started</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8 mx-auto text-center">
                    <h1 class="hero-title">Laundry made Easy</h1>
                    <p class="hero-subtitle">Effortless laundry, fresh clothes- delivered to your door.<br>Ready to simplify your life?</p>
                </div>
            </div>
        </div>
        <!-- Decorative bubbles -->
        <div class="bubble bubble-1"></div>
        <div class="bubble bubble-2"></div>
        <div class="bubble bubble-3"></div>
    </section>
    
    <!-- Gallery Section -->
    <section class="gallery-section">
        <div class="container-fluid p-0">
            <div class="row g-0">
                <div class="col-md-3 col-6">
                    <img src="assets/images/laundry-1.jpg" class="gallery" alt="Laundry Service">
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section">
        <div class="container">
            <h2 class="section-title">Our Services</h2>
            <p class="section-subtitle">Explore our laundry services-washing, drying, ironing, and more. Fresh clothes, made easy.</p>
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="service-card">
                        <div class="p-4">
                            <h3 class="service-title">Dry Cleaning</h3>
                            <p class="service-desc">Expert stain removal and fabric care. Your clothes, refreshed and revived.</p>
                            <a href="services.php#dry-cleaning" class="learn-more">Learn more <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="service-card">
                        <img src="assets/images/wash-fold.jpg" class="service-img w-100" alt="Wash & Fold">
                        <div class="p-4">
                            <h3 class="service-title">Wash & Fold</h3>
                            <p class="service-desc">Expert stain removal and fabric care. Your clothes, refreshed and revived.</p>
                            <a href="services.php#wash-fold" class="learn-more">Learn more <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="service-card">
                        <img src="assets/images/ironing.jpg" class="service-img w-100" alt="Ironing">
                        <div class="p-4">
                            <h3 class="service-title">Ironing</h3>
                            <p class="service-desc">Expert stain removal and fabric care. Your clothes, refreshed and revived.</p>
                            <a href="services.php#ironing" class="learn-more">Learn more <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="why-choose-section">
        <div class="container">
            <h2 class="why-choose-title">Why Chose Us?</h2>
            <p class="why-choose-subtitle">Chose us for reliable, fast, and affordable laundry services- fresh clothes, every time.</p>
            
            <div class="row mt-5">
                <div class="col-md-4 mb-4">
                    <div class="feature-icon">
                        <img src="assets/images/delivery-icon.png" alt="Fast Delivery">
                    </div>
                    <h3 class="feature-title">Fast Delivery</h3>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="feature-icon">
                        <img src="assets/images/price-icon.png" alt="Affordable Price">
                    </div>
                    <h3 class="feature-title">Affordable Price</h3>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="feature-icon">
                        <img src="assets/images/eco-icon.png" alt="Eco-Friendly">
                    </div>
                    <h3 class="feature-title">Eco-Friendly</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials-section">
        <div class="container">
            <h2 class="section-title">Why they choose us?</h2>
            <p class="section-subtitle">Don't just take our word for it-here's what our customers have to say.</p>
            
            <div class="row mt-5">
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <i class="fas fa-quote-left testimonial-quote"></i>
                        <p class="testimonial-text">The service was really good and the clothes was really clean and fresh.</p>
                        <div class="testimonial-user">
                            <img src="assets/images/user-1.jpg" class="testimonial-avatar" alt="User">
                            <div>
                                <p class="testimonial-name">Aarti Shah</p>
                                <div class="testimonial-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <i class="fas fa-quote-left testimonial-quote"></i>
                        <p class="testimonial-text">The service was really good and the clothes was really clean and fresh.</p>
                        <div class="testimonial-user">
                            <img src="assets/images/user-2.jpg" class="testimonial-avatar" alt="User">
                            <div>
                                <p class="testimonial-name">Aarti Shah</p>
                                <div class="testimonial-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <i class="fas fa-quote-left testimonial-quote"></i>
                        <p class="testimonial-text">The service was really good and the clothes was really clean and fresh.</p>
                        <div class="testimonial-user">
                            <img src="assets/images/user-3.jpg" class="testimonial-avatar" alt="User">
                            <div>
                                <p class="testimonial-name">Aarti Shah</p>
                                <div class="testimonial-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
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
                    <h3 class="footer-title">Laundry Shop</h3>
                    <p>Providing quality laundry services since 2010. We take care of your clothes so you don't have to.</p>
                    <div class="footer-social mt-3">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h3 class="footer-title">Quick Links</h3>
                    <div class="footer-links">
                        <a href="about.php">About Us</a>
                        <a href="services.php">Services</a>
                        <a href="pricing.php">Pricing</a>
                        <a href="contact.php">Contact Us</a>
                        <a href="faq.php">FAQ</a>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h3 class="footer-title">Contact Info</h3>
                    <p><i class="fas fa-map-marker-alt me-2"></i> 123 Laundry Street, City, Country</p>
                    <p><i class="fas fa-phone-alt me-2"></i> +123 456 7890</p>
                    <p><i class="fas fa-envelope me-2"></i> info@laundryshop.com</p>
                    <p><i class="fas fa-clock me-2"></i> Mon-Sat: 8AM - 8PM</p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> Laundry Shop. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS & Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>