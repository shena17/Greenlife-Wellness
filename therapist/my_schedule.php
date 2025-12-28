<?php
$page_title = 'My Schedule';
require_once '../includes/header.php';

// Ensure only therapists can access this page
require_role('therapist');

$therapist_id = $_SESSION['user_id'];

// FR17: Fetch all upcoming appointments for this therapist
$sql = "SELECT a.id, a.appointment_datetime, s.name as service_name, s.price, u.full_name as client_name, u.email as client_email
        FROM appointments a
        JOIN services s ON a.service_id = s.id
        JOIN users u ON a.client_id = u.id
        WHERE a.therapist_id = ? 
        AND a.status = 'scheduled'
        AND a.appointment_datetime >= NOW()
        ORDER BY a.appointment_datetime ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $therapist_id);
$stmt->execute();
$appointments = $stmt->get_result();
$stmt->close();
?>

<!-- Therapist Schedule Container -->
<div class="therapist-workspace-container">
    <div class="therapist-workspace-wrapper">
        <!-- Sidebar Navigation -->
        <nav class="therapist-sidebar-nav">
            <div class="therapist-nav-header">
                <div class="therapist-profile-info">
                    <div class="therapist-profile-avatar">
                        <span><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></span>
                    </div>
                    <div class="therapist-profile-details">
                        <h4><?php echo htmlspecialchars($_SESSION['full_name']); ?></h4>
                        <span>Wellness Therapist</span>
                    </div>
                </div>
            </div>
            
            <ul class="therapist-nav-menu">
                <li><a href="<?php echo base_url('therapist/index.php'); ?>" class="therapist-nav-link">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a></li>
                <li><a href="<?php echo base_url('therapist/my_schedule.php'); ?>" class="therapist-nav-link active">
                    <i class="fas fa-calendar-alt"></i>
                    <span>My Schedule</span>
                </a></li>
                <li><a href="<?php echo base_url('therapist/my_inquiries.php'); ?>" class="therapist-nav-link">
                    <i class="fas fa-envelope"></i>
                    <span>My Inquiries</span>
                </a></li>
            </ul>
        </nav>

        <!-- Main Schedule Content -->
        <div class="therapist-main-workspace">
            <!-- Header -->
            <div class="therapist-workspace-header">
                <div class="therapist-header-content">
                    <h1 class="therapist-welcome-title">My Schedule</h1>
                    <p class="therapist-welcome-subtitle">View and manage your upcoming appointments</p>
                    <div class="therapist-schedule-stats">
                        <div class="schedule-stat">
                            <i class="fas fa-calendar-check"></i>
                            <span><?php echo $appointments->num_rows; ?> Upcoming Appointments</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="therapist-workspace-content">
                <!-- Schedule Section -->
                <div class="therapist-schedule-section">
                    <?php if ($appointments->num_rows > 0): ?>
                        <div class="therapist-schedule-grid">
                            <?php 
                            $appointments->data_seek(0); // Reset pointer
                            $current_date = '';
                            while ($appt = $appointments->fetch_assoc()): 
                                $appointment_date = date('Y-m-d', strtotime($appt['appointment_datetime']));
                                
                                // Show date header if it's a new date
                                if ($appointment_date !== $current_date):
                                    $current_date = $appointment_date;
                            ?>
                                    <div class="therapist-date-header">
                                        <h3 class="date-title"><?php echo date('l, F j, Y', strtotime($appt['appointment_datetime'])); ?></h3>
                                        <div class="date-line"></div>
                                    </div>
                            <?php endif; ?>
                            
                                <div class="therapist-schedule-card">
                                    <div class="schedule-card-time">
                                        <div class="time-block">
                                            <span class="time-hour"><?php echo date('g:i', strtotime($appt['appointment_datetime'])); ?></span>
                                            <span class="time-period"><?php echo date('A', strtotime($appt['appointment_datetime'])); ?></span>
                                        </div>
                                    </div>
                                    
                                    <div class="schedule-card-content">
                                        <div class="appointment-main-info">
                                            <h4 class="appointment-service-name"><?php echo htmlspecialchars($appt['service_name']); ?></h4>
                                            <div class="appointment-client-info">
                                                <div class="client-name">
                                                    <i class="fas fa-user"></i>
                                                    <span><?php echo htmlspecialchars($appt['client_name']); ?></span>
                                                </div>
                                                <div class="client-email">
                                                    <i class="fas fa-envelope"></i>
                                                    <span><?php echo htmlspecialchars($appt['client_email']); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="appointment-additional-info">
                                            <div class="appointment-price">
                                                <span class="price-label">Session Fee:</span>
                                                <span class="price-amount">LKR <?php echo number_format($appt['price'], 0); ?></span>
                                            </div>
                                            <div class="appointment-duration">
                                                <i class="fas fa-clock"></i>
                                                <span>60-90 minutes</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="schedule-card-status">
                                        <span class="appointment-status-badge confirmed">Confirmed</span>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="therapist-empty-state">
                            <div class="empty-state-icon">📅</div>
                            <h4>No Upcoming Appointments</h4>
                            <p>Your schedule is clear! New appointments will appear here when clients book sessions with you.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
