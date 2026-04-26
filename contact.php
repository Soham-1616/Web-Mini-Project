<?php 
$pageTitle = 'Contact'; 
include 'includes/header.php';
include 'includes/db.php';
include 'includes/mailer.php';

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        if ($stmt->execute()) {
            // Send email notification to admin
            $mailer = getMailer();
            $emailBody = "
            <html><body style='font-family:Arial,sans-serif;background:#f4f4f4;margin:0;padding:20px'>
            <div style='max-width:600px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.1)'>
                <div style='background:linear-gradient(135deg,#0a6e6e,#0d8a8a);padding:30px;text-align:center'>
                    <h1 style='color:#fff;margin:0;font-size:22px'>New Contact Message</h1>
                    <p style='color:rgba(255,255,255,0.8);margin:5px 0 0;font-size:14px'>" . SITE_NAME . "</p>
                </div>
                <div style='padding:30px'>
                    <table style='width:100%;border-collapse:collapse'>
                        <tr><td style='padding:10px 0;border-bottom:1px solid #f0f0f0;font-weight:bold;color:#555;width:100px'>Name</td><td style='padding:10px 0;border-bottom:1px solid #f0f0f0;color:#333'>" . htmlspecialchars($name) . "</td></tr>
                        <tr><td style='padding:10px 0;border-bottom:1px solid #f0f0f0;font-weight:bold;color:#555'>Email</td><td style='padding:10px 0;border-bottom:1px solid #f0f0f0;color:#333'>" . htmlspecialchars($email) . "</td></tr>
                        <tr><td style='padding:10px 0;border-bottom:1px solid #f0f0f0;font-weight:bold;color:#555'>Subject</td><td style='padding:10px 0;border-bottom:1px solid #f0f0f0;color:#333'>" . htmlspecialchars($subject) . "</td></tr>
                        <tr><td style='padding:10px 0;font-weight:bold;color:#555;vertical-align:top'>Message</td><td style='padding:10px 0;color:#333;line-height:1.6'>" . nl2br(htmlspecialchars($message)) . "</td></tr>
                    </table>
                </div>
            </div></body></html>";
            $mailer->send(SMTP_USER, SITE_NAME, ADMIN_EMAIL, "Contact: " . $subject, $emailBody);
            
            $success = 'Your message has been sent successfully! We will get back to you soon.';
        } else {
            $error = 'Something went wrong. Please try again.';
        }
        $stmt->close();
    }
}
?>

    <section class="page-hero">
        <div class="container">
            <h1>Contact Us</h1>
            <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <span>Contact</span></div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="contact-grid">
                <div>
                    <div class="section-badge">Get In Touch</div>
                    <h2 style="font-size:1.8rem;color:var(--dark);margin-bottom:15px">We'd Love to Hear From You</h2>
                    <p style="color:var(--text-light);margin-bottom:30px">Have a question or want to discuss a project? Reach out to us and our team will get back to you within 24 hours.</p>
                    
                    <div class="contact-info-cards">
                        <div class="contact-card reveal">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <h4>Head Office - Sangli</h4>
                                <p>123, Design Street, Sangli, Maharashtra - 416416</p>
                            </div>
                        </div>
                        <div class="contact-card reveal">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <h4>Branch Office - Pune</h4>
                                <p>456, Architecture Avenue, Pune, Maharashtra - 411001</p>
                            </div>
                        </div>
                        <div class="contact-card reveal">
                            <i class="fas fa-phone"></i>
                            <div>
                                <h4>Phone</h4>
                                <p>+91 92845 82172</p>
                            </div>
                        </div>
                        <div class="contact-card reveal">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <h4>Email</h4>
                                <p>sohampatil200616@gmail.com</p>
                            </div>
                        </div>
                        <div class="contact-card reveal">
                            <i class="fas fa-clock"></i>
                            <div>
                                <h4>Working Hours</h4>
                                <p>Mon - Sat: 10:00 AM - 7:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="reveal">
                    <?php if ($success): ?>
                        <div class="form-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div style="background:#fee2e2;color:#dc2626;padding:15px 20px;border-radius:10px;margin-bottom:20px;text-align:center"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" id="contact-form" style="background:#fff;padding:35px;border-radius:var(--radius);box-shadow:var(--shadow)">
                        <h3 style="font-size:1.3rem;color:var(--dark);margin-bottom:25px">Send Us a Message</h3>
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Enter your name" required>
                            <div class="form-error"></div>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
                            <div class="form-error"></div>
                        </div>
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" name="subject" class="form-control" placeholder="What is this about?" required>
                            <div class="form-error"></div>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" class="form-control" placeholder="Tell us about your project..." required></textarea>
                            <div class="form-error"></div>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center"><i class="fas fa-paper-plane"></i> Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Map -->
    <section style="padding:0">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d122270.71684814754!2d74.1240163!3d16.8523973!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc1195fc5765493%3A0x7e8ddd42e1f8b5d0!2sSangli%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1" width="100%" height="400" style="border:0;display:block" allowfullscreen loading="lazy"></iframe>
    </section>

<?php include 'includes/footer.php'; ?>
