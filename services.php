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
    <title>Our Services - DNA Laundry</title>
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
        
        /* Page Header */
        .page-header {
            background-color: var(--secondary-color);
            padding: 60px 0;
            position: relative;
            text-align: center;
        }
        
        .page-title {
            font-size: 36px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        
        .page-subtitle {
            font-size: 18px;
            color: var(--text-light);
        }
        
        /* Services Section */
        .services-section {
            padding: 80px 0;
        }
        
        .service-item {
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .service-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }
        
        .service-icon {
            width: 70px;
            height: 70px;
            background-color: var(--secondary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        
        .service-icon i {
            font-size: 28px;
            color: var(--primary-color);
        }
        
        .service-title {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--text-dark);
        }
        
        .service-desc {
            color: var(--text-light);
            margin-bottom: 20px;
        }
        
        .service-feature {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .service-feature i {
            color: var(--primary-color);
            margin-right: 10px;
        }
        
        .service-price {
            font-size: 22px;
            font-weight: 700;
            color: var(--primary-color);
            margin: 20px 0;
        }
        
        .service-price span {
            font-size: 14px;
            font-weight: normal;
            color: var(--text-light);
        }
        
        .service-cta {
            background-color: var(--primary-color);
            color: var(--white);
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .service-cta:hover {
            background-color: #1565c0;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .service-tag {
            position: absolute;
            top: 20px;
            right: -30px;
            background-color: #e91e63;
            color: var(--white);
            transform: rotate(45deg);
            padding: 5px 40px;
            font-size: 12px;
            font-weight: 600;
        }
        
        /* Process Section */
        .process-section {
            padding: 80px 0;
            background-color: var(--secondary-color);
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
        
        .process-step {
            text-align: center;
            position: relative;
        }
        
        .process-step:not(:last-child)::after {
            content: "";
            position: absolute;
            top: 40px;
            right: -50%;
            height: 2px;
            width: 100%;
            background-color: var(--primary-color);
            z-index: 0;
        }
        
        .step-number {
            width: 80px;
            height: 80px;
            background-color: var(--primary-color);
            color: var(--white);
            font-size: 28px;
            font-weight: 700;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            position: relative;
            z-index: 1;
        }
        
        .step-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .step-desc {
            color: var(--text-light);
        }
        
        /* FAQ Section */
        .faq-section {
            padding: 80px 0;
        }
        
        .accordion-item {
            border: none;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border-radius: 6px;
            overflow: hidden;
        }
        
        .accordion-button {
            background-color: var(--white);
            color: var(--text-dark);
            font-weight: 600;
            padding: 20px;
            box-shadow: none;
        }
        
        .accordion-button:not(.collapsed) {
            background-color: var(--primary-color);
            color: var(--white);
        }
        
        .accordion-button:focus {
            box-shadow: none;
        }
        
        .accordion-body {
            padding: 20px;
            color: var(--text-light);
        }
        
        /* CTA Section */
        .cta-section {
            padding: 60px 0;
            background-color: var(--primary-color);
            color: var(--white);
            text-align: center;
        }
        
        .cta-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .cta-subtitle {
            font-size: 18px;
            margin-bottom: 30px;
            color: rgba(255, 255, 255, 0.8);
        }
        
        .cta-btn {
            background-color: var(--white);
            color: var(--primary-color);
            border: none;
            padding: 12px 30px;
            border-radius: 4px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .cta-btn:hover {
            background-color: #f0f0f0;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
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
            <a class="navbar-brand" href="index.php">DNA Laundry</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto me-4">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="services.php">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pricing.php">Pricing</a>
                    </li>
                </ul>
                <?php if($loggedIn): ?>
                    <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-1"></i> <?php echo $_SESSION['user_name']; ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="my_orders.php"><i class="fas fa-list me-2"></i> My Orders</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="welcome.php" class="btn btn-get-started">Get Started</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Our Services</h1>
            <p class="page-subtitle">Discover our comprehensive laundry solutions to make your life easier</p>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section" id="services">
        <div class="container">
            <div class="row">
                <!-- Dry Cleaning Service -->
                <div class="col-md-6 mb-4" id="dry-cleaning">
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-tshirt"></i>
                        </div>
                        <h3 class="service-title">Dry Cleaning</h3>
                        <p class="service-desc">Professional dry cleaning service for your delicate garments, formal wear, and special fabrics that require extra care.</p>
                        
                        <div class="service-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Expert stain removal</span>
                        </div>
                        <div class="service-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Gentle on delicate fabrics</span>
                        </div>
                        <div class="service-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Eco-friendly cleaning solutions</span>
                        </div>
                        <div class="service-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Same-day service available</span>
                        </div>
                        
                        <div class="service-price">
                            Starting from Rp 30.000 <span>per kg</span>
                        </div>
                        
                        <a href="order.php?service=dry-cleaning" class="btn service-cta">Choose</a>
                    </div>
                </div>
                
                <!-- Wash & Fold Service -->
                <div class="col-md-6 mb-4" id="wash-fold">
                    <div class="service-item">
                        <div class="service-tag">Most Popular</div>
                        <div class="service-icon">
                            <i class="fas fa-soap"></i>
                        </div>
                        <h3 class="service-title">Wash & Fold</h3>
                        <p class="service-desc">Complete laundry service including washing, drying, and folding for your everyday clothes, bed linens, and towels.</p>
                        
                        <div class="service-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Sorted by color and fabric type</span>
                        </div>
                        <div class="service-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>High-quality detergents</span>
                        </div>
                        <div class="service-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Perfectly folded and packaged</span>
                        </div>
                        <div class="service-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>24-hour turnaround time</span>
                        </div>
                        
                        <div class="service-price">
                            Rp 15.000 <span>per kg</span>
                        </div>
                        
                        <a href="order.php?service=wash-fold" class="btn service-cta">Choose</a>
                    </div>
                </div>
                
                <!-- Ironing Service -->
                <div class="col-md-6 mb-4" id="ironing">
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-iron"></i>
                        </div>
                        <h3 class="service-title">Ironing</h3>
                        <p class="service-desc">Professional ironing service to give your clothes that crisp, wrinkle-free look for a polished appearance.</p>
                        
                        <div class="service-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Careful temperature control</span>
                        </div>
                        <div class="service-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Attention to detail</span>
                        </div>
                        <div class="service-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Hung or folded as preferred</span>
                        </div>
                        <div class="service-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Same-day service available</span>
                        </div>
                        
                        <div class="service-price">
                            Rp 8.000 <span>per kg</span>
                        </div>
                        
                        <a href="order.php?service=ironing" class="btn service-cta">Choose</a>
                    </div>
                </div>
                
                <!-- Stain Removal -->
                <div class="col-md-6 mb-4" id="stain-removal">
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-spray-can"></i>
                        </div>
                        <h3 class="service-title">Stain Removal</h3>
                        <p class="service-desc">Specialized stain removal service for those stubborn stains that regular washing can't remove.</p>
                        
                        <div class="service-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Advanced stain treatments</span>
                        </div>
                        <div class="service-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Safe for most fabrics</span>
                        </div>
                        <div class="service-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Professional-grade products</span>
                        </div>
                        <div class="service-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Satisfaction guaranteed</span>
                        </div>
                        
                        <div class="service-price">
                            Starting from Rp 20.000 <span>per kg</span>
                        </div>
                        
                        <a href="order.php?service=stain-removal" class="btn service-cta">Choose</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="process-section">
        <div class="container">
            <h2 class="section-title">How It Works</h2>
            <p class="section-subtitle">Our simple 4-step process makes laundry day a breeze</p>
            
            <div class="row mt-5">
                <div class="col-md-3 process-step">
                    <div class="step-number">1</div>
                    <h3 class="step-title">Schedule</h3>
                    <p class="step-desc">Book your pickup online or via phone</p>
                </div>
                
                <div class="col-md-3 process-step">
                    <div class="step-number">2</div>
                    <h3 class="step-title">Pickup</h3>
                    <p class="step-desc">We collect your laundry from your doorstep</p>
                </div>
                
                <div class="col-md-3 process-step">
                    <div class="step-number">3</div>
                    <h3 class="step-title">Clean</h3>
                    <p class="step-desc">We clean your clothes with care</p>
                </div>
                
                <div class="col-md-3 process-step">
                    <div class="step-number">4</div>
                    <h3 class="step-title">Deliver</h3>
                    <p class="step-desc">We return your fresh clothes to you</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <p class="section-subtitle">Find answers to common questions about our services</p>
            
            <div class="row mt-5">
                <div class="col-lg-8 mx-auto">
                    <div class="accordion" id="faqAccordion">
                        <!-- FAQ Item 1 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    How long does the service take?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Our standard turnaround time is 24-48 hours, depending on the service. We also offer same-day and express services for an additional fee. You can specify your preferred delivery time when scheduling your pickup.
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 2 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    What areas do you service?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We currently service most areas within the city and surrounding suburbs. You can check if your location is within our service area by entering your zip code on our scheduling page.
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 3 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    What detergents do you use?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We use high-quality, eco-friendly detergents that are effective yet gentle on fabrics and the environment. If you have specific allergies or preferences, we're happy to accommodate special requests.
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 4 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    How do I pay for the service?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We accept various payment methods including credit/debit cards, online bank transfers, and cash on delivery. Regular customers can also set up automatic billing for added convenience.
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
                    <h3 class="footer-title">DNA Laundry</h3>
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
                    <p><i class="fas fa-envelope me-2"></i> info@dnalaundry.com</p>
                    <p><i class="fas fa-clock me-2"></i> Mon-Sat: 8AM - 8PM</p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> DNA Laundry Service. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS & Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>