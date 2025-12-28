<?php
$page_title = 'Wellness Articles';
include_once '../includes/header.php';

// Fetch all articles with author names
$sql = "SELECT a.id, a.title, a.content, a.published_at, u.full_name as author_name 
        FROM articles a 
        JOIN users u ON a.author_id = u.id 
        ORDER BY a.published_at DESC";
$result = $conn->query($sql);

$all_articles = [];
if ($result && $result->num_rows > 0) {
    while($article = $result->fetch_assoc()) {
        $all_articles[] = $article;
    }
}

// Get featured article (most recent)
$featured_article = !empty($all_articles) ? $all_articles[0] : null;
?>

<!-- Magazine-Style Hero Section -->
<section class="articles-magazine-hero">
    <div class="container">
        <div class="magazine-header">
           
            <h1 class="magazine-title animate-on-load">Mind • Body • Spirit</h1>
            <p class="magazine-subtitle animate-on-load">
                Your daily dose of wellness wisdom from our expert contributors
            </p>
        </div>

        <?php if ($featured_article): ?>
        <div class="featured-story animate-on-load">
            <div class="story-label">Featured Story</div>
            <div class="story-content">
                <div class="story-number">01</div>
                <div class="story-details">
                    <h2 class="story-title"><?php echo htmlspecialchars($featured_article['title']); ?></h2>
                    <p class="story-excerpt"><?php echo htmlspecialchars(substr($featured_article['content'], 0, 180)) . '...'; ?></p>
                    <div class="story-meta">
                        <span class="author">By <?php echo htmlspecialchars($featured_article['author_name']); ?></span>
                        <span class="date"><?php echo date('M j, Y', strtotime($featured_article['published_at'])); ?></span>
                        <span class="read-time">1 min read</span>
                    </div>
                    <a href="article_detail.php?id=<?php echo $featured_article['id']; ?>" class="story-cta">
                        <span>Read Full Story</span>
                        <i class="fas fa-long-arrow-alt-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Articles Masonry Grid -->
<section class="articles-masonry-section">
    <div class="container">
        <div class="section-header animate-on-load section-header-services ">
            <h3>Latest Wellness Insights</h3>
            <div class="header-decoration">
                <span class="deco-line"></span>
                <span class="deco-dot"></span>
                <span class="deco-line"></span>
            </div>
        </div>

        <?php if (!empty($all_articles)): ?>
            <div class="masonry-grid">
                <?php foreach($all_articles as $index => $article): ?>
                    <?php if ($index === 0) continue; // Skip featured article ?>
                    <div class="masonry-item animate-on-load" style="animation-delay: <?php echo ($index * 0.1); ?>s;">
                        <article class="wellness-card">
                            <div class="card-number"><?php echo sprintf('%02d', $index + 1); ?></div>
                            <div class="card-content">
                                <h4 class="card-title">
                                    <a href="article_detail.php?id=<?php echo $article['id']; ?>">
                                        <?php echo htmlspecialchars($article['title']); ?>
                                    </a>
                                </h4>
                                <p class="card-excerpt"><?php echo htmlspecialchars(substr($article['content'], 0, 100)) . '...'; ?></p>
                                <div class="card-footer">
                                    <div class="author-info">
                                        <div class="author-initial"><?php echo strtoupper(substr($article['author_name'], 0, 1)); ?></div>
                                        <div class="author-details">
                                            <span class="author-name"><?php echo htmlspecialchars($article['author_name']); ?></span>
                                            <span class="publish-date"><?php echo date('M j', strtotime($article['published_at'])); ?></span>
                                        </div>
                                    </div>
                                    <a href="article_detail.php?id=<?php echo $article['id']; ?>" class="read-link">
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="card-accent"></div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-wellness-state animate-on-load">
                <div class="empty-illustration">
                    <div class="empty-circle"></div>
                    <div class="empty-text">✨</div>
                </div>
                <h3>Coming Soon</h3>
                <p>We're crafting amazing wellness content just for you. Stay tuned!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Wellness Quote Section -->
<section class="wellness-quote-section">
    <div class="container">
        <div class="quote-content animate-on-load">
            <div class="quote-mark">"</div>
            <blockquote class="wellness-quote">
                Wellness is not a destination, it's a journey of self-discovery and mindful living.
            </blockquote>
            <cite class="quote-author">— GreenLife Wellness Team</cite>
        </div>
    </div>
</section>

<?php include_once '../includes/footer.php'; ?>
