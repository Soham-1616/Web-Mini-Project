<?php 
$pageTitle = 'Appointment Status'; 
include 'includes/header.php';
include 'includes/db.php';

$appointments = [];
$searched = false;

if (isset($_GET['email']) && !empty($_GET['email'])) {
    $searched = true;
    $email = trim($_GET['email']);
    $stmt = $conn->prepare("SELECT full_name, service_type, preferred_date, preferred_time, status, created_at FROM appointments WHERE email = ? ORDER BY created_at DESC");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $appointments[] = $row;
    }
    $stmt->close();
}
$submitted = isset($_GET['submitted']);
?>

    <section class="page-hero">
        <div class="container">
            <h1>Appointment Status</h1>
            <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <span>Status</span></div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="appointment-wrapper reveal">
                <?php if ($submitted): ?>
                    <div class="form-success" style="margin-bottom:25px">
                        <i class="fas fa-check-circle"></i> Your appointment request has been submitted successfully! You will receive a confirmation email once approved.
                    </div>
                <?php endif; ?>

                <div style="text-align:center;margin-bottom:30px">
                    <div class="section-badge">Track Status</div>
                    <h3 style="margin-top:10px">Check Your Appointment Status</h3>
                    <p style="color:var(--text-light);font-size:14px">Enter the email you used while booking to see your appointments.</p>
                </div>

                <form method="GET" style="display:flex;gap:15px;margin-bottom:30px">
                    <input type="email" name="email" class="form-control" placeholder="Enter your email address" value="<?php echo htmlspecialchars($_GET['email'] ?? ''); ?>" required style="flex:1">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Check</button>
                </form>

                <?php if ($searched && !empty($appointments)): ?>
                    <div style="overflow-x:auto">
                        <table class="data-table" style="box-shadow:none">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Service</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($appointments as $apt): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($apt['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($apt['service_type']); ?></td>
                                    <td><?php echo date('M j, Y', strtotime($apt['preferred_date'])); ?></td>
                                    <td><?php echo date('g:i A', strtotime($apt['preferred_time'])); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $apt['status']; ?>">
                                            <?php echo ucfirst($apt['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php elseif ($searched): ?>
                    <div style="text-align:center;padding:30px;color:var(--text-light)">
                        <i class="fas fa-inbox" style="font-size:48px;color:#ddd;display:block;margin-bottom:15px"></i>
                        <p>No appointments found for this email address.</p>
                    </div>
                <?php endif; ?>

                <div style="text-align:center;margin-top:25px">
                    <a href="appointment.php" class="btn btn-primary"><i class="fas fa-plus"></i> Book New Appointment</a>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
