<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header('Location: index.php'); exit; }
include '../includes/db.php';

$filter = $_GET['status'] ?? 'all';
$where = '';
if (in_array($filter, ['pending','approved','rejected'])) {
    $where = "WHERE status = '" . $conn->real_escape_string($filter) . "'";
}
$appointments = $conn->query("SELECT * FROM appointments $where ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments | PJ & Associates</title>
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
                <a href="dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
                <a href="appointments.php" class="active"><i class="fas fa-calendar-check"></i> Appointments</a>
                <a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Website</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </aside>
        <main class="admin-main">
            <div class="admin-header">
                <h1>Manage Appointments</h1>
                <div style="display:flex;gap:8px">
                    <a href="?status=all" class="filter-btn <?php echo $filter==='all'?'active':''; ?>" style="padding:8px 16px;font-size:13px">All</a>
                    <a href="?status=pending" class="filter-btn <?php echo $filter==='pending'?'active':''; ?>" style="padding:8px 16px;font-size:13px">Pending</a>
                    <a href="?status=approved" class="filter-btn <?php echo $filter==='approved'?'active':''; ?>" style="padding:8px 16px;font-size:13px">Approved</a>
                    <a href="?status=rejected" class="filter-btn <?php echo $filter==='rejected'?'active':''; ?>" style="padding:8px 16px;font-size:13px">Rejected</a>
                </div>
            </div>
            <table class="data-table">
                <thead>
                    <tr><th>#</th><th>Client</th><th>Phone</th><th>Service</th><th>Date & Time</th><th>Status</th><th>Submitted</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php $i=1; while ($row = $appointments->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['full_name']); ?></strong><br><small style="color:var(--text-muted)"><?php echo htmlspecialchars($row['email']); ?></small></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['service_type']); ?></td>
                        <td><?php echo date('M j, Y', strtotime($row['preferred_date'])); ?><br><small><?php echo date('g:i A', strtotime($row['preferred_time'])); ?></small></td>
                        <td><span class="badge badge-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                        <td><small><?php echo date('M j, Y g:i A', strtotime($row['created_at'])); ?></small></td>
                        <td>
                            <?php if ($row['status'] === 'pending'): ?>
                                <form method="POST" action="approve_action.php" style="display:inline">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" name="action" value="approve" class="action-btn approve">Approve</button>
                                    <button type="submit" name="action" value="reject" class="action-btn reject">Reject</button>
                                </form>
                            <?php else: ?>
                                <span style="color:var(--text-muted)">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>
