<?php
$page_title = 'Our Services';
include_once '../includes/header.php';

// Fetch all active services
$sql = "SELECT id, name, description, price, image_url FROM services WHERE is_active = 1 ORDER BY name ASC";
$result = $conn->query($sql);

// Convert to array for easier manipulation
$services = [];
if ($result && $result->num_rows > 0) {
    while($service = $result->fetch_assoc()) {
        $services[] = $service;
    }
}

// Get featured service (first one)
$featured_service = !empty($services) ? $services[0] : null;
?>

<!-- Services Hero Section -->
<section class="services-hero">
    <div class="container">
        <div class=" service-hero-content">
             <h1 class="hero-title animate-on-load">Transform Your Well-being</h1>
            <div class="hero-badge animate-on-load">
                <span class="badge-icon">✨</span>
                <span>Premium Wellness Services</span>
            </div>
           
            <p class="hero-subtitle animate-on-load">
                Discover our comprehensive range of holistic treatments designed to nurture your mind, body, and spirit. Each service is carefully crafted to provide you with the ultimate wellness experience.
            </p>
            <div class="hero-stats animate-on-load">
                <div class="stat-item">
                    <span class="stat-number"><?php echo count($services); ?>+</span>
                    <span class="stat-label">Wellness Treatments</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">500+</span>
                    <span class="stat-label">Happy Clients</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">5+</span>
                    <span class="stat-label">Years Experience</span>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-decoration">
        <div class="floating-shape shape-1"></div>
        <div class="floating-shape shape-2"></div>
        <div class="floating-shape shape-3"></div>
    </div>
</section>

<!-- Featured Service Section -->
<?php if ($featured_service): ?>
<section class="featured-service-section">
    <div class="container">
        <div class="featured-service animate-on-load">
            <div class="featured-badge">Most Popular</div>
            <div class="featured-content">
                <div class="featured-image">
                    <img src="<?php echo asset_path('images/' . htmlspecialchars($featured_service['image_url'])); ?>" 
                         alt="<?php echo htmlspecialchars($featured_service['name']); ?>" 
                         class="featured-img">
                    <div class="featured-overlay">
                        <div class="price-tag">
                            <span class="currency">LKR</span>
                            <span class="amount"><?php echo number_format($featured_service['price'], 0); ?></span>
                        </div>
                    </div>
                </div>
                <div class="featured-text">
                    <h2 class="featured-title"><?php echo htmlspecialchars($featured_service['name']); ?></h2>
                    <p class="featured-description"><?php echo htmlspecialchars($featured_service['description']); ?></p>
                    <div class="featured-features">
                        <div class="feature-item">
                            <i class="fas fa-clock"></i>
                            <span>60-90 minutes</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-star"></i>
                            <span>Expert therapists</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-leaf"></i>
                            <span>Natural products</span>
                        </div>
                    </div>
                    <div class="featured-actions">
                        <a href="<?php echo base_url('client/book_appointment.php?service_id=' . $featured_service['id']); ?>" 
                           class="btn-featured-primary">
                            <span>Book Now</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                        <button class="btn-featured-secondary" onclick="scrollToServices()">
                            <span>View All Services</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Services Grid Section -->
<section class="services-grid-section" id="all-services">
    <div class="container">
        <div class="section-header animate-on-load section-header-services">
            <h3>Our Complete Service Menu</h3>
            <div class="header-decoration">
                <span class="deco-line"></span>
                <span class="deco-dot"></span>
                <span class="deco-line"></span>
            </div>
            <p>Choose from our carefully curated selection of wellness treatments</p>
        </div>

        <?php if (!empty($services)): ?>
            <div class="services-grid">
                <?php foreach($services as $index => $service): ?>
                    <div class="service-card animate-on-load" style="animation-delay: <?php echo ($index * 0.1); ?>s;">
                       
                        <div class="card-image-wrapper">
                            <img src="<?php echo asset_path('images/' . htmlspecialchars($service['image_url'])); ?>" 
                                 alt="<?php echo htmlspecialchars($service['name']); ?>" 
                                 class="card-image">
                            <div class="card-overlay">
                                <div class="overlay-content">
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-content">
                            <div class="card-header">
                                <h4 class="card-title"><?php echo htmlspecialchars($service['name']); ?></h4>
                                <div class="price-badge">
                                    <span class="currency">LKR</span>
                                    <span class="amount"><?php echo number_format($service['price'], 0); ?></span>
                                </div>
                            </div>
                            
                            <p class="card-description"><?php echo htmlspecialchars($service['description']); ?></p>
                            
                            <div class="card-features">
                                <div class="feature-item">
                                    <i class="fas fa-clock"></i>
                                    <span>60-90 min</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-users"></i>
                                    <span>Expert care</span>
                                </div>
                            </div>
                            
                            <div class="card-actions">
                               
                                <a href="<?php echo base_url('client/book_appointment.php?service_id=' . $service['id']); ?>" 
                                   class="btn-primary">
                                    <span>Book Now</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-accent"></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state animate-on-load">
                <div class="empty-icon">🌿</div>
                <h3>Services Coming Soon</h3>
                <p>We're preparing amazing wellness experiences for you. Check back soon!</p>
                <a href="<?php echo base_url('public/contact.php'); ?>" class="btn-primary">
                    <span>Contact Us</span>
                    <i class="fas fa-envelope"></i>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Call to Action Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content animate-on-load">
            <div class="cta-text">
                <h3>Ready to Begin Your Wellness Journey?</h3>
                <p>Book your first session today and discover the transformative power of holistic wellness.</p>
            </div>
            <div class="cta-actions">
                <a href="<?php echo base_url('public/contact.php'); ?>" class="btn-cta-primary">
                    <span>Get Started</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
                <a href="<?php echo base_url('public/about.php'); ?>" class="btn-cta-secondary">
                    <span>Learn More</span>
                </a>
            </div>
        </div>
    </div>
</section>

<script>
// Smooth scroll to services section
function scrollToServices() {
    document.getElementById('all-services').scrollIntoView({
        behavior: 'smooth'
    });
}

// Service modal placeholder
function openServiceModal(serviceId) {
    alert('Service details modal would open here for service ID: ' + serviceId);
}

// Intersection Observer for animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
        }
    });
}, observerOptions);

document.querySelectorAll('.animate-on-load').forEach(el => {
    observer.observe(el);
});
</script>

<?php include_once '../includes/footer.php'; ?>
