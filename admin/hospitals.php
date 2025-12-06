<?php
/**
 * Admin Hospitals Management
 * MediConnect - Smart Health Assistance Portal
 */
require_once '../config/functions.php';
requireAdmin();

$error = '';
$success = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $name = sanitize($_POST['name'] ?? '');
        $address = sanitize($_POST['address'] ?? '');
        $city = sanitize($_POST['city'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $category = sanitize($_POST['category'] ?? '');
        
        if (empty($name) || empty($address) || empty($city) || empty($phone) || empty($category)) {
            $error = "All fields are required";
        } else {
            $conn = getDBConnection();
            if (!$conn) {
                $error = "Database connection unavailable. Please try again later.";
            } else {
                $stmt = $conn->prepare("INSERT INTO hospitals (name, address, city, phone, category) VALUES (?, ?, ?, ?, ?)");
                if ($stmt) {
                    $stmt->bind_param("sssss", $name, $address, $city, $phone, $category);
                    
                    if ($stmt->execute()) {
                        $success = "Hospital added successfully!";
                    } else {
                        $error = "Failed to add hospital";
                    }
                } else {
                    $error = "Failed to add hospital";
                }
            }
        }
    } elseif ($action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $name = sanitize($_POST['name'] ?? '');
        $address = sanitize($_POST['address'] ?? '');
        $city = sanitize($_POST['city'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $category = sanitize($_POST['category'] ?? '');
        $status = sanitize($_POST['status'] ?? 'active');
        
        $conn = getDBConnection();
        if (!$conn) {
            $error = "Database connection unavailable. Please try again later.";
        } else {
            $stmt = $conn->prepare("UPDATE hospitals SET name=?, address=?, city=?, phone=?, category=?, status=? WHERE id=?");
            if ($stmt) {
                $stmt->bind_param("ssssssi", $name, $address, $city, $phone, $category, $status, $id);
                
                if ($stmt->execute()) {
                    $success = "Hospital updated successfully!";
                } else {
                    $error = "Failed to update hospital";
                }
            } else {
                $error = "Failed to update hospital";
            }
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        $conn = getDBConnection();
        if (!$conn) {
            $error = "Database connection unavailable. Please try again later.";
        } else {
            $stmt = $conn->prepare("DELETE FROM hospitals WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("i", $id);
                
                if ($stmt->execute()) {
                    $success = "Hospital deleted successfully!";
                } else {
                    $error = "Failed to delete hospital";
                }
            } else {
                $error = "Failed to delete hospital";
            }
        }
    }
}

// Get all hospitals
$conn = getDBConnection();
$hospitals = null;
if ($conn) {
    $hospitals = $conn->query("SELECT * FROM hospitals ORDER BY created_at DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Hospitals - MediConnect Admin</title>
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
                    <h2 class="mb-1">Hospitals Management</h2>
                    <p class="text-muted mb-0">Add and manage hospitals and clinics</p>
                </div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addHospitalModal">
                    <i class="bi bi-plus-lg me-1"></i>Add Hospital
                </button>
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

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>City</th>
                                    <th>Category</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($hospitals): ?>
                                    <?php while ($hospital = $hospitals->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $hospital['id']; ?></td>
                                    <td><?php echo htmlspecialchars($hospital['name']); ?></td>
                                    <td><?php echo htmlspecialchars($hospital['city']); ?></td>
                                    <td><span class="badge bg-primary"><?php echo htmlspecialchars($hospital['category']); ?></span></td>
                                    <td><?php echo htmlspecialchars($hospital['phone']); ?></td>
                                    <td>
                                        <span class="badge <?php echo $hospital['status'] == 'active' ? 'bg-success' : 'bg-danger'; ?>">
                                            <?php echo ucfirst($hospital['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" onclick="editHospital(<?php echo htmlspecialchars(json_encode($hospital)); ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteHospital(<?php echo $hospital['id']; ?>, '<?php echo htmlspecialchars($hospital['name']); ?>')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No hospitals found</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Hospital Modal -->
    <div class="modal fade" id="addHospitalModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Hospital</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="add">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Hospital Name</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">City</label>
                            <input type="text" class="form-control" name="city" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" name="phone" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category" required>
                                <option value="General">General Hospital</option>
                                <option value="Specialty">Specialty Center</option>
                                <option value="Clinic">Clinic</option>
                                <option value="Emergency">Emergency Center</option>
                                <option value="Diagnostic">Diagnostic Lab</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Hospital</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Hospital Modal -->
    <div class="modal fade" id="editHospitalModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Hospital</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Hospital Name</label>
                            <input type="text" class="form-control" name="name" id="edit_name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" id="edit_address" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">City</label>
                            <input type="text" class="form-control" name="city" id="edit_city" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" name="phone" id="edit_phone" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category" id="edit_category" required>
                                <option value="General">General Hospital</option>
                                <option value="Specialty">Specialty Center</option>
                                <option value="Clinic">Clinic</option>
                                <option value="Emergency">Emergency Center</option>
                                <option value="Diagnostic">Diagnostic Lab</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" id="edit_status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Hospital</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Form -->
    <form id="deleteForm" method="POST" action="" style="display: none;">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" id="delete_id">
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/admin.js"></script>
    <script>
        function editHospital(hospital) {
            document.getElementById('edit_id').value = hospital.id;
            document.getElementById('edit_name').value = hospital.name;
            document.getElementById('edit_address').value = hospital.address;
            document.getElementById('edit_city').value = hospital.city;
            document.getElementById('edit_phone').value = hospital.phone;
            document.getElementById('edit_category').value = hospital.category;
            document.getElementById('edit_status').value = hospital.status;
            new bootstrap.Modal(document.getElementById('editHospitalModal')).show();
        }

        function deleteHospital(id, name) {
            if (confirm('Are you sure you want to delete "' + name + '"?')) {
                document.getElementById('delete_id').value = id;
                document.getElementById('deleteForm').submit();
            }
        }
    </script>
</body>
</html>
