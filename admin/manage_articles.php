<?php
$page_title = 'Manage Articles';
require_once '../includes/header.php';

// FR24: Ensure only admins can access this page
require_role('admin');

$message = '';
$edit_article = null;

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM articles WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "success|Article deleted successfully.";
    } else {
        $message = "error|Failed to delete article.";
    }
    $stmt->close();
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;
    $title = sanitize_input($_POST['title']);
    $content = sanitize_input($_POST['content']);
    $author_id = $_SESSION['user_id'];
    
    if ($id) { // Update
        $stmt = $conn->prepare("UPDATE articles SET title = ?, content = ? WHERE id = ?");
        $stmt->bind_param("ssi", $title, $content, $id);
        $message = "success|Article updated successfully.";
    } else { // Add
        $stmt = $conn->prepare("INSERT INTO articles (title, content, author_id) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $title, $content, $author_id);
        $message = "success|Article published successfully.";
    }
    $stmt->execute();
    $stmt->close();
}

// Handle Edit request
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $edit_article = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Fetch all articles
$articles = $conn->query("SELECT a.*, u.full_name as author_name FROM articles a JOIN users u ON a.author_id = u.id ORDER BY a.published_at DESC");
?>

<!-- Admin Control Panel Container -->
<div class="admin-control-panel-container">
    <div class="admin-panel-wrapper">
        <!-- Admin Sidebar Navigation -->
        <nav class="admin-control-sidebar">
            <div class="admin-sidebar-header">
                <div class="admin-profile-section">
                    <div class="admin-profile-avatar">
                        <span><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></span>
                    </div>
                    <div class="admin-profile-info">
                        <h4><?php echo htmlspecialchars($_SESSION['full_name']); ?></h4>
                        <span>System Administrator</span>
                    </div>
                </div>
            </div>
            
            <ul class="admin-navigation-menu">
                <li><a href="<?php echo base_url('admin/index.php'); ?>" class="admin-nav-item">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a></li>
                <li><a href="<?php echo base_url('admin/manage_users.php'); ?>" class="admin-nav-item">
                    <i class="fas fa-users"></i>
                    <span>Manage Users</span>
                </a></li>
                <li><a href="<?php echo base_url('admin/manage_services.php'); ?>" class="admin-nav-item">
                    <i class="fas fa-spa"></i>
                    <span>Manage Services</span>
                </a></li>
                <li><a href="<?php echo base_url('admin/manage_articles.php'); ?>" class="admin-nav-item active">
                    <i class="fas fa-newspaper"></i>
                    <span>Manage Articles</span>
                </a></li>
                <li><a href="<?php echo base_url('admin/manage_appointments.php'); ?>" class="admin-nav-item">
                    <i class="fas fa-calendar-check"></i>
                    <span>All Appointments</span>
                </a></li>
                <li><a href="<?php echo base_url('admin/manage_inquiries.php'); ?>" class="admin-nav-item">
                    <i class="fas fa-envelope"></i>
                    <span>All Inquiries</span>
                </a></li>
            </ul>
        </nav>

        <!-- Main Admin Content -->
        <div class="admin-main-content">
            <!-- Admin Header -->
            <div class="admin-content-header">
                <div class="admin-header-info">
                    <h1 class="admin-page-title">Manage Articles</h1>
                    <p class="admin-page-subtitle">Create and manage wellness content</p>
                </div>
            </div>

            <!-- Admin Content Area -->
            <div class="admin-content-area">
                <!-- Messages -->
                <?php if ($message): ?>
                    <?php 
                    $message_parts = explode('|', $message);
                    $message_type = $message_parts[0];
                    $message_text = $message_parts[1];
                    ?>
                    <div class="admin-notification admin-<?php echo $message_type; ?>">
                        <i class="fas fa-<?php echo $message_type == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                        <span><?php echo $message_text; ?></span>
                    </div>
                <?php endif; ?>

                <!-- Article Form Section -->
                <div class="admin-form-section">
                    <div class="admin-form-header">
                        <h3 class="admin-form-title">
                            <i class="fas fa-<?php echo $edit_article ? 'edit' : 'pen'; ?>"></i>
                            <?php echo $edit_article ? 'Edit Article' : 'Publish New Article'; ?>
                        </h3>
                    </div>
                    <form action="" method="POST" class="admin-article-form">
                        <?php if ($edit_article): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_article['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="admin-form-grid">
                            <div class="admin-form-field full-width">
                                <label for="title" class="admin-form-label">
                                    <i class="fas fa-heading"></i>
                                    Article Title
                                </label>
                                <input type="text" name="title" id="title" class="admin-form-input" 
                                       placeholder="Enter article title" 
                                       value="<?php echo htmlspecialchars($edit_article['title'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="admin-form-field full-width">
                                <label for="content" class="admin-form-label">
                                    <i class="fas fa-file-alt"></i>
                                    Article Content
                                </label>
                                <textarea name="content" id="content" class="admin-form-textarea article-content" 
                                          placeholder="Write your article content here..." rows="12" required><?php echo htmlspecialchars($edit_article['content'] ?? ''); ?></textarea>
                                <div class="content-helper">
                                    <small class="helper-text">
                                        <i class="fas fa-info-circle"></i>
                                        Write engaging wellness content to share with your community
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="admin-form-actions">
                            <?php if ($edit_article): ?>
                                <a href="manage_articles.php" class="admin-cancel-btn">
                                    <i class="fas fa-times"></i>
                                    Cancel
                                </a>
                            <?php endif; ?>
                            <button type="submit" class="admin-submit-btn">
                                <i class="fas fa-<?php echo $edit_article ? 'save' : 'paper-plane'; ?>"></i>
                                <?php echo $edit_article ? 'Update Article' : 'Publish Article'; ?>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Articles List Section -->
                <div class="admin-articles-section">
                    <div class="admin-section-header">
                        <h3 class="admin-section-title">
                            <i class="fas fa-newspaper"></i>
                            Published Articles
                        </h3>
                        <span class="admin-section-count"><?php echo $articles->num_rows; ?> articles</span>
                    </div>
                    
                    <div class="admin-articles-grid">
                        <?php while($article = $articles->fetch_assoc()): ?>
                            <div class="admin-article-card">
                                <div class="article-card-header">
                                    <h4 class="article-card-title"><?php echo htmlspecialchars($article['title']); ?></h4>
                                    <div class="article-card-meta">
                                        <span class="article-date">
                                            <i class="fas fa-calendar"></i>
                                            <?php echo date('M j, Y', strtotime($article['published_at'])); ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="article-card-content">
                                    <p class="article-excerpt"><?php echo htmlspecialchars(substr($article['content'], 0, 150)) . '...'; ?></p>
                                    <div class="article-author">
                                        <i class="fas fa-user-edit"></i>
                                        <span>By <?php echo htmlspecialchars($article['author_name']); ?></span>
                                    </div>
                                </div>
                                
                                <div class="article-card-actions">
                                    <a href="?action=edit&id=<?php echo $article['id']; ?>" class="admin-action-btn admin-edit-btn">
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </a>
                                    <a href="?action=delete&id=<?php echo $article['id']; ?>" 
                                       class="admin-action-btn admin-danger-btn"
                                       onclick="return confirm('Are you sure you want to delete this article?')">
                                        <i class="fas fa-trash"></i>
                                        Delete
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
