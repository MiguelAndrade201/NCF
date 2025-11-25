<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>National Carpet Fitters | Professional Carpet Installation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container header-container">
            <div class="logo">
                <i class="fas fa-rug logo-icon"></i>
                <h1>National Carpet Fitters</h1>
            </div>
            <button class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </button>
            <nav>
                <ul>
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="quote.php" class="btn">Get Quote</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-content">
            <h2>Professional Carpet Fitting Services Nationwide</h2>
            <p>Transform your space with our expert carpet installation. Quality service, competitive prices, and satisfaction guaranteed.</p>
            <div class="cta-buttons">
                <a href="contact.php" class="btn">Get Free Quote</a>
                <a href="gallery.php" class="btn btn-secondary">View Our Work</a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services">
        <div class="container">
            <div class="section-title">
                <h2>Our Services</h2>
                <p>We offer a comprehensive range of carpet fitting services for residential and commercial properties.</p>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <div class="service-content">
                        <h3>Residential Carpet Fitting</h3>
                        <p>Professional installation for homes, apartments, and residential properties with precision and care.</p>
                        <a href="services.php#residential" class="btn btn-outline" style="margin-top: 15px;">Learn More</a>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="service-content">
                        <h3>Commercial Carpet Fitting</h3>
                        <p>Durable and professional carpet installation for offices, retail spaces, and commercial buildings.</p>
                        <a href="services.php#commercial" class="btn btn-outline" style="margin-top: 15px;">Learn More</a>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <div class="service-content">
                        <h3>Carpet Repair & Restoration</h3>
                        <p>Expert repair services to extend the life of your carpets and restore them to their former glory.</p>
                        <a href="services.php#repair" class="btn btn-outline" style="margin-top: 15px;">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="why-choose-us">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose National Carpet Fitters</h2>
                <p>We're committed to delivering exceptional service and quality craftsmanship.</p>
            </div>
            <div class="features">
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3>Quality Craftsmanship</h3>
                    <p>Our experienced fitters ensure perfect installation every time.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Quick Service</h3>
                    <p>We work efficiently to minimize disruption to your home or business.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-pound-sign"></i>
                    </div>
                    <h3>Competitive Pricing</h3>
                    <p>High-quality service at prices that won't break the bank.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-thumbs-up"></i>
                    </div>
                    <h3>Satisfaction Guaranteed</h3>
                    <p>We stand behind our work with a comprehensive satisfaction guarantee.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <div class="section-title">
                <h2>What Our Customers Say</h2>
                <p>Don't just take our word for it - hear from our satisfied customers.</p>
            </div>
            <div class="testimonial-slider">
                <div class="testimonial">
                    <p class="testimonial-text">"National Carpet Fitters did an amazing job with our new office carpets. The team was professional, efficient, and the results are fantastic. Highly recommended!"</p>
                    <p class="testimonial-author">- Sarah Johnson, Office Manager</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Ready to Transform Your Space?</h2>
            <p>Contact us today for a free, no-obligation quote on your carpet fitting project.</p>
            <a href="contact.php" class="btn">Get Your Free Quote</a>
        </div>
    </section>

    <!-- Footer -->
    <?php include('footer.html'); ?>




    <script>
        // Mobile menu toggle
        document.querySelector('.mobile-menu-btn').addEventListener('click', function() {
            document.querySelector('nav').classList.toggle('active');
        });
    </script>

</body>
</html>