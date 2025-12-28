<?php
$page_title = 'Login';
// We need to start the session here to access session variables
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// If user is already logged in, redirect them to their dashboard
if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'];
    header("Location: ../{$role}/index.php");
    exit();
}

require_once '../includes/functions.php';
require_once '../includes/db.php';

$error_message = '';
$email = '';

// Check if there's a message from a previous action (e.g., registration, unauthorized access)
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password']; // Don't sanitize password before verification

    if (empty($email) || empty($password)) {
        $error_message = "Both email and password are required.";
    } else {
        // Prepare and execute statement to find user
        $stmt = $conn->prepare("SELECT id, full_name, email, password_hash, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $user['password_hash'])) {
                // Password is correct, start a new session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                // Redirect user to their respective dashboard
                redirect("../{$user['role']}/index.php");
            } else {
                $error_message = "Invalid email or password.";
            }
        } else {
            $error_message = "Invalid email or password.";
        }
        $stmt->close();
    }
}
// We include the header after all the logic to prevent "headers already sent" errors
include_once '../includes/header.php';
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
                <h3 class="welcome-title">Welcome Back</h3>
                <p class="welcome-subtitle">Access your wellness portal to manage appointments, track your progress, and connect with our expert practitioners.</p>
                
                <div class="auth-features">
                    <div class="feature-item">
                        <i class="fas fa-calendar-check feature-icon"></i>
                        <span>Manage Appointments</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-chart-line"></i>
                        <span>Track Progress</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-user-md"></i>
                        <span>Expert Guidance</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="auth-form-section">
            <div class="auth-form-container">
                <div class="form-header">
                    <h1 class="form-title">Sign In</h1>
                    <p class="form-subtitle">Enter your credentials to access your account</p>
                </div>

                <?php if (!empty($error_message)): ?>
                    <div class="auth-message auth-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo $error_message; ?></span>
                    </div>
                <?php endif; ?>
                <?php if (isset($success_message)): ?>
                    <div class="auth-message auth-success">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo $success_message; ?></span>
                    </div>
                <?php endif; ?>

                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="auth-form">
                    <div class="auth-input-group">
                        <label for="email" class="auth-label">Email Address</label>
                        <div class="auth-input-wrapper">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" id="email" name="email" class="auth-input" 
                                   value="<?php echo htmlspecialchars($email); ?>" 
                                   placeholder="Enter your email" required>
                        </div>
                    </div>

                    <div class="auth-input-group">
                        <label for="password" class="auth-label">Password</label>
                        <div class="auth-input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" id="password" name="password" class="auth-input" 
                                   placeholder="Enter your password" required>
                            <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="auth-options">
                        <label class="auth-checkbox">
                            <input type="checkbox" name="remember_me">
                            <span class="checkmark"></span>
                            <span class="checkbox-text">Remember me</span>
                        </label>
                        <a href="forgot-password.php" class="forgot-link">Forgot Password?</a>
                    </div>

                    <button type="submit" class="auth-submit-btn">
                        <span>Sign In</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </form>

                <div class="auth-footer">
                    <p class="auth-switch-text">
                        Don't have an account? 
                        <a href="register.php" class="auth-switch-link">Create one here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
