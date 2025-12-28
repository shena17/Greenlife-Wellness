<?php 
$page_title = 'Welcome';
include_once '../includes/header.php';

// Fetch 3 featured services
$services_sql = "SELECT id, name, description, price, image_url FROM services WHERE is_active = 1 LIMIT 3";
$services_result = $conn->query($services_sql);
?>

<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <div class="hero-text animate-on-load">
                <h1>Your Path to Holistic Wellness Begins Here.</h1>
                <p class="text-secondary">Discover tranquility and balance through our expert-led services. GreenLife is dedicated to nurturing your mind, body, and spirit.</p>
                <div class="hero-actions">
                    <a href="<?php echo base_url('public/services.php'); ?>" class="btn btn--primary">Explore Our Services</a>
                    <a href="<?php echo base_url('public/about.php'); ?>" class="btn btn--secondary">Learn More</a>
                </div>
            </div>
            <div class="hero-image animate-on-load">
                <img src="<?php echo asset_path('images/meditation.png'); ?>" alt="Wellness and relaxation" class="hero-img">
                <div class="hero-image-overlay">
                    <div class="floating-element floating-element--1">🧘‍♀️</div>
                    <div class="floating-element floating-element--2">🌿</div>
                    <div class="floating-element floating-element--3">✨</div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="featured-services-section container">
    <h2 class="page-title animate-on-load">Featured Services</h2>
    <div class="grid-layout">
        <?php if ($services_result->num_rows > 0): ?>
            <?php while($service = $services_result->fetch_assoc()): ?>
                <div class="card animate-on-load">
                    <img src="<?php echo asset_path('images/' . htmlspecialchars($service['image_url'])); ?>" alt="<?php echo htmlspecialchars($service['name']); ?>" class="card__image">
                    <div class="card__content">
                        <h3 class="card__title"><?php echo htmlspecialchars($service['name']); ?></h3>
                        <p class="card__description"><?php echo htmlspecialchars(substr($service['description'], 0, 100)) . '...'; ?></p>
                        <p class="card__meta">LKR <?php echo number_format($service['price'], 2); ?></p>
                        <a href="<?php echo base_url('client/book_appointment.php?service_id=' . $service['id']); ?>" class="btn btn--secondary" style="margin-top: auto;">Book Now</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No featured services available at the moment. Please check back later.</p>
        <?php endif; ?>
    </div>
</section>

<?php include_once '../includes/footer.php'; ?>