<?php
$page_title = 'Forgot Password';
require_once '../includes/header.php';

$message = '';
$step = 1; // Step 1: Ask for email. Step 2: Show reset form.

// --- This part simulates checking a reset token from a URL ---
if (isset($_GET['token']) && isset($_GET['email'])) {
    $token = sanitize_input($_GET['token']);
    $email = sanitize_input($_GET['email']);
    // In a real app, you'd verify the token against the database. Here, we just proceed to step 2.
    if ($token === 'mock_reset_token_12345') {
        $step = 2;
    } else {
        $message = "<div class='auth-message auth-error'><i class='fas fa-exclamation-circle'></i><span>Invalid or expired reset token.</span></div>";
    }
}

// --- This part handles form submissions ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Step 1 Submission: User enters their email
    if (isset($_POST['request_reset'])) {
        $email_to_reset = sanitize_input($_POST['email']);
        
        // Check if user exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email_to_reset);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // User exists. Simulate sending an email.
            // In a real app: generate a unique token, store it with an expiry, and email the link.
            $mock_link = "forgot-password.php?token=mock_reset_token_12345&email=" . urlencode($email_to_reset);
            $message = "<div class='auth-message auth-success'><i class='fas fa-check-circle'></i><div>If an account with that email exists, a reset link has been sent. <br><br><strong>For this demo, click here:</strong> <a href='{$mock_link}' class='demo-link'>Reset My Password</a></div></div>";
        } else {
            // Show the same message to prevent email enumeration
             $message = "<div class='auth-message auth-success'><i class='fas fa-check-circle'></i><span>If an account with that email exists, a reset link has been sent.</span></div>";
        }
        $stmt->close();
    }

    // Step 2 Submission: User enters a new password
    if (isset($_POST['update_password'])) {
        $email_to_update = sanitize_input($_POST['email']);
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        if (strlen($new_password) < 8) {
            $message = "<div class='auth-message auth-error'><i class='fas fa-exclamation-circle'></i><span>Password must be at least 8 characters long.</span></div>";
        } elseif ($new_password !== $confirm_password) {
             $message = "<div class='auth-message auth-error'><i class='fas fa-exclamation-circle'></i><span>Passwords do not match.</span></div>";
        } else {
            // Update the password in the database
            $password_hash = password_hash($new_password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE email = ?");
            $stmt->bind_param("ss", $password_hash, $email_to_update);
            if ($stmt->execute()) {
                 $_SESSION['success_message'] = "Your password has been reset successfully. Please log in.";
                 redirect('login.php');
            } else {
                $message = "<div class='auth-message auth-error'><i class='fas fa-exclamation-circle'></i><span>Failed to update password. Please try again.</span></div>";
            }
            $stmt->close();
        }
    }
}
?>

<!-- Authentication Page Layout -->
<div class="greenlife-auth-container">
    <div class="auth-background-pattern"></div>
    
    <div class="auth-content-wrapper">
        <!-- Left Side - Branding -->
        <div class="auth-branding-section">
            <div class="branding-content">
                <div class="brand-logo">
                    <span class="brand-icon">🌿</span>
                    <h2 class="brand-name">GreenLife</h2>
                </div>
                <h3 class="welcome-title">Reset Your Password</h3>
                <p class="welcome-subtitle">Don't worry, it happens to the best of us. Enter your email address and we'll help you reset your password securely.</p>
                
                <div class="auth-features">
                    <div class="feature-item">
                        <i class="fas fa-shield-alt"></i>
                        <span>Secure Process</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-clock"></i>
                        <span>Quick Recovery</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-lock"></i>
                        <span>Protected Account</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Reset Form -->
        <div class="auth-form-section">
            <div class="auth-form-container">
                <?php if ($step == 1): ?>
                    <div class="form-header">
                        <h1 class="form-title">Forgot Password?</h1>
                        <p class="form-subtitle">Enter your email to receive a reset link</p>
                    </div>

                    <?php echo $message; ?>

                    <form action="" method="POST" class="auth-form">
                        <div class="auth-input-group">
                            <label for="email" class="auth-label">Email Address</label>
                            <div class="auth-input-wrapper">
                                <i class="fas fa-envelope input-icon"></i>
                                <input type="email" id="email" name="email" class="auth-input" 
                                       placeholder="Enter your email address" required>
                            </div>
                        </div>

                        <button type="submit" name="request_reset" class="auth-submit-btn">
                            <span>Send Reset Link</span>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>

                <?php elseif ($step == 2): ?>
                    <div class="form-header">
                        <h1 class="form-title">Create New Password</h1>
                        <p class="form-subtitle">Enter a new password for <?php echo htmlspecialchars($email); ?></p>
                    </div>

                    <?php echo $message; ?>

                    <form action="" method="POST" class="auth-form">
                        <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
                        
                        <div class="auth-input-group">
                            <label for="new_password" class="auth-label">New Password</label>
                            <div class="auth-input-wrapper">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" id="new_password" name="new_password" class="auth-input" 
                                       placeholder="Enter new password" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('new_password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="auth-input-group">
                            <label for="confirm_password" class="auth-label">Confirm New Password</label>
                            <div class="auth-input-wrapper">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" id="confirm_password" name="confirm_password" class="auth-input" 
                                       placeholder="Confirm new password" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('confirm_password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" name="update_password" class="auth-submit-btn">
                            <span>Update Password</span>
                            <i class="fas fa-check"></i>
                        </button>
                    </form>
                <?php endif; ?>

                <div class="auth-footer">
                    <p class="auth-switch-text">
                        Remember your password? 
                        <a href="login.php" class="auth-switch-link">Back to login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
