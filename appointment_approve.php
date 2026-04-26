<?php
include 'includes/db.php';
include 'includes/mailer.php';

$token = $_GET['token'] ?? '';
$action = $_GET['action'] ?? '';

if (empty($token) || !in_array($action, ['approve', 'reject'])) {
    $result = ['status' => 'error', 'message' => 'Invalid request.'];
} else {
    // Find appointment by token
    $stmt = $conn->prepare("SELECT * FROM appointments WHERE approval_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $appointment = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    if (!$appointment) {
        $result = ['status' => 'error', 'message' => 'Appointment not found.'];
    } elseif ($appointment['status'] !== 'pending') {
        $result = ['status' => 'info', 'message' => 'This appointment has already been ' . $appointment['status'] . '.'];
    } else {
        $status = ($action === 'approve') ? 'approved' : 'rejected';
        $stmt = $conn->prepare("UPDATE appointments SET status = ?, approved_at = NOW() WHERE approval_token = ?");
        $stmt->bind_param("ss", $status, $token);
        
        if ($stmt->execute()) {
            // Send status email to client
            sendStatusEmail($appointment, $status);
            $result = ['status' => 'success', 'action' => $status, 'message' => 'Appointment has been ' . $status . ' successfully! Client has been notified via email.'];
        } else {
            $result = ['status' => 'error', 'message' => 'Failed to update. Please try again.'];
        }
        $stmt->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment <?php echo ucfirst($action); ?> | PJ & Associates</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Inter',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#0a6e6e,#1a1a2e);padding:20px}
        .card{background:#fff;border-radius:16px;padding:50px;max-width:500px;width:100%;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,.2)}
        .icon{width:80px;height:80px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:36px}
        .icon.success{background:#d1fae5;color:#059669}
        .icon.error{background:#fee2e2;color:#dc2626}
        .icon.info{background:#dbeafe;color:#2563eb}
        .icon.rejected{background:#fee2e2;color:#dc2626}
        h1{font-family:'Playfair Display',serif;font-size:1.8rem;color:#1a1a2e;margin-bottom:10px}
        p{color:#666;line-height:1.6;margin-bottom:25px}
        .btn{display:inline-block;padding:12px 30px;background:#0a6e6e;color:#fff;border-radius:8px;text-decoration:none;font-weight:600;transition:all .3s}
        .btn:hover{background:#065555}
    </style>
</head>
<body>
    <div class="card">
        <?php if ($result['status'] === 'success'): ?>
            <div class="icon <?php echo ($result['action'] === 'approved') ? 'success' : 'rejected'; ?>">
                <?php echo ($result['action'] === 'approved') ? '✓' : '✕'; ?>
            </div>
            <h1>Appointment <?php echo ucfirst($result['action']); ?></h1>
        <?php elseif ($result['status'] === 'info'): ?>
            <div class="icon info">ℹ</div>
            <h1>Already Processed</h1>
        <?php else: ?>
            <div class="icon error">!</div>
            <h1>Error</h1>
        <?php endif; ?>
        <p><?php echo $result['message']; ?></p>
        <a href="admin/dashboard.php" class="btn">Go to Dashboard</a>
    </div>
</body>
</html>
