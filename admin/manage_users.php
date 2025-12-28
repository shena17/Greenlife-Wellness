<?php
$page_title = 'Manage Users';
require_once '../includes/header.php';

// FR22: Ensure only admins can access this page
require_role('admin');

$message = '';

// Handle deactivation
if (isset($_GET['action']) && $_GET['action'] == 'deactivate' && isset($_GET['id'])) {
    $user_id_to_deactivate = intval($_GET['id']);
    if ($user_id_to_deactivate !== 1) {
        $message = "success|User ID {$user_id_to_deactivate} would be deactivated here.";
    } else {
        $message = "error|Cannot deactivate the primary admin account.";
    }
}

// Handle new user creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $full_name = sanitize_input($_POST['full_name']);
    $email = sanitize_input($_POST['email']);
    $role = sanitize_input($_POST['role']);
    $password = $_POST['password'];
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    
    $stmt = $conn->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $full_name, $email, $password_hash, $role);
    if ($stmt->execute()) {
        $message = "success|User '{$full_name}' created successfully.";
    } else {
        $message = "error|Failed to create user. Email may already exist.";
    }
    $stmt->close();
}

// Fetch users
$therapists = $conn->query("SELECT id, full_name, email, created_at FROM users WHERE role = 'therapist' ORDER BY full_name");
$admins = $conn->query("SELECT id, full_name, email, created_at FROM users WHERE role = 'admin' ORDER BY full_name");
$clients = $conn->query("SELECT id, full_name, email, created_at FROM users WHERE role = 'client' ORDER BY full_name");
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
                <li><a href="<?php echo base_url('admin/manage_users.php'); ?>" class="admin-nav-item active">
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
                <li><a href="<?php echo base_url('admin/manage_appointments.php'); ?>" class="admin-nav-item">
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
                    <h1 class="admin-page-title">Manage Users</h1>
                    <p class="admin-page-subtitle">Create and manage system users</p>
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

                <!-- Add User Section -->
                <div class="admin-form-section">
                    <div class="admin-form-header">
                        <h3 class="admin-form-title">
                            <i class="fas fa-user-plus"></i>
                            Add New User
                        </h3>
                    </div>
                    <form action="" method="POST" class="admin-user-form">
                        <div class="admin-form-grid">
                            <div class="admin-form-field">
                                <label for="full_name" class="admin-form-label">
                                    <i class="fas fa-user"></i>
                                    Full Name
                                </label>
                                <input type="text" name="full_name" id="full_name" class="admin-form-input" 
                                       placeholder="Enter full name" required>
                            </div>
                            
                            <div class="admin-form-field">
                                <label for="email" class="admin-form-label">
                                    <i class="fas fa-envelope"></i>
                                    Email Address
                                </label>
                                <input type="email" name="email" id="email" class="admin-form-input" 
                                       placeholder="Enter email address" required>
                            </div>
                            
                            <div class="admin-form-field">
                                <label for="password" class="admin-form-label">
                                    <i class="fas fa-lock"></i>
                                    Temporary Password
                                </label>
                                <input type="password" name="password" id="password" class="admin-form-input" 
                                       placeholder="Create temporary password" required>
                            </div>
                            
                            <div class="admin-form-field">
                                <label for="role" class="admin-form-label">
                                    <i class="fas fa-user-tag"></i>
                                    User Role
                                </label>
                                <select name="role" id="role" class="admin-form-select" required>
                                    <option value="therapist">Therapist</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="admin-form-actions">
                            <button type="submit" name="add_user" class="admin-submit-btn">
                                <i class="fas fa-plus"></i>
                                Add User
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Users Tables Section -->
                <div class="admin-tables-section">
                    <!-- Therapists Table -->
                    <div class="admin-table-container">
                        <div class="admin-table-header">
                            <h3 class="admin-table-title">
                                <i class="fas fa-user-md"></i>
                                Therapists
                            </h3>
                            <span class="admin-table-count"><?php echo $therapists->num_rows; ?> users</span>
                        </div>
                        <div class="admin-table-wrapper">
                            <table class="admin-data-table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Joined</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($user = $therapists->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <div class="admin-user-info">
                                                <div class="user-avatar">
                                                    <span><?php echo strtoupper(substr($user['full_name'], 0, 1)); ?></span>
                                                </div>
                                                <span><?php echo htmlspecialchars($user['full_name']); ?></span>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <a href="?action=deactivate&id=<?php echo $user['id']; ?>" 
                                               class="admin-action-btn admin-danger-btn"
                                               onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-user-times"></i>
                                                Deactivate
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Administrators Table -->
                    <div class="admin-table-container">
                        <div class="admin-table-header">
                            <h3 class="admin-table-title">
                                <i class="fas fa-user-shield"></i>
                                Administrators
                            </h3>
                            <span class="admin-table-count"><?php echo $admins->num_rows; ?> users</span>
                        </div>
                        <div class="admin-table-wrapper">
                            <table class="admin-data-table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Joined</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($user = $admins->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <div class="admin-user-info">
                                                <div class="user-avatar admin-avatar">
                                                    <span><?php echo strtoupper(substr($user['full_name'], 0, 1)); ?></span>
                                                </div>
                                                <span><?php echo htmlspecialchars($user['full_name']); ?></span>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <?php if($user['id'] != 1): ?>
                                                <a href="?action=deactivate&id=<?php echo $user['id']; ?>" 
                                                   class="admin-action-btn admin-danger-btn"
                                                   onclick="return confirm('Are you sure?')">
                                                    <i class="fas fa-user-times"></i>
                                                    Deactivate
                                                </a>
                                            <?php else: ?>
                                                <span class="admin-primary-badge">Primary Admin</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Clients Table -->
                    <div class="admin-table-container">
                        <div class="admin-table-header">
                            <h3 class="admin-table-title">
                                <i class="fas fa-users"></i>
                                Clients (View Only)
                            </h3>
                            <span class="admin-table-count"><?php echo $clients->num_rows; ?> users</span>
                        </div>
                        <div class="admin-table-wrapper">
                            <table class="admin-data-table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Joined</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($user = $clients->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <div class="admin-user-info">
                                                <div class="user-avatar client-avatar">
                                                    <span><?php echo strtoupper(substr($user['full_name'], 0, 1)); ?></span>
                                                </div>
                                                <span><?php echo htmlspecialchars($user['full_name']); ?></span>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <span class="admin-status-badge active">Active</span>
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
</div>

<?php include_once '../includes/footer.php'; ?>
