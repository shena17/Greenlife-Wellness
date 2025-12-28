<?php
$page_title = 'Manage Appointments';
require_once '../includes/header.php';

// FR25: Ensure only admins can access this page
require_role('admin');

$message = '';

// Handle cancellation
if (isset($_GET['action']) && $_GET['action'] == 'cancel' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ? AND status = 'scheduled'");
    $stmt->bind_param("i", $id);
    if($stmt->execute() && $stmt->affected_rows > 0) {
        $message = "success|Appointment cancelled successfully.";
    } else {
        $message = "error|Could not cancel appointment. It may already be cancelled or completed.";
    }
    $stmt->close();
}

// Fetch all appointments with stats
$appointments = $conn->query("
    SELECT a.id, a.appointment_datetime, a.status, a.created_at,
           c.full_name as client_name, c.email as client_email,
           t.full_name as therapist_name, 
           s.name as service_name, s.price
    FROM appointments a
    JOIN users c ON a.client_id = c.id
    JOIN users t ON a.therapist_id = t.id
    JOIN services s ON a.service_id = s.id
    ORDER BY a.appointment_datetime DESC
");

// Get appointment statistics
$total_appointments = $conn->query("SELECT COUNT(*) as count FROM appointments")->fetch_assoc()['count'];
$scheduled_appointments = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE status = 'scheduled'")->fetch_assoc()['count'];
$completed_appointments = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE status = 'completed'")->fetch_assoc()['count'];
$cancelled_appointments = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE status = 'cancelled'")->fetch_assoc()['count'];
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
                <li><a href="<?php echo base_url('admin/manage_appointments.php'); ?>" class="admin-nav-item active">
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
                    <h1 class="admin-page-title">Manage Appointments</h1>
                    <p class="admin-page-subtitle">View and manage all system appointments</p>
                    <div class="admin-header-stats">
                        <div class="header-stat">
                            <i class="fas fa-calendar-check"></i>
                            <span><?php echo $total_appointments; ?> Total Appointments</span>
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

                <!-- Appointment Statistics -->
                <div class="admin-appointment-stats">
                    <div class="appointment-stat-card scheduled">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number"><?php echo $scheduled_appointments; ?></div>
                            <div class="stat-label">Scheduled</div>
                        </div>
                    </div>
                    
                    <div class="appointment-stat-card completed">
                        <div class="stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number"><?php echo $completed_appointments; ?></div>
                            <div class="stat-label">Completed</div>
                        </div>
                    </div>
                    
                    <div class="appointment-stat-card cancelled">
                        <div class="stat-icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number"><?php echo $cancelled_appointments; ?></div>
                            <div class="stat-label">Cancelled</div>
                        </div>
                    </div>
                </div>

                <!-- Appointments Table Section -->
                <div class="admin-appointments-section">
                    <div class="admin-section-header">
                        <h3 class="admin-section-title">
                            <i class="fas fa-list"></i>
                            All Appointments
                        </h3>
                        <span class="admin-section-count"><?php echo $appointments->num_rows; ?> appointments</span>
                    </div>
                    
                    <div class="admin-appointments-table-container">
                        <table class="admin-appointments-table">
                            <thead>
                                <tr>
                                    <th>Date & Time</th>
                                    <th>Client</th>
                                    <th>Therapist</th>
                                    <th>Service</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($appt = $appointments->fetch_assoc()): ?>
                                <tr class="appointment-row">
                                    <td>
                                        <div class="appointment-datetime">
                                            <div class="appointment-date"><?php echo date('M j, Y', strtotime($appt['appointment_datetime'])); ?></div>
                                            <div class="appointment-time"><?php echo date('g:i A', strtotime($appt['appointment_datetime'])); ?></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="appointment-user client">
                                           
                                            <div class="user-details">
                                                <div class="user-name"><?php echo htmlspecialchars($appt['client_name']); ?></div>
                                                <div class="user-email"><?php echo htmlspecialchars($appt['client_email']); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="appointment-user therapist">
                                          
                                            <div class="user-name"><?php echo htmlspecialchars($appt['therapist_name']); ?></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="appointment-service">
                                            <div class="service-name"><?php echo htmlspecialchars($appt['service_name']); ?></div>
                                            <div class="service-price">LKR <?php echo number_format($appt['price'], 0); ?></div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="appointment-status-badge <?php echo $appt['status']; ?>">
                                            <?php echo ucfirst($appt['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="appointment-actions">
                                            <?php if($appt['status'] == 'scheduled'): ?>
                                                <a href="?action=cancel&id=<?php echo $appt['id']; ?>" 
                                                   class="admin-action-btn admin-danger-btn"
                                                   onclick="return confirm('Are you sure you want to cancel this appointment?')">
                                                    <i class="fas fa-times"></i>
                                                    Cancel
                                                </a>
                                            <?php else: ?>
                                                <span class="admin-action-disabled">No actions</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
