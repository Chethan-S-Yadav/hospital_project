<?php
/**
 * Admin Appointments Management
 * MediConnect - Smart Health Assistance Portal
 */
require_once '../config/functions.php';
requireAdmin();

$error = '';
$success = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $id = intval($_POST['id'] ?? 0);
    
    if ($action === 'update_status') {
        $status = sanitize($_POST['status'] ?? '');
        $notes = sanitize($_POST['notes'] ?? '');
        
        $conn = getDBConnection();
        if (!$conn) {
            $error = "Database connection unavailable. Please try again later.";
        } else {
            $stmt = $conn->prepare("UPDATE appointments SET status = ?, notes = ? WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("ssi", $status, $notes, $id);
                
                if ($stmt->execute()) {
                    $success = "Appointment status updated successfully!";
                } else {
                    $error = "Failed to update appointment";
                }
            } else {
                $error = "Failed to update appointment";
            }
        }
    }
}

// Filter by status
$statusFilter = isset($_GET['status']) ? sanitize($_GET['status']) : '';

$conn = getDBConnection();
$appointments = null;

if ($conn) {
    $sql = "SELECT a.*, u.name as user_name, u.email as user_email, u.phone as user_phone, 
            h.name as hospital_name, h.address as hospital_address 
            FROM appointments a 
            JOIN users u ON a.user_id = u.id 
            JOIN hospitals h ON a.hospital_id = h.id";

    if ($statusFilter) {
        $sql .= " WHERE a.status = '$statusFilter'";
    }

    $sql .= " ORDER BY a.created_at DESC";
    $appointments = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments - MediConnect Admin</title>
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-1">Appointments Management</h2>
                    <p class="text-muted mb-0">View and manage appointment bookings</p>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo htmlspecialchars($success); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Filter Tabs -->
            <ul class="nav nav-tabs mb-4">
                <li class="nav-item">
                    <a class="nav-link <?php echo !$statusFilter ? 'active' : ''; ?>" href="appointments.php">All</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $statusFilter == 'pending' ? 'active' : ''; ?>" href="appointments.php?status=pending">Pending</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $statusFilter == 'approved' ? 'active' : ''; ?>" href="appointments.php?status=approved">Approved</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $statusFilter == 'rejected' ? 'active' : ''; ?>" href="appointments.php?status=rejected">Rejected</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $statusFilter == 'completed' ? 'active' : ''; ?>" href="appointments.php?status=completed">Completed</a>
                </li>
            </ul>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Patient</th>
                                    <th>Hospital</th>
                                    <th>Date & Time</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($appointments): ?>
                                    <?php while ($apt = $appointments->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $apt['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($apt['user_name']); ?></strong><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($apt['user_email']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($apt['hospital_name']); ?></td>
                                    <td>
                                        <?php echo formatDate($apt['appointment_date']); ?><br>
                                        <small class="text-muted"><?php echo formatTime($apt['appointment_time']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars(substr($apt['reason'], 0, 50)); ?>...</td>
                                    <td>
                                        <span class="badge <?php echo getStatusBadgeClass($apt['status']); ?>">
                                            <?php echo ucfirst($apt['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewAppointment(<?php echo htmlspecialchars(json_encode($apt)); ?>)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <?php if ($apt['status'] == 'pending'): ?>
                                        <button class="btn btn-sm btn-outline-success" onclick="updateStatus(<?php echo $apt['id']; ?>, 'approved')">
                                            <i class="bi bi-check"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="updateStatus(<?php echo $apt['id']; ?>, 'rejected')">
                                            <i class="bi bi-x"></i>
                                        </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No appointments found</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View Appointment Modal -->
    <div class="modal fade" id="viewAppointmentModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Appointment Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary">Patient Information</h6>
                            <p><strong>Name:</strong> <span id="view_patient_name"></span></p>
                            <p><strong>Email:</strong> <span id="view_patient_email"></span></p>
                            <p><strong>Phone:</strong> <span id="view_patient_phone"></span></p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary">Appointment Details</h6>
                            <p><strong>Hospital:</strong> <span id="view_hospital"></span></p>
                            <p><strong>Date:</strong> <span id="view_date"></span></p>
                            <p><strong>Time:</strong> <span id="view_time"></span></p>
                            <p><strong>Status:</strong> <span id="view_status"></span></p>
                        </div>
                    </div>
                    <hr>
                    <h6 class="text-primary">Reason for Visit</h6>
                    <p id="view_reason"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Status Modal -->
    <div class="modal fade" id="updateStatusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Appointment Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="id" id="status_apt_id">
                    <input type="hidden" name="status" id="status_value">
                    <div class="modal-body">
                        <p>Are you sure you want to <strong id="status_action_text"></strong> this appointment?</p>
                        <div class="mb-3">
                            <label class="form-label">Notes (Optional)</label>
                            <textarea class="form-control" name="notes" rows="3" placeholder="Add any notes..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="status_submit_btn">Confirm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/admin.js"></script>
    <script>
        function viewAppointment(apt) {
            document.getElementById('view_patient_name').textContent = apt.user_name;
            document.getElementById('view_patient_email').textContent = apt.user_email;
            document.getElementById('view_patient_phone').textContent = apt.user_phone;
            document.getElementById('view_hospital').textContent = apt.hospital_name;
            document.getElementById('view_date').textContent = apt.appointment_date;
            document.getElementById('view_time').textContent = apt.appointment_time;
            document.getElementById('view_status').innerHTML = '<span class="badge bg-' + getStatusClass(apt.status) + '">' + apt.status.charAt(0).toUpperCase() + apt.status.slice(1) + '</span>';
            document.getElementById('view_reason').textContent = apt.reason;
            new bootstrap.Modal(document.getElementById('viewAppointmentModal')).show();
        }

        function updateStatus(id, status) {
            document.getElementById('status_apt_id').value = id;
            document.getElementById('status_value').value = status;
            document.getElementById('status_action_text').textContent = status;
            document.getElementById('status_submit_btn').className = 'btn btn-' + (status === 'approved' ? 'success' : 'danger');
            new bootstrap.Modal(document.getElementById('updateStatusModal')).show();
        }

        function getStatusClass(status) {
            switch(status) {
                case 'approved': case 'completed': return 'success';
                case 'pending': return 'warning';
                case 'rejected': return 'danger';
                default: return 'secondary';
            }
        }
    </script>
</body>
</html>
