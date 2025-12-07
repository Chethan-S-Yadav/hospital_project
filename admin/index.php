<?php
/**
 * Admin Dashboard
 * MediConnect - Smart Health Assistance Portal
 */
require_once '../config/functions.php';
requireAdmin();

// Get statistics
$totalUsers = countRecords('users');
$totalHospitals = countRecords('hospitals');
$totalAppointments = countRecords('appointments');
$pendingAppointments = countRecords('appointments', "status = 'pending'");
$totalReports = countRecords('medical_reports');

// Recent appointments
$conn = getDBConnection();
$recentAppointments = null;
$recentUsers = null;

if ($conn) {
    $recentAppointments = $conn->query("
        SELECT a.*, u.name as user_name, h.name as hospital_name 
        FROM appointments a 
        JOIN users u ON a.user_id = u.id 
        JOIN hospitals h ON a.hospital_id = h.id 
        ORDER BY a.created_at DESC 
        LIMIT 5
    ");
    
    // Recent users
    $recentUsers = $conn->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MediConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <div class="admin-content">
        <?php include 'includes/header.php'; ?>

        <div class="container-fluid py-4">
            <!-- Welcome -->
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="mb-1">Dashboard</h2>
                    <p class="text-muted">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-6 col-xl-3">
                    <div class="card border-0 shadow-sm bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white-50">Total Users</h6>
                                    <h2 class="mb-0"><?php echo $totalUsers; ?></h2>
                                </div>
                                <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                                    <i class="bi bi-people fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="card border-0 shadow-sm bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white-50">Hospitals</h6>
                                    <h2 class="mb-0"><?php echo $totalHospitals; ?></h2>
                                </div>
                                <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                                    <i class="bi bi-hospital fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="card border-0 shadow-sm bg-warning text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="opacity-75">Appointments</h6>
                                    <h2 class="mb-0"><?php echo $totalAppointments; ?></h2>
                                </div>
                                <div class="bg-dark bg-opacity-25 p-3 rounded-circle">
                                    <i class="bi bi-calendar-check fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="card border-0 shadow-sm bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white-50">Medical Reports</h6>
                                    <h2 class="mb-0"><?php echo $totalReports; ?></h2>
                                </div>
                                <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                                    <i class="bi bi-file-medical fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Alert -->
            <?php if ($pendingAppointments > 0): ?>
            <div class="alert alert-warning d-flex align-items-center mb-4">
                <i class="bi bi-exclamation-triangle me-2 fs-5"></i>
                <div>
                    You have <strong><?php echo $pendingAppointments; ?></strong> pending appointment(s) awaiting approval.
                    <a href="appointments.php?status=pending" class="alert-link ms-2">Review Now</a>
                </div>
            </div>
            <?php endif; ?>

            <div class="row g-4">
                <!-- Recent Appointments -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Recent Appointments</h5>
                            <a href="appointments.php" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Patient</th>
                                            <th>Hospital</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($recentAppointments): ?>
                                            <?php while ($apt = $recentAppointments->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($apt['user_name']); ?></td>
                                            <td><?php echo htmlspecialchars($apt['hospital_name']); ?></td>
                                            <td><?php echo formatDate($apt['appointment_date']); ?></td>
                                            <td>
                                                <span class="badge <?php echo getStatusBadgeClass($apt['status']); ?>">
                                                    <?php echo ucfirst($apt['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="appointments.php?action=view&id=<?php echo $apt['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">No appointments found</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Users -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Recent Users</h5>
                            <a href="users.php" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <?php if ($recentUsers): ?>
                                    <?php while ($user = $recentUsers->fetch_assoc()): ?>
                                <li class="list-group-item d-flex align-items-center px-0">
                                    <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-3">
                                        <i class="bi bi-person text-primary"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0"><?php echo htmlspecialchars($user['name']); ?></h6>
                                        <small class="text-muted"><?php echo htmlspecialchars($user['email']); ?></small>
                                    </div>
                                </li>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                <li class="list-group-item text-center text-muted">No users found</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/admin.js"></script>
</body>
</html>
