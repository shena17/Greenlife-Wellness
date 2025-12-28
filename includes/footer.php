</main>
    
<footer class="main-footer">
    <div class="footer-content">
        <div class="container">
            <!-- Main Footer Content -->
            <div class="footer-grid">
                <!-- Company Info Section -->
                <div class="footer-section footer-brand">
                    <div class="footer-logo">
                        <span class="logo-icon">🌿</span>
                        <h3>GreenLife</h3>
                    </div>
                    <p class="footer-tagline">Your sanctuary for holistic wellness and mindful living. Nurturing mind, body, and spirit through expert care.</p>
                    <div class="footer-social">
                        <a href="#" class="social-link" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links Section -->
                <div class="footer-section">
                    <h4 class="footer-title">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo base_url('public/index.php'); ?>">Home</a></li>
                        <li><a href="<?php echo base_url('public/about.php'); ?>">About Us</a></li>
                        <li><a href="<?php echo base_url('public/services.php'); ?>">Our Services</a></li>
                        <li><a href="<?php echo base_url('public/articles.php'); ?>">Wellness Articles</a></li>
                        <li><a href="<?php echo base_url('public/contact.php'); ?>">Contact</a></li>
                    </ul>
                </div>

                <!-- Services Section -->
                <div class="footer-section">
                    <h4 class="footer-title">Our Services</h4>
                    <ul class="footer-links">
                        <li><a href="#">Massage Therapy</a></li>
                        <li><a href="#">Meditation Sessions</a></li>
                        <li><a href="#">Yoga Classes</a></li>
                        <li><a href="#">Wellness Coaching</a></li>
                        <li><a href="#">Aromatherapy</a></li>
                    </ul>
                </div>

                <!-- Contact & Hours Section -->
                <div class="footer-section">
                    <h4 class="footer-title">Get In Touch</h4>
                    <div class="contact-info">
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>123 Wellness Street<br>Colombo 07, Sri Lanka</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span>+94 11 234 5678</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span>hello@greenlifewellness.lk</span>
                        </div>
                    </div>
                    <div class="business-hours">
                        <h5>Opening Hours</h5>
                        <p>Mon - Fri: 8:00 AM - 8:00 PM<br>
                           Sat - Sun: 9:00 AM - 6:00 PM</p>
                    </div>
                </div>

              
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="footer-bottom-content">
                    <div class="copyright">
                        <p>&copy; <?php echo date('Y'); ?> GreenLife Wellness Center. All rights reserved.</p>
                        <p class="tagline">A sanctuary for mind, body, and spirit.</p>
                    </div>
                    <div class="footer-legal">
                        <a href="#">Privacy Policy</a>
                        <span class="separator">•</span>
                        <a href="#">Terms of Service</a>
                        <span class="separator">•</span>
                        <a href="#">Cookie Policy</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Back to Top Button -->
    <button class="back-to-top" id="backToTop" aria-label="Back to top">
        <i class="fas fa-chevron-up"></i>
    </button>
</footer>

<!-- Main JavaScript File -->
<script src="<?php echo asset_path('js/main.js'); ?>"></script>

<!-- Footer JavaScript -->
<script>
// Back to top functionality
document.getElementById('backToTop').addEventListener('click', function() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

// Show/hide back to top button
window.addEventListener('scroll', function() {
    const backToTop = document.getElementById('backToTop');
    if (window.pageYOffset > 300) {
        backToTop.classList.add('visible');
    } else {
        backToTop.classList.remove('visible');
    }
});

// Newsletter form submission
document.querySelector('.newsletter-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const email = this.querySelector('input[type="email"]').value;
    // Add your newsletter subscription logic here
    alert('Thank you for subscribing to our wellness newsletter!');
    this.reset();
});
</script>

</body>
</html>
<?php
// Close the database connection
if (isset($conn)) {
    $conn->close();
}
?>
