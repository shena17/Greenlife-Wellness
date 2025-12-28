<?php
// This ensures session is started on every page.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Include core functions and database connection
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

// Determine the current page to set the 'active' class on the nav link
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' | GreenLife Wellness' : 'GreenLife Wellness Center'; ?></title>

    <!-- Google Fonts Import -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="<?php echo asset_path('css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset_path('css/header.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset_path('css/services.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset_path('css/articles.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset_path('css/footer.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset_path('css/about.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset_path('css/search.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset_path('css/login.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset_path('css/bookAppointments.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset_path('css/clientDashboard.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset_path('css/therapist.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset_path('css/admin.css'); ?>">
    
    <!-- Include dashboard stylesheet if on a dashboard page -->
    <?php if (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/client/') !== false || strpos($_SERVER['REQUEST_URI'], '/therapist/') !== false): ?>
        <link rel="stylesheet" href="<?php echo asset_path('css/dashboard.css'); ?>">
    <?php endif; ?>

</head>
<body>

    <!-- Compact Main Header -->
    <header class="greenlife-main-header" id="greenlife-main-header">
        <div class="greenlife-header-container">
            <!-- Logo Section -->
            <div class="greenlife-logo-section">
                <a href="<?php echo base_url('public/index.php'); ?>" class="greenlife-site-logo">
                    <div class="greenlife-logo-icon">
                        <div class="greenlife-leaf-icon">🌿</div>
                    </div>
                    <div class="greenlife-logo-text">
                        <span class="greenlife-logo-name">GreenLife</span>
                        <span class="greenlife-logo-tagline">Wellness</span>
                    </div>
                </a>
            </div>

            <!-- Navigation Section -->
            <nav class="greenlife-main-navigation" id="greenlife-main-navigation">
                <ul class="greenlife-nav-menu">
                    <li class="greenlife-nav-item">
                        <a href="<?php echo base_url('public/index.php'); ?>" 
                           class="greenlife-nav-link <?php echo ($current_page == 'index.php') ? 'greenlife-nav-active' : ''; ?>">
                            <span class="greenlife-nav-text">Home</span>
                            <div class="greenlife-nav-indicator"></div>
                        </a>
                    </li>
                    <li class="greenlife-nav-item">
                        <a href="<?php echo base_url('public/services.php'); ?>" 
                           class="greenlife-nav-link <?php echo ($current_page == 'services.php') ? 'greenlife-nav-active' : ''; ?>">
                            <span class="greenlife-nav-text">Services</span>
                            <div class="greenlife-nav-indicator"></div>
                        </a>
                    </li>
                    <li class="greenlife-nav-item">
                        <a href="<?php echo base_url('public/articles.php'); ?>" 
                           class="greenlife-nav-link <?php echo ($current_page == 'articles.php') ? 'greenlife-nav-active' : ''; ?>">
                            <span class="greenlife-nav-text">Articles</span>
                            <div class="greenlife-nav-indicator"></div>
                        </a>
                    </li>
                    <li class="greenlife-nav-item">
                        <a href="<?php echo base_url('public/about.php'); ?>" 
                           class="greenlife-nav-link <?php echo ($current_page == 'about.php') ? 'greenlife-nav-active' : ''; ?>">
                            <span class="greenlife-nav-text">About</span>
                            <div class="greenlife-nav-indicator"></div>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Header Actions -->
            <div class="greenlife-header-actions">
                <!-- Search Toggle -->
                <button class="greenlife-action-btn greenlife-search-toggle" id="greenlife-search-toggle" aria-label="Search">
                    <i class="fas fa-search"></i>
                    <span class="greenlife-action-tooltip">Search</span>
                </button>

                <!-- User Actions -->
                <div class="greenlife-user-actions">
                    <?php if (is_logged_in()): ?>
                        <!-- User Menu Dropdown -->
                        <div class="greenlife-user-dropdown">
                            <button class="greenlife-user-avatar" id="greenlife-user-menu-toggle">
                                <div class="greenlife-avatar-circle">
                                    <span><?php echo strtoupper(substr($_SESSION['full_name'] ?? 'U', 0, 1)); ?></span>
                                </div>
                                <i class="fas fa-chevron-down greenlife-dropdown-arrow"></i>
                            </button>
                            <div class="greenlife-dropdown-menu" id="greenlife-user-dropdown-menu">
                                <div class="greenlife-dropdown-header">
                                    <div class="greenlife-user-info">
                                        <span class="greenlife-user-name"><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'User'); ?></span>
                                        <span class="greenlife-user-role"><?php echo ucfirst($_SESSION['role'] ?? 'Member'); ?></span>
                                    </div>
                                </div>
                                <div class="greenlife-dropdown-divider"></div>
                                <div class="greenlife-dropdown-items">
                                    <?php 
                                        $dashboard_link = '';
                                        switch ($_SESSION['role']) {
                                            case 'admin': $dashboard_link = base_url('admin/index.php'); break;
                                            case 'therapist': $dashboard_link = base_url('therapist/index.php'); break;
                                            case 'client': $dashboard_link = base_url('client/index.php'); break;
                                        }
                                    ?>
                                    <a href="<?php echo $dashboard_link; ?>" class="greenlife-dropdown-item">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>Dashboard</span>
                                    </a>
                                    <a href="<?php echo $dashboard_link; ?>" class="greenlife-dropdown-item">
                                        <i class="fas fa-user-cog"></i>
                                        <span>Profile Settings</span>
                                    </a>
                                    <a href="<?php echo base_url('client/my_inquiries.php'); ?>" class="greenlife-dropdown-item">
                                        <i class="fas fa-bell"></i>
                                        <span>Notifications</span>
                                    </a>
                                </div>
                                <div class="greenlife-dropdown-divider"></div>
                                <a href="<?php echo base_url('public/logout.php'); ?>" class="greenlife-dropdown-item greenlife-logout-item">
                                    <i class="fas fa-sign-out-alt"></i>
                                    <span>Logout</span>
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Login Button -->
                        <a href="<?php echo base_url('public/login.php'); ?>" class="greenlife-login-btn">
                            <i class="fas fa-user"></i>
                            <span>Login</span>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Mobile Menu Toggle -->
                <button class="greenlife-mobile-menu-toggle" id="greenlife-mobile-menu-toggle" aria-label="Toggle Menu">
                    <span class="greenlife-hamburger-line"></span>
                    <span class="greenlife-hamburger-line"></span>
                    <span class="greenlife-hamburger-line"></span>
                </button>
            </div>
        </div>

      <!-- Search Overlay -->
