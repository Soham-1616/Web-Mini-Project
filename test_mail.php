<?php
require_once 'includes/mailer.php';

echo "<h2 style='font-family:Arial;text-align:center;margin-top:50px'>Testing Email...</h2>";

$mailer = getMailer();
$result = $mailer->send(
    SMTP_USER, 
    SITE_NAME, 
    ADMIN_EMAIL, 
    'Test Email from PJ & Associates', 
    '<h1 style="color:green;font-family:Arial">Email is working!</h1><p>This is a test email from your PJ & Associates website.</p>'
);

if ($result['success']) {
    echo "<p style='text-align:center;font-family:Arial;color:green;font-size:20px'>✅ Email sent successfully! Check your inbox.</p>";
} else {
    echo "<p style='text-align:center;font-family:Arial;color:red;font-size:16px'>❌ Failed: " . $result['error'] . "</p>";
}
?>
