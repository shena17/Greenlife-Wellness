<?php
$page_title = 'My Appointments';
require_once '../includes/header.php';

// FR13, FR14: Ensure only clients can access this page
require_role('client');

$client_id = $_SESSION['user_id'];
$message = '';

// Handle appointment cancellation (FR14)
if (isset($_GET['action']) && $_GET['action'] == 'cancel' && isset($_GET['id'])) {
    $appointment_id_to_cancel = intval($_GET['id']);

    // First, verify the appointment belongs to the current user and is 'scheduled'
    $stmt = $conn->prepare("SELECT id, appointment_datetime FROM appointments WHERE id = ? AND client_id = ? AND status = 'scheduled'");
    $stmt->bind_param("ii", $appointment_id_to_cancel, $client_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $appointment = $result->fetch_assoc();
        $appointment_time = strtotime($appointment['appointment_datetime']);
        $cancellation_deadline = time() + (24 * 3600); // 24 hours from now

        // Check if the appointment is more than 24 hours away
        if ($appointment_time > $cancellation_deadline) {
            // Proceed with cancellation
            $update_stmt = $conn->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ?");
            $update_stmt->bind_param("i", $appointment_id_to_cancel);
            if ($update_stmt->execute()) {
                $message = "success|Appointment cancelled successfully.";
            } else {
                $message = "error|Failed to cancel appointment. Please try again.";
            }
            $update_stmt->close();
        } else {
            $message = "error|Appointments can only be cancelled up to 24 hours in advance.";
        }
    } else {
        $message = "error|Invalid appointment or you do not have permission to cancel it.";
    }
    $stmt->close();
}

// Fetch upcoming appointments
$upcoming_sql = "SELECT a.id, a.appointment_datetime, s.name as service_name, s.price, u.full_name as therapist_name, a.status 
                 FROM appointments a 
                 JOIN services s ON a.service_id = s.id 
                 JOIN users u ON a.therapist_id = u.id 
                 WHERE a.client_id = ? AND a.status = 'scheduled' AND a.appointment_datetime >= NOW()
                 ORDER BY a.appointment_datetime ASC";
$upcoming_stmt = $conn->prepare($upcoming_sql);
$upcoming_stmt->bind_param("i", $client_id);
$upcoming_stmt->execute();
$upcoming_result = $upcoming_stmt->get_result();

// Fetch past and cancelled appointments
$history_sql = "SELECT a.id, a.appointment_datetime, s.name as service_name, s.price, u.full_name as therapist_name, a.status 
                FROM appointments a 
                JOIN services s ON a.service_id = s.id 
                JOIN users u ON a.therapist_id = u.id 
                WHERE a.client_id = ? AND (a.status != 'scheduled' OR a.appointment_datetime < NOW())
                ORDER BY a.appointment_datetime DESC";
$history_stmt = $conn->prepare($history_sql);
$history_stmt->bind_param("i", $client_id);
$history_stmt->execute();
$history_result = $history_stmt->get_result();
?>

