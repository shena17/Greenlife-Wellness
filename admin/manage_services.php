<?php
$page_title = 'Manage Services';
require_once '../includes/header.php';

// FR23: Ensure only admins can access this page
require_role('admin');

// Define the path for image uploads, relative to this file's directory
define('UPLOAD_PATH', __DIR__ . '/../assets/images/');

$message = '';
$edit_service = null;

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // First, get the image filename to delete the file from the server later
    $stmt_img = $conn->prepare("SELECT image_url FROM services WHERE id = ?");
    $stmt_img->bind_param("i", $id);
    $stmt_img->execute();
    $result_img = $stmt_img->get_result();
    $image_to_delete = $result_img->fetch_assoc()['image_url'] ?? null;
    $stmt_img->close();

    // Now, delete the service record from the database
    $stmt = $conn->prepare("DELETE FROM services WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        // If DB deletion is successful, delete the associated image file from the server
        if ($image_to_delete && $image_to_delete != 'service-default.jpg' && file_exists(UPLOAD_PATH . $image_to_delete)) {
            unlink(UPLOAD_PATH . $image_to_delete);
        }
        $message = "success|Service deleted successfully.";
    } else {
        $message = "error|Could not delete service. It may be linked to existing appointments.";
    }
    $stmt->close();
}

// Handle Add/Edit Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;
    $name = sanitize_input($_POST['name']);
    $description = sanitize_input($_POST['description']);
    $price = filter_var($_POST['price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    
    $image_url_for_db = null;

    // Get the current image URL if we are editing
    if ($id) {
        $stmt_current_img = $conn->prepare("SELECT image_url FROM services WHERE id = ?");
        $stmt_current_img->bind_param("i", $id);
        $stmt_current_img->execute();
        $image_url_for_db = $stmt_current_img->get_result()->fetch_assoc()['image_url'] ?? null;
        $stmt_current_img->close();
    }

    // Case 1: User clicked "Remove" on an existing image
    if ($id && isset($_POST['remove_current_image']) && $_POST['remove_current_image'] == '1') {
        if ($image_url_for_db && $image_url_for_db != 'service-default.jpg' && file_exists(UPLOAD_PATH . $image_url_for_db)) {
            unlink(UPLOAD_PATH . $image_url_for_db);
        }
        $image_url_for_db = 'service-default.jpg'; // Set to default
    }

    // Case 2: User uploaded a new file (this will override removal or the existing image)
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_name = $_FILES['image']['tmp_name'];
        $file_name = basename($_FILES['image']['name']);
        $file_type = mime_content_type($file_tmp_name);
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];

        if (in_array($file_type, $allowed_types)) {
            $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
            $new_image_filename = 'service_' . uniqid() . '.' . $file_extension;
            $target_path = UPLOAD_PATH . $new_image_filename;

            if (move_uploaded_file($file_tmp_name, $target_path)) {
                // If a new image is uploaded successfully, delete the old one (if it exists and is not the default)
                if ($id && $image_url_for_db && $image_url_for_db != 'service-default.jpg' && file_exists(UPLOAD_PATH . $image_url_for_db)) {
                    unlink(UPLOAD_PATH . $image_url_for_db);
                }
                $image_url_for_db = $new_image_filename;
            } else {
                $message = "error|Failed to move the uploaded file. Check folder permissions.";
            }
        } else {
            $message = "error|Invalid file type. Please upload a JPG, PNG, or GIF.";
        }
    }

    // --- Update/Insert into Database ---
    if (empty($message)) {
        if ($id) { // Update existing service
            $stmt = $conn->prepare("UPDATE services SET name = ?, description = ?, price = ?, image_url = ? WHERE id = ?");
            $stmt->bind_param("ssdsi", $name, $description, $price, $image_url_for_db, $id);
            $message = "success|Service updated successfully.";
        } else { // Add new service
            $image_to_insert = $image_url_for_db ?? 'service-default.jpg';
            $stmt = $conn->prepare("INSERT INTO services (name, description, price, image_url) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssds", $name, $description, $price, $image_to_insert);
            $message = "success|Service added successfully.";
        }
        $stmt->execute();
        $stmt->close();
    }
}

