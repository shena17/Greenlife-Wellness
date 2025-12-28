<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Get the article ID from the URL, ensure it's an integer
$article_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($article_id <= 0) {
    redirect(base_url('public/articles.php'));
}

// Fetch the specific article data with author information
$sql = "SELECT a.title, a.content, a.published_at, u.full_name as author_name 
        FROM articles a 
        JOIN users u ON a.author_id = u.id 
        WHERE a.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $article_id);
$stmt->execute();
$result = $stmt->get_result();
$article = $result->fetch_assoc();
$stmt->close();

// Fetch related articles (same author or recent)
$related_sql = "SELECT a.id, a.title, a.published_at, u.full_name as author_name 
                FROM articles a 
                JOIN users u ON a.author_id = u.id 
                WHERE a.id != ? 
                ORDER BY a.published_at DESC 
                LIMIT 3";
$related_stmt = $conn->prepare($related_sql);
$related_stmt->bind_param("i", $article_id);
$related_stmt->execute();
$related_result = $related_stmt->get_result();
$related_articles = [];
while ($row = $related_result->fetch_assoc()) {
    $related_articles[] = $row;
}
$related_stmt->close();

$page_title = isset($article['title']) ? htmlspecialchars($article['title']) : 'Article Not Found';
include_once '../includes/header.php';
?>

<?php if ($article): ?>
<!-- Article Hero Section -->
<section class="article-hero">
    <div class="container">
    
        
        <div class="article-header animate-on-load">
            <div class="article-category">
                <span class="category-badge">Wellness Insight</span>
            </div>
            <h1 class="article-title"><?php echo htmlspecialchars($article['title']); ?></h1>
            <div class="article-meta">
                <div class="author-info">
                    <div class="author-avatar">
                        <span><?php echo strtoupper(substr($article['author_name'], 0, 1)); ?></span>
                    </div>
                    <div class="author-details">
                        <span class="author-name"><?php echo htmlspecialchars($article['author_name']); ?></span>
                        <span class="author-title">Wellness Expert</span>
                    </div>
                </div>
                <div class="article-stats">
                    <div class="stat-item">
                        <i class="fas fa-calendar"></i>
                        <span><?php echo date('M j, Y', strtotime($article['published_at'])); ?></span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-clock"></i>
                        <span><?php echo ceil(str_word_count($article['content']) / 200); ?> min read</span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-eye"></i>
                        <span>1.2k views</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Article Content Section -->
<section class="article-content-section">
    <div class="container">
        <div class="article-layout">
            <!-- Main Content -->
            <article class="article-main animate-on-load">
                <div class="content-wrapper">
                    <!-- Article Introduction -->
                    <div class="article-intro">
                        <div class="intro-decoration">
                            <div class="decoration-line"></div>
                            <div class="decoration-dot"></div>
                            <div class="decoration-line"></div>
                        </div>
                        <p class="intro-text">
                            <?php echo htmlspecialchars(substr($article['content'], 0, 200)) . '...'; ?>
                        </p>
                    </div>

                    <!-- Main Article Content -->
                    <div class="article-body">
                        <?php 
                        // Split content into paragraphs and format
                        $paragraphs = explode("\n\n", $article['content']);
                        $paragraph_count = 0;
                        
                        foreach ($paragraphs as $paragraph) {
                            if (trim($paragraph)) {
                                $paragraph_count++;
                                echo '<p class="content-paragraph">';
                                
                                // Add drop cap to first paragraph
                                if ($paragraph_count === 1) {
                                    $first_char = substr(trim($paragraph), 0, 1);
                                    $rest_of_paragraph = substr(trim($paragraph), 1);
                                    echo '<span class="drop-cap">' . htmlspecialchars($first_char) . '</span>';
                                    echo htmlspecialchars($rest_of_paragraph);
                                } else {
                                    echo htmlspecialchars(trim($paragraph));
                                }
                                
                                echo '</p>';
                                
                                // Add quote break after every 3rd paragraph
                                if ($paragraph_count % 3 === 0 && $paragraph_count < count($paragraphs) - 1) {
                                    echo '<div class="content-break">
                                            <div class="break-quote">
                                                <i class="fas fa-quote-left"></i>
                                                <span>Wellness is a journey, not a destination.</span>
                                            </div>
                                          </div>';
                                }
                            }
                        }
                        ?>
                    </div>

                    <!-- Article Footer -->
                    <div class="article-footer">
                        <div class="article-tags">
                            <span class="tag">Wellness</span>
                            <span class="tag">Mindfulness</span>
                            <span class="tag">Health</span>
                        </div>
                        
                        <div class="article-share">
                            <span class="share-label">Share this article:</span>
                            <div class="share-buttons">
                                <a href="#" class="share-btn facebook" aria-label="Share on Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="share-btn twitter" aria-label="Share on Twitter">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="share-btn linkedin" aria-label="Share on LinkedIn">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a href="#" class="share-btn copy" aria-label="Copy link">
                                    <i class="fas fa-link"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Sidebar -->
            <aside class="article-sidebar animate-on-load">
                <!-- Author Card -->
                <div class="sidebar-card author-card">
                    <div class="author-card-avatar">
                        <span><?php echo strtoupper(substr($article['author_name'], 0, 1)); ?></span>
                    </div>
                    <h4 class="author-card-name"><?php echo htmlspecialchars($article['author_name']); ?></h4>
                    <p class="author-card-bio">Wellness expert dedicated to helping you achieve balance and mindful living through evidence-based practices.</p>
                    <div class="author-card-stats">
                        <div class="stat">
                            <span class="stat-number">25+</span>
                            <span class="stat-label">Articles</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">5k+</span>
                            <span class="stat-label">Readers</span>
                        </div>
                    </div>
                </div>

              

                <!-- Newsletter Signup -->
                <div class="sidebar-card newsletter-card">
                    <div class="newsletter-icon">📧</div>
                    <h4 class="card-title">Stay Updated</h4>
                    <p class="newsletter-text">Get weekly wellness insights delivered to your inbox.</p>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Your email address" class="newsletter-input">
                        <button type="submit" class="newsletter-btn">Subscribe</button>
                    </form>
                </div>
            </aside>
        </div>
    </div>
