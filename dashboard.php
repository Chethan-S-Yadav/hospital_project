<?php
/**
 * User Dashboard
 * MediConnect - Smart Health Assistance Portal
 */
require_once 'config/functions.php';
requireLogin();

$userId = getCurrentUserId();
$user = getUserById($userId);

// Get user statistics
$appointmentCount = countRecords('appointments', "user_id = $userId");
$pendingAppointments = countRecords('appointments', "user_id = $userId AND status = 'pending'");
$reportCount = countRecords('medical_reports', "user_id = $userId");

// Get recent appointments
$conn = getDBConnection();
$appointments = null;
if ($conn) {
    $recentAppointments = $conn->prepare("
        SELECT a.*, h.name as hospital_name 
        FROM appointments a 
        JOIN hospitals h ON a.hospital_id = h.id 
        WHERE a.user_id = ? 
        ORDER BY a.created_at DESC 
        LIMIT 5
    ");
    if ($recentAppointments) {
        $recentAppointments->bind_param("i", $userId);
        $recentAppointments->execute();
        $appointments = $recentAppointments->get_result();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - MediConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'includes/navbar.php'; ?>

    <div class="container py-4">
        <!-- Welcome Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-primary text-white border-0 shadow">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="mb-2">Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</h2>
                                <p class="mb-0 opacity-75">Manage your health records, appointments, and more from your dashboard.</p>
                            </div>
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <a href="appointment.php" class="btn btn-warning btn-lg">
                                    <i class="bi bi-calendar-plus me-2"></i>Book Appointment
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                                    <i class="bi bi-calendar-check text-primary fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="mb-0"><?php echo $appointmentCount; ?></h3>
                                <p class="text-muted mb-0">Total Appointments</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                                    <i class="bi bi-clock text-warning fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="mb-0"><?php echo $pendingAppointments; ?></h3>
                                <p class="text-muted mb-0">Pending Approvals</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                                    <i class="bi bi-file-medical text-success fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="mb-0"><?php echo $reportCount; ?></h3>
                                <p class="text-muted mb-0">Medical Reports</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Quick Actions -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0"><i class="bi bi-lightning me-2"></i>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="appointment.php" class="btn btn-outline-primary text-start">
                                <i class="bi bi-calendar-plus me-2"></i>Book New Appointment
                            </a>
                            <a href="hospitals.php" class="btn btn-outline-success text-start">
                                <i class="bi bi-hospital me-2"></i>Find Hospitals
                            </a>
                            <a href="records.php" class="btn btn-outline-info text-start">
                                <i class="bi bi-upload me-2"></i>Upload Medical Report
                            </a>
                            <a href="symptoms.php" class="btn btn-outline-warning text-start">
                                <i class="bi bi-clipboard2-pulse me-2"></i>Check Symptoms
                            </a>
                            <a href="emergency.php" class="btn btn-outline-danger text-start">
                                <i class="bi bi-telephone me-2"></i>Emergency Numbers
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Appointments -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-calendar-event me-2"></i>Recent Appointments</h5>
                        <a href="my-appointments.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if ($appointments && $appointments->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Hospital</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($apt = $appointments->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($apt['hospital_name']); ?></td>
                                                <td><?php echo formatDate($apt['appointment_date']); ?></td>
                                                <td><?php echo formatTime($apt['appointment_time']); ?></td>
                                                <td>
                                                    <span class="badge <?php echo getStatusBadgeClass($apt['status']); ?>">
                                                        <?php echo ucfirst($apt['status']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="bi bi-calendar-x text-muted display-4"></i>
                                <p class="text-muted mt-2">No appointments yet</p>
                                <a href="appointment.php" class="btn btn-primary">Book Your First Appointment</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Information -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0"><i class="bi bi-person-circle me-2"></i>Profile Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <p class="mb-1 text-muted">Full Name</p>
                                <p class="fw-bold"><?php echo htmlspecialchars($user['name']); ?></p>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-1 text-muted">Email Address</p>
                                <p class="fw-bold"><?php echo htmlspecialchars($user['email']); ?></p>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-1 text-muted">Phone Number</p>
                                <p class="fw-bold"><?php echo htmlspecialchars($user['phone']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
