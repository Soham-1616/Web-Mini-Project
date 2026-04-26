<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header('Location: index.php'); exit; }
include '../includes/db.php';

$total = $conn->query("SELECT COUNT(*) as c FROM appointments")->fetch_assoc()['c'];
$pending = $conn->query("SELECT COUNT(*) as c FROM appointments WHERE status='pending'")->fetch_assoc()['c'];
$approved = $conn->query("SELECT COUNT(*) as c FROM appointments WHERE status='approved'")->fetch_assoc()['c'];
$rejected = $conn->query("SELECT COUNT(*) as c FROM appointments WHERE status='rejected'")->fetch_assoc()['c'];
$messages = $conn->query("SELECT COUNT(*) as c FROM contact_messages")->fetch_assoc()['c'];
$recent = $conn->query("SELECT * FROM appointments ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | PJ & Associates</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="sidebar-logo">
                <div style="display:flex;align-items:center;gap:10px">
                    <div class="logo-icon" style="width:40px;height:40px;font-size:12px"><span>PJ</span></div>
                    <div><div style="font-weight:700;font-size:14px">PJ & Associates</div><div style="font-size:11px;opacity:.6">Admin Panel</div></div>
                </div>
            </div>
            <div class="sidebar-menu">
                <a href="dashboard.php" class="active"><i class="fas fa-th-large"></i> Dashboard</a>
                <a href="appointments.php"><i class="fas fa-calendar-check"></i> Appointments</a>
                <a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Website</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </aside>
        <main class="admin-main">
            <div class="admin-header">
                <h1>Dashboard</h1>
                <span style="color:var(--text-light);font-size:14px">Welcome, Admin</span>
            </div>
            <div class="stat-cards">
                <div class="stat-card">
                    <h3><?php echo $total; ?></h3>
                    <p><i class="fas fa-calendar" style="color:var(--primary)"></i> Total Appointments</p>
                </div>
                <div class="stat-card">
                    <h3 style="color:#d97706"><?php echo $pending; ?></h3>
                    <p><i class="fas fa-clock" style="color:#d97706"></i> Pending</p>
                </div>
                <div class="stat-card">
                    <h3 style="color:#059669"><?php echo $approved; ?></h3>
                    <p><i class="fas fa-check-circle" style="color:#059669"></i> Approved</p>
                </div>
                <div class="stat-card">
                    <h3 style="color:#dc2626"><?php echo $rejected; ?></h3>
                    <p><i class="fas fa-times-circle" style="color:#dc2626"></i> Rejected</p>
                </div>
            </div>

            <h2 style="font-size:1.2rem;margin-bottom:15px;color:var(--dark)">Recent Appointments</h2>
            <table class="data-table">
                <thead>
                    <tr><th>Name</th><th>Service</th><th>Date</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php while ($row = $recent->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['full_name']); ?></strong><br><small style="color:var(--text-muted)"><?php echo htmlspecialchars($row['email']); ?></small></td>
                        <td><?php echo htmlspecialchars($row['service_type']); ?></td>
                        <td><?php echo date('M j, Y', strtotime($row['preferred_date'])); ?><br><small><?php echo date('g:i A', strtotime($row['preferred_time'])); ?></small></td>
                        <td><span class="badge badge-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                        <td>
                            <?php if ($row['status'] === 'pending'): ?>
                                <form method="POST" action="approve_action.php" style="display:inline">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" name="action" value="approve" class="action-btn approve">Approve</button>
                                    <button type="submit" name="action" value="reject" class="action-btn reject">Reject</button>
                                </form>
                            <?php else: ?>
                                <span style="color:var(--text-muted);font-size:13px">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if ($total == 0): ?>
                    <tr><td colspan="5" style="text-align:center;padding:30px;color:var(--text-muted)">No appointments yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>
