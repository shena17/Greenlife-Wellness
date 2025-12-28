<?php
$page_title = 'Register';
require_once '../includes/functions.php';
require_once '../includes/db.php';

$errors = [];
$full_name = $email = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate inputs
    $full_name = sanitize_input($_POST['full_name']);
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    if (empty($full_name)) { $errors[] = "Full name is required."; }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = "Invalid email format."; }
    if (strlen($password) < 8) { $errors[] = "Password must be at least 8 characters long."; }
    if ($password !== $password_confirm) { $errors[] = "Passwords do not match."; }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors[] = "An account with this email address already exists.";
    }
    $stmt->close();

    // If no errors, create user
    if (empty($errors)) {
        // Hash the password
        $password_hash = password_hash($password, PASSWORD_BCRYPT);
        $role = 'client'; // All public registrations are for clients

        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $full_name, $email, $password_hash, $role);

        if ($stmt->execute()) {
            // Success, set a message and redirect to login page
            $_SESSION['success_message'] = "Registration successful! You can now log in.";
            redirect('login.php');
        } else {
            $errors[] = "Registration failed. Please try again later.";
        }
        $stmt->close();
    }
}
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
                <h3 class="welcome-title">Join Our Community</h3>
                <p class="welcome-subtitle">Start your wellness journey with us. Create an account to access personalized services, expert guidance, and holistic healing treatments.</p>
                
                <div class="auth-features">
                    <div class="feature-item">
                        <i class="fas fa-spa"></i>
                        <span>Personalized Services</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-heart"></i>
                        <span>Holistic Healing</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-users"></i>
                        <span>Expert Community</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Register Form -->
        <div class="auth-form-section">
            <div class="auth-form-container">
                <div class="form-header">
                    <h1 class="form-title">Create Account</h1>
                    <p class="form-subtitle">Join our wellness community today</p>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="auth-message auth-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <div class="error-list">
                            <?php foreach ($errors as $error): ?>
                                <p><?php echo $error; ?></p>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="auth-form">
                    <div class="auth-input-group">
                        <label for="full_name" class="auth-label">Full Name</label>
                        <div class="auth-input-wrapper">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" id="full_name" name="full_name" class="auth-input" 
                                   value="<?php echo htmlspecialchars($full_name); ?>" 
                                   placeholder="Enter your full name" required>
                        </div>
                    </div>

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
                                   placeholder="Create a password" required>
                            <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                       
                    </div>

                    <div class="auth-input-group">
                        <label for="password_confirm" class="auth-label">Confirm Password</label>
                        <div class="auth-input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" id="password_confirm" name="password_confirm" class="auth-input" 
                                   placeholder="Confirm your password" required>
                            <button type="button" class="password-toggle" onclick="togglePassword('password_confirm')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="auth-options">
                        <label class="auth-checkbox">
                            <input type="checkbox" required>
                            <span class="checkmark"></span>
                            <span class="checkbox-text">I agree to the <a href="#" class="terms-link">Terms of Service</a> and <a href="#" class="terms-link">Privacy Policy</a></span>
                        </label>
                    </div>

                    <button type="submit" class="auth-submit-btn">
                        <span>Create Account</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </form>

                <div class="auth-footer">
                    <p class="auth-switch-text">
                        Already have an account? 
                        <a href="login.php" class="auth-switch-link">Sign in here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