<div class="greenlife-search-overlay" id="greenlife-search-overlay">
    <div class="greenlife-search-container">
        <div class="greenlife-search-header">
            <h3>Search GreenLife</h3>
            <button class="greenlife-search-close" id="greenlife-search-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="<?php echo base_url('public/search.php'); ?>" method="GET" class="greenlife-search-form">
            <div class="greenlife-search-input-group">
                <i class="fas fa-search greenlife-search-icon"></i>
                <input type="search" 
                       name="q" 
                       placeholder="Search for services, articles, or wellness tips..." 
                       class="greenlife-search-input" 
                       autocomplete="off" 
                       id="greenlife-search-input"
                       required>
                <button type="submit" class="greenlife-search-submit">Search</button>
            </div>
        </form>
        <div class="greenlife-search-suggestions">
            <div class="greenlife-suggestions-section">
                <h4>Popular Searches</h4>
                <div class="greenlife-suggestion-tags">
                    <a href="<?php echo base_url('public/search.php?q=massage'); ?>" class="greenlife-suggestion-tag">Massage Therapy</a>
                    <a href="<?php echo base_url('public/search.php?q=yoga'); ?>" class="greenlife-suggestion-tag">Yoga Classes</a>
                    <a href="<?php echo base_url('public/search.php?q=meditation'); ?>" class="greenlife-suggestion-tag">Meditation</a>
                    <a href="<?php echo base_url('public/search.php?q=wellness'); ?>" class="greenlife-suggestion-tag">Wellness Tips</a>
                </div>
            </div>
        </div>
    </div>
</div>


        <!-- Mobile Navigation Overlay -->
        <div class="greenlife-mobile-nav-overlay" id="greenlife-mobile-nav-overlay">
            <div class="greenlife-mobile-nav-container">
                <div class="greenlife-mobile-nav-header">
                    <div class="greenlife-mobile-logo">
                        <span class="greenlife-mobile-logo-icon">🌿</span>
                        <span class="greenlife-mobile-logo-text">GreenLife</span>
                    </div>
                    <button class="greenlife-mobile-nav-close" id="greenlife-mobile-nav-close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <nav class="greenlife-mobile-navigation">
                    <ul class="greenlife-mobile-nav-menu">
                        <li class="greenlife-mobile-nav-item">
                            <a href="<?php echo base_url('public/index.php'); ?>" 
                               class="greenlife-mobile-nav-link <?php echo ($current_page == 'index.php') ? 'greenlife-mobile-nav-active' : ''; ?>">
                                <i class="fas fa-home"></i>
                                <span>Home</span>
                            </a>
                        </li>
                        <li class="greenlife-mobile-nav-item">
                            <a href="<?php echo base_url('public/services.php'); ?>" 
                               class="greenlife-mobile-nav-link <?php echo ($current_page == 'services.php') ? 'greenlife-mobile-nav-active' : ''; ?>">
                                <i class="fas fa-spa"></i>
                                <span>Services</span>
                            </a>
                        </li>
                        <li class="greenlife-mobile-nav-item">
                            <a href="<?php echo base_url('public/articles.php'); ?>" 
                               class="greenlife-mobile-nav-link <?php echo ($current_page == 'articles.php') ? 'greenlife-mobile-nav-active' : ''; ?>">
                                <i class="fas fa-newspaper"></i>
                                <span>Articles</span>
                            </a>
                        </li>
                        <li class="greenlife-mobile-nav-item">
                            <a href="<?php echo base_url('public/about.php'); ?>" 
                               class="greenlife-mobile-nav-link <?php echo ($current_page == 'about.php') ? 'greenlife-mobile-nav-active' : ''; ?>">
                                <i class="fas fa-info-circle"></i>
                                <span>About</span>
                            </a>
                        </li>
                    </ul>
                </nav>

                <?php if (is_logged_in()): ?>
                    <div class="greenlife-mobile-user-section">
                        <div class="greenlife-mobile-user-info">
                            <div class="greenlife-mobile-avatar">
                                <span><?php echo strtoupper(substr($_SESSION['full_name'] ?? 'U', 0, 1)); ?></span>
                            </div>
                            <div class="greenlife-mobile-user-details">
                                <span class="greenlife-mobile-user-name"><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'User'); ?></span>
                                <span class="greenlife-mobile-user-role"><?php echo ucfirst($_SESSION['role'] ?? 'Member'); ?></span>
                            </div>
                        </div>
                        <div class="greenlife-mobile-user-actions">
                            <a href="<?php echo $dashboard_link; ?>" class="greenlife-mobile-action-btn">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>Dashboard</span>
                            </a>
                            <a href="<?php echo base_url('public/logout.php'); ?>" class="greenlife-mobile-action-btn greenlife-mobile-logout">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="greenlife-mobile-auth-section">
                        <a href="<?php echo base_url('public/login.php'); ?>" class="greenlife-mobile-login-btn">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Login to Your Account</span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main>

