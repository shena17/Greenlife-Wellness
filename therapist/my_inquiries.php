<?php
$page_title = 'My Inquiries';
require_once '../includes/header.php';

// FR20: Ensure only therapists can access this page
require_role('therapist');

$therapist_id = $_SESSION['user_id'];
$errors = [];
$success_message = '';

// Handle inquiry response submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_response'])) {
    $inquiry_id = intval($_POST['inquiry_id']);
    $response = sanitize_input($_POST['response']);

    if (empty($response)) {
        $errors[] = "Response message cannot be empty.";
    }

    if (empty($errors)) {
        // Verify the inquiry is actually assigned to this therapist before updating
        $verify_stmt = $conn->prepare("SELECT id FROM inquiries WHERE id = ? AND assigned_to_therapist_id = ?");
        $verify_stmt->bind_param("ii", $inquiry_id, $therapist_id);
        $verify_stmt->execute();
        $verify_result = $verify_stmt->get_result();

        if ($verify_result->num_rows == 1) {
            $stmt = $conn->prepare("UPDATE inquiries SET response = ?, status = 'answered' WHERE id = ?");
            $stmt->bind_param("si", $response, $inquiry_id);
            if ($stmt->execute()) {
                $success_message = "Your response has been sent to the client.";
            } else {
                $errors[] = "Failed to submit your response. Please try again.";
            }
            $stmt->close();
        } else {
            $errors[] = "You do not have permission to respond to this inquiry.";
        }
        $verify_stmt->close();
    }
}

// Fetch all inquiries assigned to this therapist
$inquiries_sql = "SELECT i.*, u.full_name as client_name 
                  FROM inquiries i
                  JOIN users u ON i.client_id = u.id
                  WHERE i.assigned_to_therapist_id = ? 
                  ORDER BY i.status ASC, i.created_at DESC";
$inquiries_stmt = $conn->prepare($inquiries_sql);
$inquiries_stmt->bind_param("i", $therapist_id);
$inquiries_stmt->execute();
$inquiries_result = $inquiries_stmt->get_result();
?>

<!-- Therapist Inquiries Container -->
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
                <li><a href="<?php echo base_url('therapist/my_schedule.php'); ?>" class="therapist-nav-link">
                    <i class="fas fa-calendar-alt"></i>
                    <span>My Schedule</span>
                </a></li>
                <li><a href="<?php echo base_url('therapist/my_inquiries.php'); ?>" class="therapist-nav-link active">
                    <i class="fas fa-envelope"></i>
                    <span>My Inquiries</span>
                </a></li>
            </ul>
        </nav>

        <!-- Main Inquiries Content -->
        <div class="therapist-main-workspace">
            <!-- Header -->
            <div class="therapist-workspace-header">
                <div class="therapist-header-content">
                    <h1 class="therapist-welcome-title">Client Inquiries</h1>
                    <p class="therapist-welcome-subtitle">Respond to questions and provide guidance to your clients</p>
                    <div class="therapist-inquiries-stats">
                        <div class="inquiry-stat">
                            <i class="fas fa-envelope"></i>
                            <span><?php echo $inquiries_result->num_rows; ?> Total Inquiries</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="therapist-workspace-content">
                <!-- Messages -->
                <?php if ($success_message): ?>
                    <div class="therapist-message therapist-success">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo $success_message; ?></span>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($errors)): ?>
                    <div class="therapist-message therapist-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <div class="therapist-error-list">
                            <?php foreach ($errors as $error): ?>
                                <p><?php echo $error; ?></p>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Inquiries Section -->
                <div class="therapist-inquiries-section">
                    <?php if ($inquiries_result->num_rows > 0): ?>
                        <div class="therapist-inquiries-grid">
                            <?php 
                            $inquiries_result->data_seek(0); // Reset pointer
                            while($inquiry = $inquiries_result->fetch_assoc()): 
                            ?>
                                <div class="therapist-inquiry-card <?php echo $inquiry['status']; ?>">
                                    <div class="inquiry-card-header">
                                        <div class="inquiry-card-info">
                                            <h4 class="inquiry-card-subject"><?php echo htmlspecialchars($inquiry['subject']); ?></h4>
                                            <div class="inquiry-card-meta">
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
                                        <div class="inquiry-question">
                                            <h5>Client's Question:</h5>
                                            <p><?php echo nl2br(htmlspecialchars($inquiry['message'])); ?></p>
                                        </div>
                                        
                                        <?php if ($inquiry['status'] == 'submitted'): ?>
                                            <form action="" method="POST" class="therapist-response-form">
                                                <input type="hidden" name="inquiry_id" value="<?php echo $inquiry['id']; ?>">
                                                <div class="therapist-form-field">
                                                    <label for="response_<?php echo $inquiry['id']; ?>" class="therapist-form-label">
                                                        <i class="fas fa-reply"></i>
                                                        Your Response
                                                    </label>
                                                    <textarea name="response" id="response_<?php echo $inquiry['id']; ?>" 
                                                              class="therapist-form-textarea" rows="4" 
                                                              placeholder="Provide a helpful and professional response..." required></textarea>
                                                </div>
                                                <div class="therapist-form-actions">
                                                    <button type="submit" name="submit_response" class="therapist-submit-btn">
                                                        <i class="fas fa-paper-plane"></i>
                                                        Send Response
                                                    </button>
                                                </div>
                                            </form>
                                        <?php else: ?>
                                            <div class="inquiry-response">
                                                <h5>Your Response:</h5>
                                                <div class="response-content">
                                                    <p><?php echo nl2br(htmlspecialchars($inquiry['response'])); ?></p>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="therapist-empty-state">
                            <div class="empty-state-icon">💬</div>
                            <h4>No Inquiries Assigned</h4>
                            <p>You don't have any client inquiries assigned to you at this time. New inquiries will appear here when they're assigned.</p>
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