// Handle Edit request (to pre-fill the form)
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $edit_service = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Fetch all services to display in the table
$services = $conn->query("SELECT * FROM services ORDER BY name");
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
                <li><a href="<?php echo base_url('admin/manage_users.php'); ?>" class="admin-nav-item">
                    <i class="fas fa-users"></i>
                    <span>Manage Users</span>
                </a></li>
                <li><a href="<?php echo base_url('admin/manage_services.php'); ?>" class="admin-nav-item active">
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
                    <h1 class="admin-page-title">Manage Services</h1>
                    <p class="admin-page-subtitle">Create and manage wellness services</p>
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

                <!-- Service Form Section -->
                <div class="admin-form-section">
                    <div class="admin-form-header">
                        <h3 class="admin-form-title">
                            <i class="fas fa-<?php echo $edit_service ? 'edit' : 'plus'; ?>"></i>
                            <?php echo $edit_service ? 'Edit Service' : 'Add New Service'; ?>
                        </h3>
                    </div>
                    <form action="manage_services.php" method="POST" enctype="multipart/form-data" class="admin-service-form">
                        <?php if ($edit_service): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_service['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="admin-form-grid">
                            <!-- Service Name -->
                            <div class="admin-form-field">
                                <label for="name" class="admin-form-label">
                                    <i class="fas fa-spa"></i>
                                    Service Name
                                </label>
                                <input type="text" name="name" id="name" class="admin-form-input" 
                                       placeholder="Enter service name" 
                                       value="<?php echo htmlspecialchars($edit_service['name'] ?? ''); ?>" required>
                            </div>
                            
                            <!-- Service Price -->
                            <div class="admin-form-field">
                                <label for="price" class="admin-form-label">
                                    <i class="fas fa-dollar-sign"></i>
                                    Price (LKR)
                                </label>
                                <input type="number" name="price" id="price" class="admin-form-input" 
                                       placeholder="0.00" step="0.01" min="0"
                                       value="<?php echo $edit_service['price'] ?? ''; ?>" required>
                            </div>
                            
                            <!-- Service Description -->
                            <div class="admin-form-field full-width">
                                <label for="description" class="admin-form-label">
                                    <i class="fas fa-align-left"></i>
                                    Description
                                </label>
                                <textarea name="description" id="description" class="admin-form-textarea" 
                                          placeholder="Describe the service..." rows="4" required><?php echo htmlspecialchars($edit_service['description'] ?? ''); ?></textarea>
                            </div>
                            
                            <!-- Service Image Upload -->
                            <div class="admin-form-field full-width">
                                <label class="admin-form-label">
                                    <i class="fas fa-image"></i>
                                    Service Image
                                </label>
                                
                                <div class="admin-image-uploader" id="imageUploader">
                                    <?php 
                                    $current_image_path = '';
                                    if (!empty($edit_service['image_url']) && $edit_service['image_url'] != 'service-default.jpg') {
                                        $current_image_path = asset_path('images/' . htmlspecialchars($edit_service['image_url']));
                                    }
                                    ?>
                                    
                                    <div class="image-upload-area" id="imageUploadArea">
                                        <div class="image-preview" id="imagePreview" 
                                             style="<?php echo $current_image_path ? 'background-image: url(\'' . $current_image_path . '\');' : ''; ?>">
                                            <div class="image-placeholder" id="imagePlaceholder" 
                                                 style="<?php echo $current_image_path ? 'display: none;' : ''; ?>">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                                <span>Click to upload image</span>
                                                <small>JPG, PNG, GIF (Max 5MB)</small>
                                            </div>
                                        </div>
                                        
                                        <input type="file" name="image" id="imageInput" class="image-input" 
                                               accept="image/jpeg,image/png,image/gif">
                                        
                                        <div class="image-actions" id="imageActions" 
                                             style="<?php echo $current_image_path ? '' : 'display: none;'; ?>">
                                            <button type="button" class="image-action-btn change-btn" id="changeImageBtn">
                                                <i class="fas fa-sync-alt"></i>
                                                Change
                                            </button>
                                            <button type="button" class="image-action-btn remove-btn" id="removeImageBtn">
                                                <i class="fas fa-trash"></i>
                                                Remove
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <input type="hidden" name="remove_current_image" id="removeCurrentImage" value="0">
                                    
                                    <div class="image-upload-info">
                                        <div class="upload-requirements">
                                            <h5>Image Requirements:</h5>
                                            <ul>
                                                <li>Recommended size: 800x600 pixels</li>
                                                <li>Maximum file size: 5MB</li>
                                                <li>Supported formats: JPG, PNG, GIF</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="admin-form-actions">
                            <?php if ($edit_service): ?>
                                <a href="manage_services.php" class="admin-cancel-btn">
                                    <i class="fas fa-times"></i>
                                    Cancel
                                </a>
                            <?php endif; ?>
                            <button type="submit" class="admin-submit-btn">
                                <i class="fas fa-<?php echo $edit_service ? 'save' : 'plus'; ?>"></i>
                                <?php echo $edit_service ? 'Update Service' : 'Create Service'; ?>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Services List Section -->
                <div class="admin-services-section">
                    <div class="admin-section-header">
                        <h3 class="admin-section-title">
                            <i class="fas fa-list"></i>
                            All Services
                        </h3>
                        <span class="admin-section-count"><?php echo $services->num_rows; ?> services</span>
                    </div>
                    
                    <div class="admin-services-grid">
                        <?php while($service = $services->fetch_assoc()): ?>
                            <div class="admin-service-card active">
                                <div class="service-card-image">
                                    <img src="<?php echo asset_path('images/' . htmlspecialchars($service['image_url'])); ?>" 
                                         alt="<?php echo htmlspecialchars($service['name']); ?>" 
                                         class="service-image">
                                    <div class="service-price-overlay">
                                        <span class="service-price-text">LKR <?php echo number_format($service['price'], 0); ?></span>
                                    </div>
                                </div>
                                
                                <div class="service-card-content">
                                    <h4 class="service-card-title"><?php echo htmlspecialchars($service['name']); ?></h4>
                                    <p class="service-description"><?php echo htmlspecialchars(substr($service['description'], 0, 100)) . '...'; ?></p>
                                </div>
                                
                                <div class="service-card-actions">
                                    <a href="?action=edit&id=<?php echo $service['id']; ?>" class="admin-action-btn admin-edit-btn">
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </a>
                                    <a href="?action=delete&id=<?php echo $service['id']; ?>" 
                                       class="admin-action-btn admin-danger-btn"
                                       onclick="return confirm('Are you sure you want to delete this service? This will also delete its image file.')">
                                        <i class="fas fa-trash"></i>
                                        Delete
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');
    const imagePlaceholder = document.getElementById('imagePlaceholder');
    const imageActions = document.getElementById('imageActions');
    const changeImageBtn = document.getElementById('changeImageBtn');
    const removeImageBtn = document.getElementById('removeImageBtn');
    const removeCurrentImage = document.getElementById('removeCurrentImage');
    const imageUploadArea = document.getElementById('imageUploadArea');

    // Check if elements exist
    if (!imageInput || !imagePreview || !imagePlaceholder) {
        console.error('Image upload elements not found');
        return;
    }

    // Initialize state based on existing image
    function initializeImageState() {
        const hasBackgroundImage = imagePreview.style.backgroundImage && 
                                   imagePreview.style.backgroundImage !== '' && 
                                   !imagePreview.style.backgroundImage.includes("url('')") &&
                                   !imagePreview.style.backgroundImage.includes('url("")');
        
        if (hasBackgroundImage) {
            imageUploadArea.classList.add('has-image');
            imagePlaceholder.style.display = 'none';
            if (imageActions) imageActions.style.display = 'flex';
        } else {
            imageUploadArea.classList.remove('has-image');
            imagePlaceholder.style.display = 'flex';
            if (imageActions) imageActions.style.display = 'none';
        }
    }

    // Initialize on page load
    initializeImageState();

    // Handle file input change
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Validate file type
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!allowedTypes.includes(file.type)) {
                alert('Please select a valid image file (JPG, PNG, or GIF)');
                return;
            }

            // Validate file size (5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('File size must be less than 5MB');
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.style.backgroundImage = `url(${e.target.result})`;
                imageUploadArea.classList.add('has-image');
                imagePlaceholder.style.display = 'none';
                if (imageActions) imageActions.style.display = 'flex';
                if (removeCurrentImage) removeCurrentImage.value = '0';
            };
            reader.readAsDataURL(file);
        }
    });

    // Handle click on upload area
    imageUploadArea.addEventListener('click', function(e) {
        if (!e.target.closest('.image-actions')) {
            imageInput.click();
        }
    });

    // Handle change button
    if (changeImageBtn) {
        changeImageBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            imageInput.click();
        });
    }

    // Handle remove button
    if (removeImageBtn) {
        removeImageBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            imagePreview.style.backgroundImage = '';
            imageUploadArea.classList.remove('has-image');
            imagePlaceholder.style.display = 'flex';
            if (imageActions) imageActions.style.display = 'none';
            imageInput.value = '';
            if (removeCurrentImage) removeCurrentImage.value = '1';
        });
    }

    // Drag and drop functionality
    imageUploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        imageUploadArea.classList.add('drag-over');
    });

    imageUploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        imageUploadArea.classList.remove('drag-over');
    });

    imageUploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        imageUploadArea.classList.remove('drag-over');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            // Create a new FileList-like object
            const dt = new DataTransfer();
            dt.items.add(files[0]);
            imageInput.files = dt.files;
            imageInput.dispatchEvent(new Event('change'));
        }
    });
});


</script>

<?php include_once '../includes/footer.php'; ?>