</section>

<!-- Related Articles Section -->
<?php if (!empty($related_articles)): ?>
<section class="related-articles-section">
    <div class="container">
        <div class="section-header animate-on-load">
            <h3>Continue Reading</h3>
            <p>Explore more wellness insights from our expert contributors</p>
        </div>
        
        <div class="related-articles-grid">
            <?php foreach ($related_articles as $related): ?>
                <article class="related-article animate-on-load">
                    <div class="related-content">
                        <h4 class="related-title">
                            <a href="article_detail.php?id=<?php echo $related['id']; ?>">
                                <?php echo htmlspecialchars($related['title']); ?>
                            </a>
                        </h4>
                        <div class="related-meta">
                            <span class="related-author"><?php echo htmlspecialchars($related['author_name']); ?></span>
                            <span class="related-date"><?php echo date('M j, Y', strtotime($related['published_at'])); ?></span>
                        </div>
                    </div>
                    <div class="related-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Navigation Section -->
<section class="article-navigation">
    <div class="container">
        <div class="nav-content animate-on-load">
            <a href="<?php echo base_url('public/articles.php'); ?>" class="back-to-articles">
                <i class="fas fa-arrow-left"></i>
                <span>Back to All Articles</span>
            </a>
            <div class="reading-progress">
                <div class="progress-bar" id="reading-progress"></div>
            </div>
        </div>
    </div>
</section>

<?php else: ?>
<!-- Article Not Found -->
<section class="article-not-found">
    <div class="container">
        <div class="not-found-content animate-on-load">
            <div class="not-found-icon">📄</div>
            <h1>Article Not Found</h1>
            <p>Sorry, the article you're looking for doesn't exist or has been moved.</p>
            <div class="not-found-actions">
                <a href="<?php echo base_url('public/articles.php'); ?>" class="btn-primary">
                    <span>Browse Articles</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
                <a href="<?php echo base_url('public/index.php'); ?>" class="btn-secondary">
                    <span>Go Home</span>
                </a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
// Reading progress bar
window.addEventListener('scroll', function() {
    const article = document.querySelector('.article-main');
    if (!article) return;
    
    const articleTop = article.offsetTop;
    const articleHeight = article.offsetHeight;
    const windowHeight = window.innerHeight;
    const scrollTop = window.pageYOffset;
    
    const progress = Math.min(100, Math.max(0, 
        ((scrollTop - articleTop + windowHeight) / articleHeight) * 100
    ));
    
    const progressBar = document.getElementById('reading-progress');
    if (progressBar) {
        progressBar.style.width = progress + '%';
    }
});

// Newsletter form
document.querySelector('.newsletter-form')?.addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Thank you for subscribing to our wellness newsletter!');
    this.reset();
});

// Share functionality
document.querySelectorAll('.share-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        if (this.classList.contains('copy')) {
            navigator.clipboard.writeText(window.location.href);
            alert('Link copied to clipboard!');
        }
    });
});
</script>

<?php include_once '../includes/footer.php'; ?>
