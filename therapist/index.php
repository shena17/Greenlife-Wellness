<?php
$page_title = 'Therapist Dashboard';
require_once '../includes/header.php';

// FR17: Ensure only therapists can access this page
require_role('therapist');

$therapist_id = $_SESSION['user_id'];

// Fetch appointments for today
$today_start = date('Y-m-d 00:00:00');
$today_end = date('Y-m-d 23:59:59');

$sql = "SELECT a.id, a.appointment_datetime, s.name as service_name, u.full_name as client_name 
        FROM appointments a
        JOIN services s ON a.service_id = s.id
        JOIN users u ON a.client_id = u.id
        WHERE a.therapist_id = ? 
        AND a.appointment_datetime BETWEEN ? AND ?
        AND a.status = 'scheduled'
        ORDER BY a.appointment_datetime ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iss", $therapist_id, $today_start, $today_end);
$stmt->execute();
$todays_appointments = $stmt->get_result();
$stmt->close();

// Fetch stats for the dashboard
$pending_inquiries_sql = "SELECT COUNT(id) as count FROM inquiries WHERE assigned_to_therapist_id = ? AND status = 'submitted'";
$pi_stmt = $conn->prepare($pending_inquiries_sql);
$pi_stmt->bind_param("i", $therapist_id);
$pi_stmt->execute();
$pending_inquiries_count = $pi_stmt->get_result()->fetch_assoc()['count'];
$pi_stmt->close();

$upcoming_appointments_sql = "SELECT COUNT(id) as count FROM appointments WHERE therapist_id = ? AND status = 'scheduled' AND appointment_datetime >= NOW()";
$ua_stmt = $conn->prepare($upcoming_appointments_sql);
$ua_stmt->bind_param("i", $therapist_id);
$ua_stmt->execute();
$upcoming_appointments_count = $ua_stmt->get_result()->fetch_assoc()['count'];
$ua_stmt->close();
?>

<!-- Therapist Dashboard Container -->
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
                <li><a href="<?php echo base_url('therapist/index.php'); ?>" class="therapist-nav-link active">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a></li>
                <li><a href="<?php echo base_url('therapist/my_schedule.php'); ?>" class="therapist-nav-link">
                    <i class="fas fa-calendar-alt"></i>
                    <span>My Schedule</span>
                </a></li>
                <li><a href="<?php echo base_url('therapist/my_inquiries.php'); ?>" class="therapist-nav-link">
                    <i class="fas fa-envelope"></i>
                    <span>My Inquiries</span>
                    <?php if ($pending_inquiries_count > 0): ?>
                        <span class="therapist-nav-badge"><?php echo $pending_inquiries_count; ?></span>
                    <?php endif; ?>
                </a></li>
            </ul>
        </nav>

        <!-- Main Dashboard Content -->
        <div class="therapist-main-workspace">
            <!-- Dashboard Header -->
            <div class="therapist-workspace-header">
                <div class="therapist-header-content">
                    <h1 class="therapist-welcome-title">Welcome Back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h1>
                    <p class="therapist-welcome-subtitle">Here's your wellness practice overview for today</p>
                    <div class="therapist-date-display">
                        <i class="fas fa-calendar"></i>
                        <span><?php echo date('l, F j, Y'); ?></span>
                    </div>
                </div>
            </div>

            <!-- Dashboard Content Area -->
            <div class="therapist-workspace-content">
                <!-- Stats Overview -->
                <div class="therapist-stats-section">
                    <h3 class="therapist-section-title">Today's Overview</h3>
                    <div class="therapist-stats-grid">
                        <div class="therapist-stat-card today">
                            <div class="stat-card-icon">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                            <div class="stat-card-content">
                                <div class="stat-card-number"><?php echo $todays_appointments->num_rows; ?></div>
                                <div class="stat-card-label">Appointments Today</div>
                            </div>
                        </div>
                        
                        <div class="therapist-stat-card upcoming">
                            <div class="stat-card-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="stat-card-content">
                                <div class="stat-card-number"><?php echo $upcoming_appointments_count; ?></div>
                                <div class="stat-card-label">Total Upcoming</div>
                            </div>
                        </div>
                        
                        <div class="therapist-stat-card inquiries">
                            <div class="stat-card-icon">
                                <i class="fas fa-envelope-open"></i>
                            </div>
                            <div class="stat-card-content">
                                <div class="stat-card-number"><?php echo $pending_inquiries_count; ?></div>
                                <div class="stat-card-label">Pending Inquiries</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Today's Schedule Section -->
                <div class="therapist-schedule-section">
                    <div class="therapist-section-header">
                        <h3 class="therapist-section-title">Today's Schedule</h3>
                        <a href="<?php echo base_url('therapist/my_schedule.php'); ?>" class="therapist-view-all-link">
                            <span>View All</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <?php if ($todays_appointments->num_rows > 0): ?>
                        <div class="therapist-appointments-list">
                            <?php 
                            $todays_appointments->data_seek(0); // Reset pointer
                            while ($appt = $todays_appointments->fetch_assoc()): 
                            ?>
                                <div class="therapist-appointment-item">
                                    <div class="appointment-time-block">
                                        <span class="appointment-time"><?php echo date('g:i A', strtotime($appt['appointment_datetime'])); ?></span>
                                    </div>
                                    <div class="appointment-details">
                                        <h4 class="appointment-client"><?php echo htmlspecialchars($appt['client_name']); ?></h4>
                                        <p class="appointment-service"><?php echo htmlspecialchars($appt['service_name']); ?></p>
                                    </div>
                                    <div class="appointment-status">
                                        <span class="status-badge scheduled">Scheduled</span>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="therapist-empty-state">
                            <div class="empty-state-icon">📅</div>
                            <h4>No Appointments Today</h4>
                            <p>You have a free day! Enjoy some well-deserved rest or catch up on other tasks.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Quick Actions -->
                <div class="therapist-quick-actions">
                    <h3 class="therapist-section-title">Quick Actions</h3>
                    <div class="therapist-actions-grid">
                        <a href="<?php echo base_url('therapist/my_schedule.php'); ?>" class="therapist-action-card">
                            <div class="action-card-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="action-card-content">
                                <h4>View Full Schedule</h4>
                                <p>See all upcoming appointments</p>
                            </div>
                        </a>
                        
                        <a href="<?php echo base_url('therapist/my_inquiries.php'); ?>" class="therapist-action-card">
                            <div class="action-card-icon">
                                <i class="fas fa-reply"></i>
                            </div>
                            <div class="action-card-content">
                                <h4>Respond to Inquiries</h4>
                                <p>Answer client questions</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
