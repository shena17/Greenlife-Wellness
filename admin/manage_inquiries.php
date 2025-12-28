<?php
$page_title = 'Manage Inquiries';
require_once '../includes/header.php';

// FR26: Ensure only admins can access this page
require_role('admin');

$message = '';

// Handle assignment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_inquiry'])) {
    $inquiry_id = intval($_POST['inquiry_id']);
    $therapist_id = intval($_POST['therapist_id']);

    if ($inquiry_id > 0 && $therapist_id > 0) {
        $stmt = $conn->prepare("UPDATE inquiries SET assigned_to_therapist_id = ? WHERE id = ?");
        $stmt->bind_param("ii", $therapist_id, $inquiry_id);
        if ($stmt->execute()) {
            $message = "success|Inquiry assigned successfully.";
        } else {
            $message = "error|Failed to assign inquiry.";
        }
        $stmt->close();
    } else {
         $message = "error|Invalid inquiry or therapist selected.";
    }
}

// Fetch all inquiries and available therapists
$inquiries = $conn->query("
    SELECT i.*, c.full_name as client_name, c.email as client_email, t.full_name as therapist_name 
    FROM inquiries i
    JOIN users c ON i.client_id = c.id
    LEFT JOIN users t ON i.assigned_to_therapist_id = t.id
    ORDER BY i.status ASC, i.created_at DESC
");
$therapists = $conn->query("SELECT id, full_name FROM users WHERE role = 'therapist' ORDER BY full_name");
$therapist_options = $therapists->fetch_all(MYSQLI_ASSOC);

// Get inquiry statistics
$total_inquiries = $conn->query("SELECT COUNT(*) as count FROM inquiries")->fetch_assoc()['count'];
$pending_inquiries = $conn->query("SELECT COUNT(*) as count FROM inquiries WHERE status = 'submitted'")->fetch_assoc()['count'];
$answered_inquiries = $conn->query("SELECT COUNT(*) as count FROM inquiries WHERE status = 'answered'")->fetch_assoc()['count'];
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
                <li><a href="<?php echo base_url('admin/manage_articles.php'); ?>" class="admin-nav-item">
                    <i class="fas fa-newspaper"></i>
                    <span>Manage Articles</span>
                </a></li>
                <li><a href="<?php echo base_url('admin/manage_appointments.php'); ?>" class="admin-nav-item">
                    <i class="fas fa-calendar-check"></i>
                    <span>All Appointments</span>
                </a></li>
                <li><a href="<?php echo base_url('admin/manage_inquiries.php'); ?>" class="admin-nav-item active">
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
                    <h1 class="admin-page-title">Manage Inquiries</h1>
                    <p class="admin-page-subtitle">Assign and manage client inquiries</p>
                    <div class="admin-header-stats">
                        <div class="header-stat">
                            <i class="fas fa-envelope"></i>
                            <span><?php echo $total_inquiries; ?> Total Inquiries</span>
                        </div>
                    </div>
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

                <!-- Inquiry Statistics -->
                <div class="admin-inquiry-stats">
                    <div class="inquiry-stat-card pending">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number"><?php echo $pending_inquiries; ?></div>
                            <div class="stat-label">Pending</div>
                        </div>
                    </div>
                    
                    <div class="inquiry-stat-card answered">
                        <div class="stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number"><?php echo $answered_inquiries; ?></div>
                            <div class="stat-label">Answered</div>
                        </div>
                    </div>
                </div>

                <!-- Inquiries Section -->
                <div class="admin-inquiries-section">
                    <div class="admin-section-header">
                        <h3 class="admin-section-title">
                            <i class="fas fa-list"></i>
                            All Inquiries
                        </h3>
                        <span class="admin-section-count"><?php echo $inquiries->num_rows; ?> inquiries</span>
                    </div>
                    
                    <div class="admin-inquiries-grid">
                        <?php while($inquiry = $inquiries->fetch_assoc()): ?>
                            <div class="admin-inquiry-card <?php echo $inquiry['status']; ?>">
                                <div class="inquiry-card-header">
                                    <div class="inquiry-card-info">
                                        <h4 class="inquiry-subject"><?php echo htmlspecialchars($inquiry['subject']); ?></h4>
                                        <div class="inquiry-meta">
                                            <span class="inquiry-client">
                                                <i class="fas fa-user"></i>
                                                <?php echo htmlspecialchars($inquiry['client_name']); ?>
                                            </span>
                                            <span class="inquiry-date">
                                                <i class="fas fa-calendar"></i>
                                                <?php echo date('M j, Y', strtotime($inquiry['created_at'])); ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="inquiry-status-badge">
                                        <span class="status-indicator <?php echo $inquiry['status']; ?>">
                                            <?php echo ucfirst($inquiry['status']); ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="inquiry-card-content">
                                    <div class="inquiry-message">
                                        <p><?php echo htmlspecialchars(substr($inquiry['message'], 0, 150)) . '...'; ?></p>
                                    </div>
                                    
                                    <div class="inquiry-assignment">
                                        <?php if($inquiry['status'] == 'answered'): ?>
                                            <div class="assignment-info answered">
                                                <i class="fas fa-check-circle"></i>
                                                <span>Answered by <?php echo htmlspecialchars($inquiry['therapist_name']); ?></span>
                                            </div>
                                        <?php elseif($inquiry['assigned_to_therapist_id']): ?>
                                            <div class="assignment-info assigned">
                                                <i class="fas fa-user-check"></i>
                                                <span>Assigned to <?php echo htmlspecialchars($inquiry['therapist_name']); ?></span>
                                            </div>
                                        <?php else: ?>
                                            <form action="" method="POST" class="assignment-form">
                                                <input type="hidden" name="inquiry_id" value="<?php echo $inquiry['id']; ?>">
                                                
                                                <div class="assignment-controls assignment-div">
                                                    <select name="therapist_id" class="assignment-select admin-form-select" required>
                                                        <option value="">Assign to therapist...</option>
                                                        <?php foreach($therapist_options as $therapist): ?>
                                                            <option value="<?php echo $therapist['id']; ?>">
                                                                <?php echo htmlspecialchars($therapist['full_name']); ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <button type="submit" name="assign_inquiry" class="assignment-btn admin-submit-btn">
                                                        <i class="fas fa-arrow-right"></i>
                                                        Assign
                                                    </button>
                                                </div>
                                            </form>
                                        <?php endif; ?>
                                    </div>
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