<script>
// GreenLife Header JavaScript functionality
document.addEventListener('DOMContentLoaded', function() {
    // Elements with unique IDs
    const header = document.getElementById('greenlife-main-header');
    const searchToggle = document.getElementById('greenlife-search-toggle');
    const searchOverlay = document.getElementById('greenlife-search-overlay');
    const searchClose = document.getElementById('greenlife-search-close');
    const searchInput = document.getElementById('greenlife-search-input');
    const mobileMenuToggle = document.getElementById('greenlife-mobile-menu-toggle');
    const mobileNavOverlay = document.getElementById('greenlife-mobile-nav-overlay');
    const mobileNavClose = document.getElementById('greenlife-mobile-nav-close');
    const userMenuToggle = document.getElementById('greenlife-user-menu-toggle');
    const userDropdownMenu = document.getElementById('greenlife-user-dropdown-menu');

    // Sticky header on scroll
    let lastScrollTop = 0;
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > 50) {
            header.classList.add('greenlife-scrolled');
        } else {
            header.classList.remove('greenlife-scrolled');
        }
        
        // Hide/show header on scroll
        if (scrollTop > lastScrollTop && scrollTop > 150) {
            header.classList.add('greenlife-hidden');
        } else {
            header.classList.remove('greenlife-hidden');
        }
        lastScrollTop = scrollTop;
    });

    // Search functionality
    if (searchToggle) {
        searchToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            searchOverlay.classList.add('greenlife-search-active');
            document.body.classList.add('no-scroll');
            setTimeout(() => {
                if (searchInput) searchInput.focus();
            }, 300);
        });
    }

    if (searchClose) {
        searchClose.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            searchOverlay.classList.remove('greenlife-search-active');
            document.body.classList.remove('no-scroll');
        });
    }

    // Close search on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && searchOverlay && searchOverlay.classList.contains('greenlife-search-active')) {
            searchOverlay.classList.remove('greenlife-search-active');
            document.body.classList.remove('no-scroll');
        }
    });

    // Mobile menu functionality
    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            mobileNavOverlay.classList.add('greenlife-mobile-nav-active');
            document.body.classList.add('no-scroll');
            this.classList.add('greenlife-mobile-toggle-active');
        });
    }

    if (mobileNavClose) {
        mobileNavClose.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            mobileNavOverlay.classList.remove('greenlife-mobile-nav-active');
            document.body.classList.remove('no-scroll');
            if (mobileMenuToggle) {
                mobileMenuToggle.classList.remove('greenlife-mobile-toggle-active');
            }
        });
    }

    // User dropdown functionality
    if (userMenuToggle) {
        userMenuToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (userDropdownMenu) {
                userDropdownMenu.classList.toggle('greenlife-dropdown-active');
            }
        });
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (userDropdownMenu && userMenuToggle && 
            !userDropdownMenu.contains(e.target) && 
            !userMenuToggle.contains(e.target)) {
            userDropdownMenu.classList.remove('greenlife-dropdown-active');
        }
    });

    // Close mobile menu when clicking on overlay
    if (mobileNavOverlay) {
        mobileNavOverlay.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('greenlife-mobile-nav-active');
                document.body.classList.remove('no-scroll');
                if (mobileMenuToggle) {
                    mobileMenuToggle.classList.remove('greenlife-mobile-toggle-active');
                }
            }
        });
    }

    // Close search when clicking on overlay
    if (searchOverlay) {
        searchOverlay.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('greenlife-search-active');
                document.body.classList.remove('no-scroll');
            }
        });
    }
});
</script>
