<?php
// Start session on any page that includes this file
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Sanitizes input data to prevent XSS.
 * @param string $data The input data.
 * @return string The sanitized data.
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Checks if a user is logged in.
 * @return bool True if logged in, false otherwise.
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Redirects to a specified page.
 * @param string $url The URL to redirect to.
 */
function redirect($url) {
    // Check if headers have already been sent
    if (!headers_sent()) {
        header("Location: $url");
        exit();
    } else {
        // Use JavaScript redirect as fallback
        echo '<script type="text/javascript">';
        echo 'window.location.href = "' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '";';
        echo '</script>';
        echo '<noscript>';
        echo '<meta http-equiv="refresh" content="0;url=' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">';
        echo '</noscript>';
        exit();
    }
}

/**
 * Restricts access to a page based on user role.
 * If the user is not logged in or doesn't have the required role,
 * they are redirected to the login page.
 *
 * @param string $required_role The role required to access the page (e.g., 'admin', 'client').
 */
function require_role($required_role) {
    if (!is_logged_in() || $_SESSION['role'] !== $required_role) {
        // Store a message to show on the login page
        $_SESSION['error_message'] = "You do not have permission to access that page.";
        redirect('/greenlife_wellness/public/login.php');
    }
}

/**
 * Returns the base path for assets.
 * Adjust the path if your project structure changes.
 * @return string The base asset path.
 */
function asset_path($path) {
    // The base URL of the project relative to the web root.
    $base_project_url = '/greenlife_wellness';
    return $base_project_url . '/assets/' . ltrim($path, '/');
}

/**
 * Returns the base path for site links.
 * @return string The base site path.
 */
function base_url($path = '') {
    $base_project_url = '/greenlife_wellness';
    return $base_project_url . '/' . ltrim($path, '/');
}
?>
