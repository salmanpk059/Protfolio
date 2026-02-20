<?php 
$page_title = 'Contact';
$root = '../';
include '../includes/header.php';

$form_submitted = false;
$form_error = false;
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');

    if (!empty($name) && !empty($email) && !empty($message)) {
        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $form_error = true;
            $error_message = 'Please enter a valid email address.';
        } else {
            // Include PHPMailer
            require_once '../includes/mailer.php';
            
            // Send email using PHPMailer
            $result = sendContactEmail($name, $email, $message);
            
            if ($result === true) {
                $form_submitted = true;
            } else {
                $form_error = true;
                $error_message = 'Failed to send message: ' . $result;
            }
        }
    } else {
        $form_error = true;
        $error_message = 'Please fill in all fields to submit the form.';
    }
}

function sanitize_input($data) {
    return htmlspecialchars(trim($data));
}
?>
<main>
    <?php include '../includes/nav.php'; ?>
    
    <div class="container">
        <section class="contact-page">
            <div class="contact-wrapper">
                <!-- Left Side - Contact Info -->
                <div class="contact-info-section">
                    <span class="contact-badge">GET IN TOUCH</span>
                    <h1 class="contact-main-title">Let's Work Together.</h1>
                    
                    <p class="contact-intro">
                        Have a project in mind, a question about my work, or just want to connect? 
                        Feel free to reach out.<br>
                        I'm currently open to freelance and internship roles.
                    </p>

                    <div class="contact-details">
                        <div class="contact-detail-item">
                            <div class="contact-icon">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 3h14v14H3V3z" stroke="currentColor" stroke-width="2"/>
                                    <path d="M3 3l7 7 7-7" stroke="currentColor" stroke-width="2"/>
                                </svg>
                            </div>
                            <div>
                                <h3>EMAIL ME</h3>
                                <a href="mailto:salmanpk059@gmail.com" class="contact-detail-link">salmanpk059@gmail.com</a>
                            </div>
                        </div>

                        <div class="contact-detail-item">
                            <div class="contact-icon">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10 10c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z" fill="currentColor"/>
                                    <path d="M10 2C6.13 2 3 5.13 3 9c0 5.25 7 11 7 11s7-5.75 7-11c0-3.87-3.13-7-7-7z" stroke="currentColor" stroke-width="2"/>
                                </svg>
                            </div>
                            <div>
                                <h3>LOCATION</h3>
                                <p class="contact-detail-link">Pakistan (Available Remote)</p>
                            </div>
                        </div>
                    </div>

                    <div class="contact-socials">
                        <h3>SOCIALS</h3>
                        <div class="contact-social-links">
                            <a href="#" class="contact-social-link">LinkedIn</a>
                            <a href="#" class="contact-social-link">GitHub</a>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Contact Form -->
                <div class="contact-form-section">
                    <h2 class="form-title">Send a Message</h2>
                    
                    <form class="modern-contact-form" method="POST">
                        <?php if ($form_submitted): ?>
                            <div class="form-success">
                                ✓ Thank you! Your message has been sent successfully. I'll get back to you soon!
                            </div>
                        <?php elseif ($form_error): ?>
                            <div class="form-error">
                                ⚠ <?php echo $error_message; ?>
                            </div>
                        <?php endif; ?>

                        <div class="form-field">
                            <label for="name">NAME</label>
                            <input type="text" id="name" name="name" placeholder="Your Full Name" required>
                        </div>

                        <div class="form-field">
                            <label for="email">EMAIL ADDRESS</label>
                            <input type="email" id="email" name="email" placeholder="hello@example.com" required>
                        </div>

                        <div class="form-field">
                            <label for="message">MESSAGE</label>
                            <textarea id="message" name="message" placeholder="Tell me about your project..." rows="6" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-submit">Send Message</button>
                    </form>
                </div>
            </div>
        </section>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