<!-- Client Appointments Container -->
<div class="client-dashboard-container">
    <div class="dashboard-wrapper">
        <!-- Sidebar Navigation -->
        <nav class="booking-sidebar">
            <div class="sidebar-header">
                <div class="user-info">
                    <div class="user-avatar">
                        <span><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></span>
                    </div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($_SESSION['full_name']); ?></h4>
                        <span>Client Dashboard</span>
                    </div>
                </div>
            </div>
            
            <ul class="sidebar-menu">
                <li><a href="<?php echo base_url('client/index.php'); ?>" class="sidebar-link">
                    <i class="fas fa-user"></i>
                    <span>My Profile</span>
                </a></li>
                <li><a href="<?php echo base_url('client/my_appointments.php'); ?>" class="sidebar-link active">
                    <i class="fas fa-calendar-alt"></i>
                    <span>My Appointments</span>
                </a></li>
                <li><a href="<?php echo base_url('client/my_inquiries.php'); ?>" class="sidebar-link">
                    <i class="fas fa-envelope"></i>
                    <span>My Inquiries</span>
                </a></li>
                <li><a href="<?php echo base_url('client/book_appointment.php'); ?>" class="sidebar-link">
                    <i class="fas fa-plus-circle"></i>
                    <span>Book Appointment</span>
                </a></li>
            </ul>
        </nav>

        <!-- Main Appointments Content -->
        <div class="dashboard-main-content">
            <!-- Dashboard Header -->
            <div class="dashboard-header">
                <div class="dashboard-header-content">
                    <h1 class="dashboard-welcome-title">My Appointments</h1>
                    <p class="dashboard-welcome-subtitle">Manage your wellness sessions and view appointment history</p>
                    <div class="dashboard-stats-mini">
                        <div class="stat-mini">
                            <i class="fas fa-calendar-check"></i>
                            <span><?php echo $upcoming_result->num_rows; ?> Upcoming</span>
                        </div>
                        <div class="stat-mini">
                            <i class="fas fa-history"></i>
                            <span><?php echo $history_result->num_rows; ?> Past</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Content Area -->
            <div class="dashboard-content-area">
                <!-- Message Display -->
                <?php if ($message): ?>
                    <?php 
                    $message_parts = explode('|', $message);
                    $message_type = $message_parts[0];
                    $message_text = $message_parts[1];
                    ?>
                    <div class="dashboard-message <?php echo $message_type; ?>">
                        <i class="fas fa-<?php echo $message_type == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                        <span><?php echo $message_text; ?></span>
                    </div>
                <?php endif; ?>

                <!-- Upcoming Appointments Section -->
                <div class="appointments-section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h3 class="section-title">Upcoming Appointments</h3>
                        <a href="<?php echo base_url('client/book_appointment.php'); ?>" class="section-action">
                            <i class="fas fa-plus"></i>
                            Book New
                        </a>
                    </div>

                    <?php if ($upcoming_result->num_rows > 0): ?>
                        <div class="appointments-grid">
                            <?php 
                            $upcoming_result->data_seek(0); // Reset pointer
                            while ($appointment = $upcoming_result->fetch_assoc()): 
                            ?>
                                <div class="appointment-card upcoming">
                                    <div class="appointment-header">
                                        <div class="appointment-date">
                                            <span class="date-day"><?php echo date('d', strtotime($appointment['appointment_datetime'])); ?></span>
                                            <span class="date-month"><?php echo date('M', strtotime($appointment['appointment_datetime'])); ?></span>
                                        </div>
                                        <div class="appointment-time">
                                            <i class="fas fa-clock"></i>
                                            <span><?php echo date('g:i A', strtotime($appointment['appointment_datetime'])); ?></span>
                                        </div>
                                    </div>
                                    
                                    <div class="appointment-content">
                                        <h4 class="appointment-service"><?php echo htmlspecialchars($appointment['service_name']); ?></h4>
                                        <div class="appointment-details">
                                            <div class="detail-item">
                                                <i class="fas fa-user-md"></i>
                                                <span><?php echo htmlspecialchars($appointment['therapist_name']); ?></span>
                                            </div>
                                            <div class="detail-item">
                                                <i class="fas fa-tag"></i>
                                                <span>LKR <?php echo number_format($appointment['price'], 0); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="appointment-actions">
                                        <a href="?action=cancel&id=<?php echo $appointment['id']; ?>" 
                                           class="action-btn cancel-btn"
                                           onclick="return confirm('Are you sure you want to cancel this appointment?');">
                                            <i class="fas fa-times"></i>
                                            Cancel
                                        </a>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-icon">📅</div>
                            <h4>No Upcoming Appointments</h4>
                            <p>You don't have any scheduled appointments. Book a wellness session to start your journey!</p>
                            <a href="<?php echo base_url('client/book_appointment.php'); ?>" class="empty-action-btn">
                                <i class="fas fa-plus"></i>
                                Book Your First Appointment
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Appointment History Section -->
                <div class="appointments-section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <h3 class="section-title">Appointment History</h3>
                    </div>

                    <?php if ($history_result->num_rows > 0): ?>
                        <div class="appointments-grid">
                            <?php 
                            $history_result->data_seek(0); // Reset pointer
                            while ($appointment = $history_result->fetch_assoc()): 
                            ?>
                                <div class="appointment-card history <?php echo $appointment['status']; ?>">
                                    <div class="appointment-header">
                                        <div class="appointment-date">
                                            <span class="date-day"><?php echo date('d', strtotime($appointment['appointment_datetime'])); ?></span>
                                            <span class="date-month"><?php echo date('M', strtotime($appointment['appointment_datetime'])); ?></span>
                                        </div>
                                        <div class="appointment-status">
                                            <span class="status-badge <?php echo $appointment['status']; ?>">
                                                <?php echo ucfirst($appointment['status']); ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="appointment-content">
                                        <h4 class="appointment-service"><?php echo htmlspecialchars($appointment['service_name']); ?></h4>
                                        <div class="appointment-details">
                                            <div class="detail-item">
                                                <i class="fas fa-user-md"></i>
                                                <span><?php echo htmlspecialchars($appointment['therapist_name']); ?></span>
                                            </div>
                                            <div class="detail-item">
                                                <i class="fas fa-clock"></i>
                                                <span><?php echo date('g:i A', strtotime($appointment['appointment_datetime'])); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-icon">📋</div>
                            <h4>No Past Appointments</h4>
                            <p>Your appointment history will appear here once you've completed some sessions.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$upcoming_stmt->close();
$history_stmt->close();
include_once '../includes/footer.php'; 
?>
