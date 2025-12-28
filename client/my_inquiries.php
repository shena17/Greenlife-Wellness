<?php
$page_title = 'My Inquiries';
require_once '../includes/header.php';

// FR15, FR16: Ensure only clients can access this page
require_role('client');

$client_id = $_SESSION['user_id'];
$errors = [];
$success_message = '';

// Handle new inquiry submission (FR15)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_inquiry'])) {
    $subject = sanitize_input($_POST['subject']);
    $message = sanitize_input($_POST['message']);

    if (empty($subject) || empty($message)) {
        $errors[] = "Subject and message cannot be empty.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO inquiries (client_id, subject, message, status) VALUES (?, ?, ?, 'submitted')");
        $stmt->bind_param("iss", $client_id, $subject, $message);
        if ($stmt->execute()) {
            $success_message = "Your inquiry has been submitted successfully. We will get back to you shortly.";
        } else {
            $errors[] = "Failed to submit your inquiry. Please try again.";
        }
        $stmt->close();
    }
}

// Fetch all inquiries for this client (FR16)
$inquiries_sql = "SELECT i.*, u.full_name as therapist_name 
                  FROM inquiries i 
                  LEFT JOIN users u ON i.assigned_to_therapist_id = u.id
                  WHERE i.client_id = ? 
                  ORDER BY i.created_at DESC";
$inquiries_stmt = $conn->prepare($inquiries_sql);
$inquiries_stmt->bind_param("i", $client_id);
$inquiries_stmt->execute();
$inquiries_result = $inquiries_stmt->get_result();
?>

<!-- Client Inquiries Container -->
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
                <li><a href="<?php echo base_url('client/my_appointments.php'); ?>" class="sidebar-link">
                    <i class="fas fa-calendar-alt"></i>
                    <span>My Appointments</span>
                </a></li>
                <li><a href="<?php echo base_url('client/my_inquiries.php'); ?>" class="sidebar-link active">
                    <i class="fas fa-envelope"></i>
                    <span>My Inquiries</span>
                </a></li>
                <li><a href="<?php echo base_url('client/book_appointment.php'); ?>" class="sidebar-link">
                    <i class="fas fa-plus-circle"></i>
                    <span>Book Appointment</span>
                </a></li>
            </ul>
        </nav>

        <!-- Main Inquiries Content -->
        <div class="dashboard-main-content">
            <!-- Dashboard Header -->
            <div class="dashboard-header">
                <div class="dashboard-header-content">
                    <h1 class="dashboard-welcome-title">My Inquiries</h1>
                    <p class="dashboard-welcome-subtitle">Submit questions and track responses from our wellness experts</p>
                    <div class="dashboard-stats-mini">
                        <div class="stat-mini">
                            <i class="fas fa-envelope"></i>
                            <span><?php echo $inquiries_result->num_rows; ?> Total Inquiries</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Content Area -->
            <div class="dashboard-content-area">
                <!-- New Inquiry Section -->
                <div class="inquiry-form-section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-paper-plane"></i>
                        </div>
                        <h3 class="section-title">Submit New Inquiry</h3>
                    </div>

                    <!-- Messages -->
                    <?php if ($success_message): ?>
                        <div class="dashboard-message success">
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo $success_message; ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($errors)): ?>
                        <div class="dashboard-message error">
                            <i class="fas fa-exclamation-circle"></i>
                            <div class="error-list">
                                <?php foreach ($errors as $error): ?>
                                    <p><?php echo $error; ?></p>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Inquiry Form -->
                    <form action="" method="POST" class="inquiry-form">
                        <div class="form-grid">
                            <div class="form-field full-width">
                                <label for="subject" class="form-label">
                                    <i class="fas fa-tag"></i>
                                    Subject
                                </label>
                                <input type="text" id="subject" name="subject" class="form-input" 
                                       placeholder="What's your question about?" required>
                            </div>
                            
                            <div class="form-field full-width">
                                <label for="message" class="form-label">
                                    <i class="fas fa-comment"></i>
                                    Your Question
                                </label>
                                <textarea id="message" name="message" class="form-textarea" rows="5" 
                                          placeholder="Please describe your question in detail..." required></textarea>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" name="submit_inquiry" class="form-btn form-btn-primary">
                                <i class="fas fa-paper-plane"></i>
                                Submit Inquiry
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Inquiries History Section -->
                <div class="inquiries-history-section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <h3 class="section-title">Your Inquiry History</h3>
                    </div>

                    <?php if ($inquiries_result->num_rows > 0): ?>
                        <div class="inquiries-grid">
                            <?php 
                            $inquiries_result->data_seek(0); // Reset pointer
                            while($inquiry = $inquiries_result->fetch_assoc()): 
                            ?>
                                <div class="inquiry-card">
                                    <div class="inquiry-header">
                                        <h4 class="inquiry-subject"><?php echo htmlspecialchars($inquiry['subject']); ?></h4>
                                        <span class="inquiry-status <?php echo $inquiry['status']; ?>">
                                            <?php echo ucfirst($inquiry['status']); ?>
                                        </span>
                                    </div>
                                    
                                    <div class="inquiry-meta">
                                        <span class="inquiry-date">
                                            <i class="fas fa-calendar"></i>
                                            <?php echo date('M j, Y \a\t g:i A', strtotime($inquiry['created_at'])); ?>
                                        </span>
                                    </div>
                                    
                                    <div class="inquiry-content">
                                        <div class="inquiry-question">
                                            <h5>Your Question:</h5>
                                            <p><?php echo nl2br(htmlspecialchars($inquiry['message'])); ?></p>
                                        </div>
                                        
                                        <?php if ($inquiry['status'] == 'answered' && !empty($inquiry['response'])): ?>
                                            <div class="inquiry-response">
                                                <h5>Response from <?php echo htmlspecialchars($inquiry['therapist_name'] ?? 'Our Team'); ?>:</h5>
                                                <p><?php echo nl2br(htmlspecialchars($inquiry['response'])); ?></p>
                                            </div>
                                        <?php elseif ($inquiry['status'] == 'submitted'): ?>
                                            <div class="inquiry-pending">
                                                <i class="fas fa-clock"></i>
                                                <span>Waiting for response from our team</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-icon">📝</div>
                            <h4>No Inquiries Yet</h4>
                            <p>You haven't submitted any inquiries. Use the form above to ask our wellness experts any questions!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$inquiries_stmt->close();
include_once '../includes/footer.php'; 
?>
