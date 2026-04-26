<?php
// Temporary script to fix admin password
$conn = new mysqli('127.0.0.1', 'root', '', 'pj_associates', 3307);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Delete old admin and re-insert with proper hash
$conn->query("DELETE FROM admin_users WHERE username = 'admin'");
$hash = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO admin_users (username, password) VALUES ('admin', ?)");
$stmt->bind_param("s", $hash);
$stmt->execute();

echo "<h2 style='font-family:Arial;color:green;text-align:center;margin-top:50px'>✅ Admin password reset successfully!</h2>";
echo "<p style='text-align:center;font-family:Arial'>Login: <b>admin</b> / <b>admin123</b></p>";
echo "<p style='text-align:center'><a href='admin/index.php'>Go to Admin Login →</a></p>";
$conn->close();
?>
