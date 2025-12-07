<?php
/**
 * My Appointments Page
 * MediConnect - Smart Health Assistance Portal
 */
require_once 'config/functions.php';
requireLogin();

$userId = getCurrentUserId();
$appointments = getUserAppointments($userId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - MediConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'includes/navbar.php'; ?>

    <!-- Page Header -->
    <section class="bg-primary text-white py-4">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="mb-2"><i class="bi bi-calendar-event me-2"></i>My Appointments</h1>
                    <p class="mb-0 opacity-75">View and manage your appointment bookings</p>
                </div>
                <a href="appointment.php" class="btn btn-warning">
                    <i class="bi bi-plus-lg me-1"></i>New Appointment
                </a>
            </div>
        </div>
    </section>

    <div class="container py-4">
        <?php if ($appointments && $appointments->num_rows > 0): ?>
            <div class="row g-4">
                <?php while ($apt = $appointments->fetch_assoc()): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                <span class="badge <?php echo getStatusBadgeClass($apt['status']); ?> fs-6">
                                    <?php echo ucfirst($apt['status']); ?>
                                </span>
                                <small class="text-muted">#APT<?php echo str_pad($apt['id'], 5, '0', STR_PAD_LEFT); ?></small>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="bi bi-hospital me-2 text-primary"></i>
                                    <?php echo htmlspecialchars($apt['hospital_name']); ?>
                                </h5>
                                <p class="card-text text-muted mb-2">
                                    <i class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars($apt['hospital_address']); ?>
                                </p>
                                <hr>
                                <div class="row">
                                    <div class="col-6">
                                        <p class="mb-1 text-muted small">Date</p>
                                        <p class="mb-0 fw-bold">
                                            <i class="bi bi-calendar me-1"></i>
                                            <?php echo formatDate($apt['appointment_date']); ?>
                                        </p>
                                    </div>
                                    <div class="col-6">
                                        <p class="mb-1 text-muted small">Time</p>
                                        <p class="mb-0 fw-bold">
                                            <i class="bi bi-clock me-1"></i>
                                            <?php echo formatTime($apt['appointment_time']); ?>
                                        </p>
                                    </div>
                                </div>
                                <hr>
                                <p class="mb-1 text-muted small">Reason</p>
                                <p class="mb-0"><?php echo htmlspecialchars(substr($apt['reason'], 0, 100)); ?>...</p>
                            </div>
                            <div class="card-footer bg-transparent border-0">
                                <a href="tel:<?php echo htmlspecialchars($apt['hospital_phone']); ?>" class="btn btn-outline-primary btn-sm w-100">
                                    <i class="bi bi-telephone me-1"></i>Call Hospital
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-calendar-x text-muted display-1"></i>
                    <h4 class="mt-3">No Appointments Yet</h4>
                    <p class="text-muted">You haven't booked any appointments. Start by finding a hospital and booking your first visit.</p>
                    <a href="appointment.php" class="btn btn-primary">Book Your First Appointment</a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
