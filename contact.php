<?php
$pageTitle = 'Contact Us';
$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        require_once __DIR__ . '/includes/db.php';
        saveContactSubmission($name, $email, $phone, $subject, $message);
        $success = true;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <section class="contact-hero">
        <div class="container">
            <h1 data-testid="text-page-title">Contact Us</h1>
            <p>We'd love to hear from you. Get in touch with our team.</p>
        </div>
    </section>

    <section class="contact-content">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info">
                    <div class="info-card">
                        <div class="info-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                        </div>
                        <h3>Call Us</h3>
                        <p>07902425261<br>Mon-Sat: 9am-6pm</p>
                    </div>

                    <div class="info-card">
                        <div class="info-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                        </div>
                        <h3>Warehouse Address</h3>
                        <p>Boylin selfstore<br>Colliery Road<br>Sheffield, S4 8AQ<br>07902425261</p>
                    </div>
                </div>

                <div class="contact-form-wrapper">
                    <?php if ($success): ?>
                    <div class="alert alert-success" data-testid="alert-success">
                        <h3>Thank you for your message!</h3>
                        <p>We've received your enquiry and will get back to you within 24 hours.</p>
                    </div>
                    <?php else: ?>
                    
                    <?php if ($error): ?>
                    <div class="alert alert-danger" data-testid="alert-error"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" class="contact-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="name">Your Name *</label>
                                <input type="text" id="name" name="name" class="form-control" required data-testid="input-name">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="email">Email Address *</label>
                                <input type="email" id="email" name="email" class="form-control" required data-testid="input-email">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" class="form-control" data-testid="input-phone">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="subject">Subject</label>
                                <select id="subject" name="subject" class="form-control" data-testid="select-subject">
                                    <option value="">Select a topic</option>
                                    <option value="sales">Sales Enquiry</option>
                                    <option value="support">Customer Support</option>
                                    <option value="delivery">Delivery Question</option>
                                    <option value="returns">Returns & Refunds</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="message">Your Message *</label>
                            <textarea id="message" name="message" class="form-control" rows="6" required data-testid="input-message"></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" data-testid="button-submit">Send Message</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
