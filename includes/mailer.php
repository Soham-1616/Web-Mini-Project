<?php
require_once __DIR__ . '/smtp.php';

// ===== MAIL CONFIGURATION =====
define('ADMIN_EMAIL', 'sohampatil200616@gmail.com');
define('SITE_NAME', 'PJ & Associates');
define('SITE_URL', 'http://localhost/Web%20Mini%20Project');
define('SMTP_USER', 'sohampatil200616@gmail.com');
define('SMTP_PASS', 'kjjohvpqxxnptipr');

function getMailer() {
    return new SmtpMailer('smtp.gmail.com', 465, SMTP_USER, SMTP_PASS);
}

function sendAppointmentNotification($appointment) {
    $approveLink = SITE_URL . "/appointment_approve.php?token=" . $appointment['approval_token'] . "&action=approve";
    $rejectLink = SITE_URL . "/appointment_approve.php?token=" . $appointment['approval_token'] . "&action=reject";
    
    $body = "
    <html><body style='font-family:Arial,sans-serif;background:#f4f4f4;margin:0;padding:20px'>
    <div style='max-width:600px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.1)'>
        <div style='background:linear-gradient(135deg,#0a6e6e,#0d8a8a);padding:30px;text-align:center'>
            <h1 style='color:#fff;margin:0;font-size:22px'>New Appointment Request</h1>
            <p style='color:rgba(255,255,255,0.8);margin:5px 0 0;font-size:14px'>" . SITE_NAME . "</p>
        </div>
        <div style='padding:30px'>
            <table style='width:100%;border-collapse:collapse'>
                <tr><td style='padding:10px 0;border-bottom:1px solid #f0f0f0;font-weight:bold;color:#555;width:130px'>Name</td><td style='padding:10px 0;border-bottom:1px solid #f0f0f0;color:#333'>" . htmlspecialchars($appointment['full_name']) . "</td></tr>
                <tr><td style='padding:10px 0;border-bottom:1px solid #f0f0f0;font-weight:bold;color:#555'>Email</td><td style='padding:10px 0;border-bottom:1px solid #f0f0f0;color:#333'>" . htmlspecialchars($appointment['email']) . "</td></tr>
                <tr><td style='padding:10px 0;border-bottom:1px solid #f0f0f0;font-weight:bold;color:#555'>Phone</td><td style='padding:10px 0;border-bottom:1px solid #f0f0f0;color:#333'>" . htmlspecialchars($appointment['phone']) . "</td></tr>
                <tr><td style='padding:10px 0;border-bottom:1px solid #f0f0f0;font-weight:bold;color:#555'>Service</td><td style='padding:10px 0;border-bottom:1px solid #f0f0f0;color:#333'>" . htmlspecialchars($appointment['service_type']) . "</td></tr>
                <tr><td style='padding:10px 0;border-bottom:1px solid #f0f0f0;font-weight:bold;color:#555'>Date</td><td style='padding:10px 0;border-bottom:1px solid #f0f0f0;color:#333'>" . date('F j, Y', strtotime($appointment['preferred_date'])) . "</td></tr>
                <tr><td style='padding:10px 0;font-weight:bold;color:#555'>Time</td><td style='padding:10px 0;color:#333'>" . date('g:i A', strtotime($appointment['preferred_time'])) . "</td></tr>
            </table>
        </div>
        <div style='text-align:center;padding:20px 30px 30px'>
            <a href='" . $approveLink . "' style='display:inline-block;padding:14px 35px;background:#10b981;color:#fff;border-radius:8px;text-decoration:none;font-weight:bold;margin:0 8px'>Approve</a>
            <a href='" . $rejectLink . "' style='display:inline-block;padding:14px 35px;background:#ef4444;color:#fff;border-radius:8px;text-decoration:none;font-weight:bold;margin:0 8px'>Reject</a>
        </div>
    </div></body></html>";
    
    $mailer = getMailer();
    $result = $mailer->send(SMTP_USER, SITE_NAME, ADMIN_EMAIL, "New Appointment - " . $appointment['full_name'], $body);
    return $result['success'];
}

function sendStatusEmail($appointment, $status) {
    $statusText = ($status === 'approved') ? 'Approved' : 'Not Available';
    $statusColor = ($status === 'approved') ? '#10b981' : '#ef4444';
    $statusMsg = ($status === 'approved') 
        ? "Your appointment has been confirmed for <b>" . date('F j, Y', strtotime($appointment['preferred_date'])) . "</b> at <b>" . date('g:i A', strtotime($appointment['preferred_time'])) . "</b>."
        : "Your requested slot is not available. Please book another time.";
    
    $body = "
    <html><body style='font-family:Arial,sans-serif;background:#f4f4f4;margin:0;padding:20px'>
    <div style='max-width:600px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.1)'>
        <div style='background:linear-gradient(135deg,#0a6e6e,#0d8a8a);padding:30px;text-align:center'>
            <h1 style='color:#fff;margin:0;font-size:22px'>" . SITE_NAME . "</h1>
        </div>
        <div style='padding:30px;text-align:center'>
            <p style='color:#333;font-size:18px'>Hello, " . htmlspecialchars($appointment['full_name']) . "</p>
            <div style='display:inline-block;padding:10px 30px;border-radius:50px;font-weight:bold;color:#fff;background:" . $statusColor . ";margin:15px 0'>" . $statusText . "</div>
            <p style='color:#555;font-size:15px;line-height:1.7'>" . $statusMsg . "</p>
        </div>
    </div></body></html>";
    
    $mailer = getMailer();
    $result = $mailer->send(SMTP_USER, SITE_NAME, $appointment['email'], "Appointment " . ucfirst($status) . " - " . SITE_NAME, $body);
    return $result['success'];
}
?>
