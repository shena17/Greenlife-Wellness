<?php
$page_title = 'Contact Us';
include_once '../includes/header.php';
?>

<div class="container" style="padding-top: 120px;">
    <h1 class="page-title animate-on-load">Get in Touch</h1>
     <p class="text-secondary animate-on-load" style="text-align: center; max-width: 700px; margin: 0 auto var(--gap-large);">
        We're here to answer any questions you may have. Reach out to us and we'll respond as soon as we can.
    </p>

    <div class="card animate-on-load" style="max-width: 700px; margin: 0 auto;">
        <div class="card__content" style="text-align: center;">
            <h3>Our Address</h3>
            <p class="text-secondary">123 Wellness Lane, Colombo 07, Sri Lanka</p>

            <h3 style="margin-top: var(--gap-medium);">Email Us</h3>
            <p class="text-secondary"><a href="mailto:contact@greenlife.com" style="color: var(--accent-tertiary);">contact@greenlife.com</a></p>

            <h3 style="margin-top: var(--gap-medium);">Call Us</h3>
            <p class="text-secondary">+94 11 234 5678</p>

            <hr style="border-color: rgba(255,255,255,0.1); margin: var(--gap-large) 0;">

            <p>For specific service inquiries or to ask a question to one of our therapists, please log in and use our secure inquiry form.</p>
            <div style="margin-top: var(--gap-medium);">
                 <a href="<?php echo base_url('public/login.php'); ?>" class="btn btn--primary">Client Login & Inquiry</a>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>