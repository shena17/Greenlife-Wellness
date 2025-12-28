<?php
$page_title = 'Book an Appointment';
require_once '../includes/header.php';

// FR11, FR12: Ensure only clients can access this page
require_role('client');

$client_id = $_SESSION['user_id'];
$errors = [];
$success_message = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $service_id = intval($_POST['service_id']);
    $therapist_id = intval($_POST['therapist_id']);
    $date = sanitize_input($_POST['date']);
    $time = sanitize_input($_POST['time']);

    // Validation
    if (empty($service_id)) { $errors[] = "Please select a service."; }
    if (empty($therapist_id)) { $errors[] = "Please select a therapist."; }
    if (empty($date)) { $errors[] = "Please select a date."; }
    if (empty($time)) { $errors[] = "Please select a time."; }

    if (empty($errors)) {
        $appointment_datetime_str = "$date $time";
        $appointment_datetime = new DateTime($appointment_datetime_str);
        $now = new DateTime();
        
        if ($appointment_datetime < $now) {
            $errors[] = "You cannot book an appointment in the past.";
        } else {
            // All good, proceed with booking
            $formatted_datetime = $appointment_datetime->format('Y-m-d H:i:s');

            $conn->begin_transaction();
            try {
                // 1. Insert the appointment
                $stmt = $conn->prepare("INSERT INTO appointments (client_id, therapist_id, service_id, appointment_datetime, status) VALUES (?, ?, ?, ?, 'scheduled')");
                $stmt->bind_param("iiis", $client_id, $therapist_id, $service_id, $formatted_datetime);
                $stmt->execute();
                $appointment_id = $stmt->insert_id;
                $stmt->close();

                // 2. Simulate payment process (FR12)
                // Get service price
                $svc_stmt = $conn->prepare("SELECT price FROM services WHERE id = ?");
                $svc_stmt->bind_param("i", $service_id);
                $svc_stmt->execute();
                $svc_result = $svc_stmt->get_result();
                $service = $svc_result->fetch_assoc();
                $amount = $service['price'];
                $svc_stmt->close();
                
                // Create mock payment record
                $transaction_id = "MOCK_" . strtoupper(uniqid());
                $pay_stmt = $conn->prepare("INSERT INTO payments (appointment_id, amount, transaction_id, status) VALUES (?, ?, ?, 'Completed')");
                $pay_stmt->bind_param("ids", $appointment_id, $amount, $transaction_id);
                $pay_stmt->execute();
                $pay_stmt->close();
                
                // If we got here, everything is fine. Commit the transaction.
                $conn->commit();
                
                $_SESSION['success_message'] = "Your appointment has been successfully booked and confirmed!";
                redirect('my_appointments.php');

            } catch (Exception $e) {
                $conn->rollback();
                $errors[] = "An error occurred during booking. Please try again. " . $e->getMessage();
            }
        }
    }
}

// Fetch data for form dropdowns
$services_result = $conn->query("SELECT id, name, price, description FROM services WHERE is_active = 1 ORDER BY name");
$therapists_result = $conn->query("SELECT id, full_name FROM users WHERE role = 'therapist' ORDER BY full_name");

// Pre-select service if ID is in URL
$preselected_service_id = isset($_GET['service_id']) ? intval($_GET['service_id']) : null;
?>

