<?php
/**
 * Medical Records Page
 * MediConnect - Smart Health Assistance Portal
 */
require_once 'config/functions.php';
requireLogin();

$userId = getCurrentUserId();
$error = '';
$success = false;

// Process file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['report_file'])) {
    $reportName = sanitize($_POST['report_name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    
    if (empty($reportName)) {
        $error = "Please provide a name for the report";
    } elseif (!isset($_FILES['report_file']) || $_FILES['report_file']['error'] !== UPLOAD_ERR_OK) {
        $error = "Please select a file to upload";
    } else {
        $uploadResult = uploadFile($_FILES['report_file'], 'uploads/reports/');
        
        if ($uploadResult['success']) {
            $conn = getDBConnection();
            if (!$conn) {
                $error = "Database connection unavailable. Please try again later.";
            } else {
                $stmt = $conn->prepare("INSERT INTO medical_reports (user_id, report_name, file_name, file_path, file_type, file_size, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
                if ($stmt) {
                    $stmt->bind_param("issssis", $userId, $reportName, $uploadResult['fileName'], $uploadResult['filePath'], $uploadResult['fileType'], $uploadResult['fileSize'], $description);
                    
                    if ($stmt->execute()) {
                        $success = true;
                        setFlashMessage('success', 'Report uploaded successfully!');
                        header("Location: records.php");
                        exit();
                    } else {
                        $error = "Failed to save report information";
                    }
                } else {
                    $error = "Failed to save report information";
                }
            }
        } else {
            $error = $uploadResult['error'];
        }
    }
}

// Get user reports
$reports = getUserReports($userId);
$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Records - MediConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'includes/navbar.php'; ?>

    <!-- Page Header -->
    <section class="bg-primary text-white py-4">
        <div class="container">
            <h1 class="mb-2"><i class="bi bi-file-medical me-2"></i>Digital Health Records</h1>
            <p class="mb-0 opacity-75">Store and manage your medical reports securely</p>
        </div>
    </section>

    <div class="container py-4">
        <?php if ($flash): ?>
            <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show">
                <?php echo htmlspecialchars($flash['message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Upload Form -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-upload me-2"></i>Upload Report</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger">
                                <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="" enctype="multipart/form-data" id="uploadForm">
                            <div class="mb-3">
                                <label for="report_name" class="form-label">Report Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="report_name" name="report_name" 
                                       placeholder="e.g., Blood Test Results" required>
                            </div>
                            <div class="mb-3">
                                <label for="report_file" class="form-label">Select File <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="report_file" name="report_file" 
                                       accept=".pdf,.jpg,.jpeg,.png" required>
                                <div class="form-text">Accepted formats: PDF, JPG, PNG (Max: 5MB)</div>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3" 
                                          placeholder="Brief description of the report..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-cloud-upload me-2"></i>Upload Report
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Storage Info -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body">
                        <h6 class="text-muted mb-3"><i class="bi bi-info-circle me-2"></i>Storage Information</h6>
                        <p class="small text-muted mb-2">
                            <i class="bi bi-shield-check text-success me-1"></i>Your files are stored securely
                        </p>
                        <p class="small text-muted mb-2">
                            <i class="bi bi-lock text-primary me-1"></i>Only you can access your records
                        </p>
                        <p class="small text-muted mb-0">
                            <i class="bi bi-cloud text-info me-1"></i>Available anytime, anywhere
                        </p>
                    </div>
                </div>
            </div>

            <!-- Reports List -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-folder me-2"></i>My Reports</h5>
                        <span class="badge bg-primary"><?php echo $reports ? $reports->num_rows : 0; ?> files</span>
                    </div>
                    <div class="card-body">
                        <?php if ($reports && $reports->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Report Name</th>
                                            <th>Type</th>
                                            <th>Size</th>
                                            <th>Upload Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($report = $reports->fetch_assoc()): ?>
                                            <tr>
                                                <td>
                                                    <i class="bi bi-file-<?php echo $report['file_type'] == 'pdf' ? 'pdf text-danger' : 'image text-primary'; ?> me-2"></i>
                                                    <?php echo htmlspecialchars($report['report_name']); ?>
                                                </td>
                                                <td><span class="badge bg-secondary"><?php echo strtoupper($report['file_type']); ?></span></td>
                                                <td><?php echo round($report['file_size'] / 1024, 2); ?> KB</td>
                                                <td><?php echo formatDate($report['upload_date']); ?></td>
                                                <td>
                                                    <a href="<?php echo htmlspecialchars($report['file_path']); ?>" 
                                                       class="btn btn-sm btn-outline-primary" target="_blank" title="View">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="<?php echo htmlspecialchars($report['file_path']); ?>" 
                                                       class="btn btn-sm btn-outline-success" download title="Download">
                                                        <i class="bi bi-download"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="bi bi-folder-x text-muted display-1"></i>
                                <h5 class="mt-3">No Reports Yet</h5>
                                <p class="text-muted">Upload your first medical report to get started.</p>
                            </div>
                        <?php endif; ?>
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
