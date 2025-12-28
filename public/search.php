<?php
$page_title = 'Search Results';
require_once '../includes/header.php';

$search_query = isset($_GET['q']) ? sanitize_input($_GET['q']) : '';
$services_results = [];
$articles_results = [];

if (!empty($search_query)) {
    // Search Services
    $stmt_services = $conn->prepare("SELECT id, name, description, price, image_url FROM services WHERE is_active = 1 AND (name LIKE ? OR description LIKE ?)");
    $search_term = "%{$search_query}%";
    $stmt_services->bind_param("ss", $search_term, $search_term);
    $stmt_services->execute();
    $services_results = $stmt_services->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt_services->close();

    // Search Articles
    $stmt_articles = $conn->prepare("SELECT a.id, a.title, a.content, a.published_at, u.full_name as author_name FROM articles a JOIN users u ON a.author_id = u.id WHERE a.title LIKE ? OR a.content LIKE ? ORDER BY a.published_at DESC");
    $stmt_articles->bind_param("ss", $search_term, $search_term);
    $stmt_articles->execute();
    $articles_results = $stmt_articles->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt_articles->close();
}

$total_results = count($services_results) + count($articles_results);
?>

<!-- Compact Search Hero Section -->
<section class="wellness-search-hero">
    <div class="container">
        <div class="search-hero-wrapper animate-on-load">
            <?php if (!empty($search_query)): ?>
                <div class="search-query-info">
                    <h1 class="search-main-title">Search Results</h1>
                    <div class="search-query-badge">
                        <span class="query-text">"<?php echo htmlspecialchars($search_query); ?>"</span>
                        <span class="results-count"><?php echo $total_results; ?> found</span>
                    </div>
                </div>
            <?php else: ?>
                <h1 class="search-main-title">Search GreenLife Wellness</h1>
                <p class="search-subtitle">Find services, articles, and wellness tips</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Search Results Content -->
<section class="wellness-search-content">
    <div class="container">
        <?php if (empty($search_query)): ?>
            <!-- Empty Search State -->
            <div class="search-empty-wrapper animate-on-load">
                <div class="empty-icon">🔍</div>
                <h3>Start Your Wellness Search</h3>
                <p>Enter a search term to find services, articles, and wellness tips.</p>
                <div class="popular-searches">
                    <span class="popular-label">Popular:</span>
                    <div class="search-tags">
                        <a href="<?php echo base_url('public/search.php?q=massage'); ?>" class="search-tag">Massage</a>
                        <a href="<?php echo base_url('public/search.php?q=yoga'); ?>" class="search-tag">Yoga</a>
                        <a href="<?php echo base_url('public/search.php?q=meditation'); ?>" class="search-tag">Meditation</a>
                        <a href="<?php echo base_url('public/search.php?q=wellness'); ?>" class="search-tag">Wellness</a>
                    </div>
                </div>
            </div>
        <?php elseif (empty($services_results) && empty($articles_results)): ?>
            <!-- No Results State -->
            <div class="search-no-results animate-on-load">
                <div class="no-results-icon">😔</div>
                <h3>No Results Found</h3>
                <p>We couldn't find anything matching "<strong><?php echo htmlspecialchars($search_query); ?></strong>"</p>
                <div class="search-tips">
                    <span class="tips-label">Try:</span>
                    <ul class="tips-list">
                        <li>Different keywords</li>
                        <li>More general terms</li>
                        <li>Check spelling</li>
                    </ul>
                </div>
                <div class="alternative-links">
                    <a href="<?php echo base_url('public/services.php'); ?>" class="alt-link">Browse Services</a>
                    <a href="<?php echo base_url('public/articles.php'); ?>" class="alt-link">Read Articles</a>
                </div>
            </div>
        <?php else: ?>
            <!-- Results Display -->
            <div class="search-results-wrapper">
                <!-- Services Results -->
                <?php if (!empty($services_results)): ?>
                    <div class="results-category animate-on-load">
                        <div class="category-header">
                            <h2 class="category-title">
                                <i class="fas fa-spa"></i>
                                Services
                            </h2>
                            <span class="category-count"><?php echo count($services_results); ?></span>
                        </div>
                        
                        <div class="results-grid">
                            <?php foreach($services_results as $index => $service): ?>
                                <div class="result-item service-item animate-on-load" style="animation-delay: <?php echo ($index * 0.1); ?>s;">
                                    <div class="item-image">
                                        <img src="<?php echo asset_path('images/' . htmlspecialchars($service['image_url'])); ?>" 
                                             alt="<?php echo htmlspecialchars($service['name']); ?>" 
                                             class="result-img">
                                        <div class="item-badge">Service</div>
                                    </div>
                                    <div class="item-content">
                                        <h3 class="item-title"><?php echo htmlspecialchars($service['name']); ?></h3>
                                        <p class="item-description"><?php echo htmlspecialchars(substr($service['description'], 0, 80)) . '...'; ?></p>
                                        <div class="item-footer">
                                            <span class="item-price">LKR <?php echo number_format($service['price'], 0); ?></span>
                                            <a href="<?php echo base_url('client/book_appointment.php?service_id=' . $service['id']); ?>" class="item-action">
                                                Book Now
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Articles Results -->
                <?php if (!empty($articles_results)): ?>
                    <div class="results-category animate-on-load">
                        <div class="category-header">
                            <h2 class="category-title">
                                <i class="fas fa-newspaper"></i>
                                Articles
                            </h2>
                            <span class="category-count"><?php echo count($articles_results); ?></span>
                        </div>
                        
                        <div class="results-grid">
                            <?php foreach($articles_results as $index => $article): ?>
                                <div class="result-item article-item animate-on-load" style="animation-delay: <?php echo ($index * 0.1); ?>s;">
                                    <div class="item-content">
                                        <div class="article-meta">
                                            <span class="item-badge">Article</span>
                                            <span class="article-date"><?php echo date('M j, Y', strtotime($article['published_at'])); ?></span>
                                        </div>
                                        <h3 class="item-title">
                                            <a href="article_detail.php?id=<?php echo $article['id']; ?>">
                                                <?php echo htmlspecialchars($article['title']); ?>
                                            </a>
                                        </h3>
                                        <p class="item-description"><?php echo htmlspecialchars(substr($article['content'], 0, 100)) . '...'; ?></p>
                                        <div class="item-footer">
                                            <div class="author-info">
                                                <span class="author-avatar"><?php echo strtoupper(substr($article['author_name'], 0, 1)); ?></span>
                                                <span class="author-name"><?php echo htmlspecialchars($article['author_name']); ?></span>
                                            </div>
                                            <a href="article_detail.php?id=<?php echo $article['id']; ?>" class="item-action">
                                                Read More
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
// Search Results JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -30px 0px'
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
});
</script>

<?php include_once '../includes/footer.php'; ?>