<!-- Booking Page Container -->
<div class="wellness-booking-container">
    <div class="booking-wrapper">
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
                <li><a href="<?php echo base_url('client/my_inquiries.php'); ?>" class="sidebar-link">
                    <i class="fas fa-envelope"></i>
                    <span>My Inquiries</span>
                </a></li>
                <li><a href="<?php echo base_url('client/book_appointment.php'); ?>" class="sidebar-link active">
                    <i class="fas fa-plus-circle"></i>
                    <span>Book Appointment</span>
                </a></li>
            </ul>
        </nav>

        <!-- Main Booking Content -->
        <div class="booking-main-content">
            <!-- Header Section -->
            <div class="booking-header">
                <div class="header-content">
                    <h1 class="booking-title">Book Your Wellness Session</h1>
                    <p class="booking-subtitle">Choose your preferred service, therapist, and schedule your path to wellness</p>
                </div>
                <div class="booking-progress">
                    <div class="progress-step active" data-step="1">
                        <div class="step-number">1</div>
                        <span class="step-label">Service</span>
                    </div>
                    <div class="progress-step" data-step="2">
                        <div class="step-number">2</div>
                        <span class="step-label">Therapist</span>
                    </div>
                    <div class="progress-step" data-step="3">
                        <div class="step-number">3</div>
                        <span class="step-label">Schedule</span>
                    </div>
                    <div class="progress-step" data-step="4">
                        <div class="step-number">4</div>
                        <span class="step-label">Confirm</span>
                    </div>
                </div>
            </div>

            <!-- Error Messages -->
            <?php if (!empty($errors)): ?>
                <div class="booking-message booking-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div class="message-content">
                        <h4>Please fix the following issues:</h4>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Booking Form -->
            <form action="" method="POST" class="booking-form" id="bookingForm">
                <!-- Step 1: Service Selection -->
                <div class="booking-step active" data-step="1">
                    <div class="step-header">
                        <h3>Choose Your Service</h3>
                        <p>Select the wellness service that best fits your needs</p>
                    </div>
                    
                    <div class="services-grid">
                        <?php 
                        $services_result->data_seek(0); // Reset pointer
                        while ($service = $services_result->fetch_assoc()): 
                        ?>
                            <div class="service-card <?php echo ($preselected_service_id == $service['id']) ? 'selected' : ''; ?>" 
                                 data-service-id="<?php echo $service['id']; ?>"
                                 data-service-price="<?php echo $service['price']; ?>">
                                <div class="service-icon">
                                    <i class="fas fa-spa"></i>
                                </div>
                                <div class="service-info">
                                    <h4 class="service-name"><?php echo htmlspecialchars($service['name']); ?></h4>
                                    <p class="service-description"><?php echo htmlspecialchars(substr($service['description'] ?? 'Professional wellness service', 0, 80)) . '...'; ?></p>
                                    <div class="service-price">LKR <?php echo number_format($service['price'], 0); ?></div>
                                </div>
                                <div class="service-select">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <input type="hidden" name="service_id" id="selectedService" value="<?php echo $preselected_service_id; ?>">
                </div>

                <!-- Step 2: Therapist Selection -->
                <div class="booking-step" data-step="2">
                    <div class="step-header">
                        <h3>Choose Your Therapist</h3>
                        <p>Select from our team of certified wellness professionals</p>
                    </div>
                    
                    <div class="therapists-grid">
                        <?php 
                        $therapists_result->data_seek(0); // Reset pointer
                        while ($therapist = $therapists_result->fetch_assoc()): 
                        ?>
                            <div class="therapist-card" data-therapist-id="<?php echo $therapist['id']; ?>">
                                <div class="therapist-avatar">
                                    <span><?php echo strtoupper(substr($therapist['full_name'], 0, 1)); ?></span>
                                </div>
                                <div class="therapist-info">
                                    <h4 class="therapist-name"><?php echo htmlspecialchars($therapist['full_name']); ?></h4>
                                    <p class="therapist-specialty">Certified Wellness Therapist</p>
                                    <div class="therapist-rating">
                                        <div class="stars">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                        <span class="rating-text">5.0 (24 reviews)</span>
                                    </div>
                                </div>
                                <div class="therapist-select">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <input type="hidden" name="therapist_id" id="selectedTherapist">
                </div>

                <!-- Step 3: Schedule Selection -->
                <div class="booking-step" data-step="3">
                    <div class="step-header">
                        <h3>Select Date & Time</h3>
                        <p>Choose your preferred appointment date and time</p>
                    </div>
                    
                    <div class="schedule-grid">
                        <div class="date-picker-section">
                            <label for="date" class="schedule-label">
                                <i class="fas fa-calendar"></i>
                                Select Date
                            </label>
                            <input type="date" id="date" name="date" class="schedule-input" 
                                   min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        
                        <div class="time-picker-section">
                            <label for="time" class="schedule-label">
                                <i class="fas fa-clock"></i>
                                Select Time
                            </label>
                            <div class="time-slots">
                                <div class="time-slot" data-time="09:00">9:00 AM</div>
                                <div class="time-slot" data-time="10:00">10:00 AM</div>
                                <div class="time-slot" data-time="11:00">11:00 AM</div>
                                <div class="time-slot" data-time="14:00">2:00 PM</div>
                                <div class="time-slot" data-time="15:00">3:00 PM</div>
                                <div class="time-slot" data-time="16:00">4:00 PM</div>
                            </div>
                            <input type="hidden" id="time" name="time" required>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Confirmation -->
                <div class="booking-step" data-step="4">
                    <div class="step-header">
                        <h3>Confirm Your Booking</h3>
                        <p>Review your appointment details before confirming</p>
                    </div>
                    
                    <div class="booking-summary">
                        <div class="summary-card">
                            <h4>Appointment Summary</h4>
                            <div class="summary-details">
                                <div class="summary-item">
                                    <span class="label">Service:</span>
                                    <span class="value" id="summaryService">-</span>
                                </div>
                                <div class="summary-item">
                                    <span class="label">Therapist:</span>
                                    <span class="value" id="summaryTherapist">-</span>
                                </div>
                                <div class="summary-item">
                                    <span class="label">Date:</span>
                                    <span class="value" id="summaryDate">-</span>
                                </div>
                                <div class="summary-item">
                                    <span class="label">Time:</span>
                                    <span class="value" id="summaryTime">-</span>
                                </div>
                                <div class="summary-item total">
                                    <span class="label">Total Amount:</span>
                                    <span class="value" id="summaryPrice">LKR 0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="booking-navigation">
                    <button type="button" class="nav-btn prev-btn" id="prevBtn" style="display: none;">
                        <i class="fas fa-arrow-left"></i>
                        Previous
                    </button>
                    <button type="button" class="nav-btn next-btn" id="nextBtn">
                        Next
                        <i class="fas fa-arrow-right"></i>
                    </button>
                    <button type="submit" class="nav-btn submit-btn" id="submitBtn" style="display: none;">
                        <i class="fas fa-check"></i>
                        Confirm Booking
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Booking Form JavaScript
document.addEventListener('DOMContentLoaded', function() {
    let currentStep = 1;
    const totalSteps = 4;
    
    // Elements
    const steps = document.querySelectorAll('.booking-step');
    const progressSteps = document.querySelectorAll('.progress-step');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');
    
    // Service selection
    const serviceCards = document.querySelectorAll('.service-card');
    const selectedServiceInput = document.getElementById('selectedService');
    
    // Therapist selection
    const therapistCards = document.querySelectorAll('.therapist-card');
    const selectedTherapistInput = document.getElementById('selectedTherapist');
    
    // Time selection
    const timeSlots = document.querySelectorAll('.time-slot');
    const timeInput = document.getElementById('time');
    
    // Summary elements
    const summaryService = document.getElementById('summaryService');
    const summaryTherapist = document.getElementById('summaryTherapist');
    const summaryDate = document.getElementById('summaryDate');
    const summaryTime = document.getElementById('summaryTime');
    const summaryPrice = document.getElementById('summaryPrice');
    
    // Service card selection
    serviceCards.forEach(card => {
        card.addEventListener('click', function() {
            serviceCards.forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            selectedServiceInput.value = this.dataset.serviceId;
            
            // Update summary
            summaryService.textContent = this.querySelector('.service-name').textContent;
            summaryPrice.textContent = 'LKR ' + parseInt(this.dataset.servicePrice).toLocaleString();
        });
    });
    
    // Therapist card selection
    therapistCards.forEach(card => {
        card.addEventListener('click', function() {
            therapistCards.forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            selectedTherapistInput.value = this.dataset.therapistId;
            
            // Update summary
            summaryTherapist.textContent = this.querySelector('.therapist-name').textContent;
        });
    });
    
    // Time slot selection
    timeSlots.forEach(slot => {
        slot.addEventListener('click', function() {
            timeSlots.forEach(s => s.classList.remove('selected'));
            this.classList.add('selected');
            timeInput.value = this.dataset.time;
            
            // Update summary
            summaryTime.textContent = this.textContent;
        });
    });
    
    // Date input change
    document.getElementById('date').addEventListener('change', function() {
        const date = new Date(this.value);
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        summaryDate.textContent = date.toLocaleDateString('en-US', options);
    });
    
    // Navigation functions
    function showStep(step) {
        steps.forEach((s, index) => {
            s.classList.toggle('active', index + 1 === step);
        });
        
        progressSteps.forEach((s, index) => {
            s.classList.toggle('active', index + 1 <= step);
            s.classList.toggle('completed', index + 1 < step);
        });
        
        // Button visibility
        prevBtn.style.display = step > 1 ? 'flex' : 'none';
        nextBtn.style.display = step < totalSteps ? 'flex' : 'none';
        submitBtn.style.display = step === totalSteps ? 'flex' : 'none';
    }
    
    function validateStep(step) {
        switch(step) {
            case 1:
                return selectedServiceInput.value !== '';
            case 2:
                return selectedTherapistInput.value !== '';
            case 3:
                return document.getElementById('date').value !== '' && timeInput.value !== '';
            default:
                return true;
        }
    }
    
    // Next button
    nextBtn.addEventListener('click', function() {
        if (validateStep(currentStep)) {
            if (currentStep < totalSteps) {
                currentStep++;
                showStep(currentStep);
            }
        } else {
            alert('Please complete all required fields in this step.');
        }
    });
    
    // Previous button
    prevBtn.addEventListener('click', function() {
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
        }
    });
    
    // Initialize
    showStep(currentStep);
    
    // Pre-select service if provided
    if (selectedServiceInput.value) {
        const preselectedCard = document.querySelector(`[data-service-id="${selectedServiceInput.value}"]`);
        if (preselectedCard) {
            preselectedCard.click();
        }
    }
});
</script>

<?php include_once '../includes/footer.php'; ?>
