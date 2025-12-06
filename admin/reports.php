<?php
/**
 * Admin Medical Reports Management
 * MediConnect - Smart Health Assistance Portal
 */
require_once '../config/functions.php';
requireAdmin();

// Get all reports with user info
$conn = getDBConnection();
$reports = null;
if ($conn) {
    $reports = $conn->query("
        SELECT r.*, u.name as user_name, u.email as user_email 
        FROM medical_reports r 
        JOIN users u ON r.user_id = u.id 
        ORDER BY r.upload_date DESC
    ");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Reports - MediConnect Admin</title>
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
            <div class="mb-4">
                <h2 class="mb-1">Medical Reports</h2>
                <p class="text-muted mb-0">View all uploaded medical reports</p>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">All Reports (<?php echo $reports ? $reports->num_rows : 0; ?>)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>User</th>
                                    <th>Report Name</th>
                                    <th>Type</th>
                                    <th>Size</th>
                                    <th>Upload Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($reports): ?>
                                    <?php while ($report = $reports->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $report['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($report['user_name']); ?></strong><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($report['user_email']); ?></small>
                                    </td>
                                    <td>
                                        <i class="bi bi-file-<?php echo $report['file_type'] == 'pdf' ? 'pdf text-danger' : 'image text-primary'; ?> me-1"></i>
                                        <?php echo htmlspecialchars($report['report_name']); ?>
                                    </td>
                                    <td><span class="badge bg-secondary"><?php echo strtoupper($report['file_type']); ?></span></td>
                                    <td><?php echo round($report['file_size'] / 1024, 2); ?> KB</td>
                                    <td><?php echo formatDate($report['upload_date']); ?></td>
                                    <td>
                                        <a href="../<?php echo htmlspecialchars($report['file_path']); ?>" class="btn btn-sm btn-outline-primary" target="_blank">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="../<?php echo htmlspecialchars($report['file_path']); ?>" class="btn btn-sm btn-outline-success" download>
                                            <i class="bi bi-download"></i>
                                        </a>
                                    </td>
                                </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No reports found</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/admin.js"></script>
</body>
</html>
