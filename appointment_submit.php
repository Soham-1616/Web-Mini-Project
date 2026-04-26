<?php
session_start();
include 'includes/db.php';
include 'includes/mailer.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: appointment.php');
    exit;
}

$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$service_type = trim($_POST['service_type'] ?? '');
$preferred_date = trim($_POST['preferred_date'] ?? '');
$preferred_time = trim($_POST['preferred_time'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validation
$errors = [];
if (empty($full_name)) $errors[] = 'Full name is required.';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
if (empty($phone)) $errors[] = 'Phone number is required.';
if (empty($service_type)) $errors[] = 'Please select a service.';
if (empty($preferred_date)) $errors[] = 'Preferred date is required.';
if (empty($preferred_time)) $errors[] = 'Preferred time is required.';

if (!empty($errors)) {
    $_SESSION['appointment_error'] = implode(' ', $errors);
    header('Location: appointment.php');
    exit;
}

// Generate unique approval token
$approval_token = bin2hex(random_bytes(32));

// Insert into database
$stmt = $conn->prepare("INSERT INTO appointments (full_name, email, phone, service_type, preferred_date, preferred_time, message, approval_token) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssss", $full_name, $email, $phone, $service_type, $preferred_date, $preferred_time, $message, $approval_token);

if ($stmt->execute()) {
    // Send email to admin
    $appointment = [
        'full_name' => $full_name,
        'email' => $email,
        'phone' => $phone,
        'service_type' => $service_type,
        'preferred_date' => $preferred_date,
        'preferred_time' => $preferred_time,
        'message' => $message,
        'approval_token' => $approval_token
    ];
    sendAppointmentNotification($appointment);
    
    $_SESSION['appointment_success'] = true;
    $_SESSION['appointment_email'] = $email;
    header('Location: appointment_status.php?submitted=1&email=' . urlencode($email));
} else {
    $_SESSION['appointment_error'] = 'Something went wrong. Please try again.';
    header('Location: appointment.php');
}

$stmt->close();
$conn->close();
?>
