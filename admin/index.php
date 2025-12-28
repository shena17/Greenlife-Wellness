<?php
$page_title = 'Admin Dashboard';
require_once '../includes/header.php';

// FR21: Ensure only admins can access this page
require_role('admin');

// Fetch stats for the dashboard
$total_clients = $conn->query("SELECT COUNT(id) as count FROM users WHERE role = 'client'")->fetch_assoc()['count'];
$total_therapists = $conn->query("SELECT COUNT(id) as count FROM users WHERE role = 'therapist'")->fetch_assoc()['count'];
$total_appointments = $conn->query("SELECT COUNT(id) as count FROM appointments WHERE status = 'scheduled' AND appointment_datetime >= NOW()")->fetch_assoc()['count'];
$pending_inquiries = $conn->query("SELECT COUNT(id) as count FROM inquiries WHERE status = 'submitted'")->fetch_assoc()['count'];

// Fetch recent activity
$recent_appointments = $conn->query("
    SELECT a.id, a.appointment_datetime, u_client.full_name as client_name, s.name as service_name
    FROM appointments a
    JOIN users u_client ON a.client_id = u_client.id
    JOIN services s ON a.service_id = s.id
    ORDER BY a.created_at DESC
    LIMIT 5
");

$recent_inquiries = $conn->query("
    SELECT i.id, i.subject, u_client.full_name as client_name, i.created_at
    FROM inquiries i
    JOIN users u_client ON i.client_id = u_client.id
    WHERE i.status = 'submitted'
    ORDER BY i.created_at DESC
    LIMIT 5
");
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
                <li><a href="<?php echo base_url('admin/index.php'); ?>" class="admin-nav-item active">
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
                <li><a href="<?php echo base_url('admin/manage_inquiries.php'); ?>" class="admin-nav-item">
                    <i class="fas fa-envelope"></i>
                    <span>All Inquiries</span>
                    <?php if ($pending_inquiries > 0): ?>
                        <span class="admin-nav-notification"><?php echo $pending_inquiries; ?></span>
                    <?php endif; ?>
                </a></li>
            </ul>
        </nav>

        <!-- Main Admin Content -->
        <div class="admin-main-content">
            <!-- Admin Header -->
            <div class="admin-content-header">
                <div class="admin-header-info">
                    <h1 class="admin-page-title">Admin Dashboard</h1>
                    <p class="admin-page-subtitle">System overview and management center</p>
                    <div class="admin-header-meta">
                        <i class="fas fa-calendar"></i>
                        <span><?php echo date('l, F j, Y'); ?></span>
                    </div>
                </div>
            </div>

            <!-- Admin Content Area -->
            <div class="admin-content-area">
                <!-- Statistics Overview -->
                <div class="admin-stats-section">
                    <h3 class="admin-section-title">System Overview</h3>
                    <div class="admin-stats-grid">
                        <div class="admin-stat-card clients">
                            <div class="stat-card-header">
                                <div class="stat-card-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="stat-card-trend">
                                    <i class="fas fa-arrow-up"></i>
                                </div>
                            </div>
                            <div class="stat-card-body">
                                <div class="stat-card-number"><?php echo $total_clients; ?></div>
                                <div class="stat-card-label">Total Clients</div>
                            </div>
                        </div>
                        
                        <div class="admin-stat-card therapists">
                            <div class="stat-card-header">
                                <div class="stat-card-icon">
                                    <i class="fas fa-user-md"></i>
                                </div>
                                <div class="stat-card-trend">
                                    <i class="fas fa-arrow-up"></i>
                                </div>
                            </div>
                            <div class="stat-card-body">
                                <div class="stat-card-number"><?php echo $total_therapists; ?></div>
                                <div class="stat-card-label">Total Therapists</div>
                            </div>
                        </div>
                        
                        <div class="admin-stat-card appointments">
                            <div class="stat-card-header">
                                <div class="stat-card-icon">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div class="stat-card-trend">
                                    <i class="fas fa-arrow-up"></i>
                                </div>
                            </div>
                            <div class="stat-card-body">
                                <div class="stat-card-number"><?php echo $total_appointments; ?></div>
                                <div class="stat-card-label">Upcoming Appointments</div>
                            </div>
                        </div>
                        
                        <div class="admin-stat-card inquiries">
                            <div class="stat-card-header">
                                <div class="stat-card-icon">
                                    <i class="fas fa-envelope-open"></i>
                                </div>
                                <div class="stat-card-trend">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                            </div>
                            <div class="stat-card-body">
                                <div class="stat-card-number"><?php echo $pending_inquiries; ?></div>
                                <div class="stat-card-label">Pending Inquiries</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity Section -->
                <div class="admin-activity-section">
                    <div class="admin-activity-grid">
                        <!-- Recent Bookings -->
                        <div class="admin-activity-card">
                            <div class="activity-card-header">
                                <h4 class="activity-card-title">
                                    <i class="fas fa-calendar-plus"></i>
                                    Recent Bookings
                                </h4>
                                <a href="<?php echo base_url('admin/manage_appointments.php'); ?>" class="activity-view-all">
                                    View All
                                </a>
                            </div>
                            <div class="activity-card-content">
                                <?php if ($recent_appointments && $recent_appointments->num_rows > 0): ?>
                                    <div class="admin-activity-list">
                                        <?php while($appt = $recent_appointments->fetch_assoc()): ?>
                                            <div class="admin-activity-item">
                                                <div class="activity-item-icon">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <div class="activity-item-content">
                                                    <h5><?php echo htmlspecialchars($appt['client_name']); ?></h5>
                                                    <p><?php echo htmlspecialchars($appt['service_name']); ?></p>
                                                    <span class="activity-item-date"><?php echo date('M j, g:i A', strtotime($appt['appointment_datetime'])); ?></span>
                                                </div>
                                            </div>
                                        <?php endwhile; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="admin-empty-state">
                                        <i class="fas fa-calendar"></i>
                                        <p>No recent bookings</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Pending Inquiries -->
                        <div class="admin-activity-card">
                            <div class="activity-card-header">
                                <h4 class="activity-card-title">
                                    <i class="fas fa-envelope-open"></i>
                                    Pending Inquiries
                                </h4>
                                <a href="<?php echo base_url('admin/manage_inquiries.php'); ?>" class="activity-view-all">
                                    View All
                                </a>
                            </div>
                            <div class="activity-card-content">
                                <?php if ($recent_inquiries && $recent_inquiries->num_rows > 0): ?>
                                    <div class="admin-activity-list">
                                        <?php while($inq = $recent_inquiries->fetch_assoc()): ?>
                                            <div class="admin-activity-item">
                                                <div class="activity-item-icon">
                                                    <i class="fas fa-question-circle"></i>
                                                </div>
                                                <div class="activity-item-content">
                                                    <h5><?php echo htmlspecialchars($inq['subject']); ?></h5>
                                                    <p>From: <?php echo htmlspecialchars($inq['client_name']); ?></p>
                                                    <span class="activity-item-date"><?php echo date('M j, Y', strtotime($inq['created_at'])); ?></span>
                                                </div>
                                            </div>
                                        <?php endwhile; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="admin-empty-state">
                                        <i class="fas fa-check-circle"></i>
                                        <p>No pending inquiries</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="admin-quick-actions">
                    <h3 class="admin-section-title">Quick Actions</h3>
                    <div class="admin-actions-grid">
                        <a href="<?php echo base_url('admin/manage_users.php'); ?>" class="admin-quick-action-card">
                            <div class="quick-action-icon">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div class="quick-action-content">
                                <h4>Add New User</h4>
                                <p>Create therapist or admin accounts</p>
                            </div>
                        </a>
                        
                        <a href="<?php echo base_url('admin/manage_services.php'); ?>" class="admin-quick-action-card">
                            <div class="quick-action-icon">
                                <i class="fas fa-plus-circle"></i>
                            </div>
                            <div class="quick-action-content">
                                <h4>Add New Service</h4>
                                <p>Create wellness services</p>
                            </div>
                        </a>
                        
                        <a href="<?php echo base_url('admin/manage_articles.php'); ?>" class="admin-quick-action-card">
                            <div class="quick-action-icon">
                                <i class="fas fa-edit"></i>
                            </div>
                            <div class="quick-action-content">
                                <h4>Publish Article</h4>
                                <p>Share wellness content</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
