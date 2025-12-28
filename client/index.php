<?php
$page_title = 'Client Dashboard';
require_once '../includes/header.php';

// FR10: Ensure only clients can access this page
require_role('client');

$client_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = sanitize_input($_POST['full_name']);
    $email = sanitize_input($_POST['email']);

    // Basic validation
    if (empty($full_name) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please provide a valid name and email.";
    } else {
        // Check if email is being changed and if it's already in use by another user
        if ($email !== $_SESSION['email']) {
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->bind_param("si", $email, $client_id);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $error_message = "This email address is already in use by another account.";
            }
            $stmt->close();
        }

        if (empty($error_message)) {
            // Update user's information
            $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
            $stmt->bind_param("ssi", $full_name, $email, $client_id);
            if ($stmt->execute()) {
                // Update session variables
                $_SESSION['full_name'] = $full_name;
                $_SESSION['email'] = $email;
                $success_message = "Profile updated successfully!";
            } else {
                $error_message = "Failed to update profile. Please try again.";
            }
            $stmt->close();
        }
    }
}

// Fetch current user data for the form
$stmt = $conn->prepare("SELECT full_name, email, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $client_id);
$stmt->execute();
$result = $stmt->get_result();
$client = $result->fetch_assoc();
$stmt->close();
?>

<!-- Client Dashboard Container -->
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
                <li><a href="<?php echo base_url('client/index.php'); ?>" class="sidebar-link active">
                    <i class="fas fa-user"></i>
                    <span>My Profile</span>
                </a></li>
                <li><a href="<?php echo base_url('client/my_appointments.php'); ?>" class="sidebar-link">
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

        <!-- Main Dashboard Content -->
        <div class="dashboard-main-content">
            <!-- Dashboard Header -->
            <div class="dashboard-header">
                <div class="dashboard-header-content">
                    <h1 class="dashboard-welcome-title">Welcome Back!</h1>
                    <p class="dashboard-welcome-subtitle">Manage your wellness journey and keep your profile updated</p>
                    <div class="dashboard-member-since">
                        <i class="fas fa-calendar"></i>
                        <span>Member since <?php echo date('F Y', strtotime($client['created_at'])); ?></span>
                    </div>
                </div>
            </div>

            <!-- Dashboard Content Area -->
            <div class="dashboard-content-area">
                <!-- Profile Section -->
                <div class="profile-section">
                    <div class="profile-section-header">
                        <div class="profile-section-icon">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <h3 class="profile-section-title">Profile Information</h3>
                    </div>

                    <!-- Messages -->
                    <?php if ($success_message): ?>
                        <div class="dashboard-message success">
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo $success_message; ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($error_message): ?>
                        <div class="dashboard-message error">
                            <i class="fas fa-exclamation-circle"></i>
                            <span><?php echo $error_message; ?></span>
                        </div>
                    <?php endif; ?>

                    <!-- Profile Form -->
                    <form action="" method="POST" class="profile-form">
                        <div class="profile-form-grid">
                            <div class="form-field">
                                <label for="full_name" class="form-label">
                                    <i class="fas fa-user"></i>
                                    Full Name
                                </label>
                                <input type="text" id="full_name" name="full_name" class="form-input" 
                                       value="<?php echo htmlspecialchars($client['full_name']); ?>" required>
                            </div>
                            
                            <div class="form-field">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope"></i>
                                    Email Address
                                </label>
                                <input type="email" id="email" name="email" class="form-input" 
                                       value="<?php echo htmlspecialchars($client['email']); ?>" required>
                            </div>
                            
                            <div class="form-field">
                                <label for="member_since" class="form-label">
                                    <i class="fas fa-calendar"></i>
                                    Member Since
                                </label>
                                <input type="text" id="member_since" class="form-input" 
                                       value="<?php echo date('F j, Y', strtotime($client['created_at'])); ?>" disabled>
                            </div>
                            
                            <div class="form-field">
                                <label for="user_id" class="form-label">
                                    <i class="fas fa-id-card"></i>
                                    User ID
                                </label>
                                <input type="text" id="user_id" class="form-input" 
                                       value="#<?php echo str_pad($client_id, 6, '0', STR_PAD_LEFT); ?>" disabled>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="button" class="form-btn form-btn-secondary" onclick="location.reload()">
                                <i class="fas fa-undo"></i>
                                Reset
                            </button>
                            <button type="submit" name="update_profile" class="form-btn form-btn-primary">
                                <i class="fas fa-save"></i>
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Quick Actions -->
                <div class="quick-actions">
                    <div class="quick-actions-header">
                        <h4>Quick Actions</h4>
                        <p class="text-secondary">Access your most used features</p>
                    </div>
                    <div class="quick-actions-grid">
                        <a href="<?php echo base_url('client/book_appointment.php'); ?>" class="quick-action-btn">
                            <i class="fas fa-plus-circle"></i>
                            <span>Book New Appointment</span>
                        </a>
                        <a href="<?php echo base_url('client/my_appointments.php'); ?>" class="quick-action-btn">
                            <i class="fas fa-calendar-check"></i>
                            <span>View Appointments</span>
                        </a>
                        <a href="<?php echo base_url('client/my_inquiries.php'); ?>" class="quick-action-btn">
                            <i class="fas fa-envelope-open"></i>
                            <span>My Inquiries</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
