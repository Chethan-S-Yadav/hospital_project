<?php
/**
 * Admin Users Management
 * MediConnect - Smart Health Assistance Portal
 */
require_once '../config/functions.php';
requireAdmin();

// Get all users
$conn = getDBConnection();
$users = null;
if ($conn) {
    $users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - MediConnect Admin</title>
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
                <h2 class="mb-1">Users Management</h2>
                <p class="text-muted mb-0">View and manage registered users</p>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="mb-0">All Users (<?php echo $users ? $users->num_rows : 0; ?>)</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Registered</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($users): ?>
                                    <?php while ($user = $users->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-2">
                                                <i class="bi bi-person text-primary"></i>
                                            </div>
                                            <?php echo htmlspecialchars($user['name']); ?>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo htmlspecialchars($user['phone']); ?></td>
                                    <td><?php echo formatDate($user['created_at']); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewUser(<?php echo htmlspecialchars(json_encode($user)); ?>)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No users found</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View User Modal -->
    <div class="modal fade" id="viewUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">User Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <div class="bg-primary bg-opacity-10 p-4 rounded-circle d-inline-block">
                            <i class="bi bi-person text-primary display-4"></i>
                        </div>
                    </div>
                    <table class="table">
                        <tr>
                            <th>Name:</th>
                            <td id="view_name"></td>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td id="view_email"></td>
                        </tr>
                        <tr>
                            <th>Phone:</th>
                            <td id="view_phone"></td>
                        </tr>
                        <tr>
                            <th>Registered:</th>
                            <td id="view_created"></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/admin.js"></script>
    <script>
        function viewUser(user) {
            document.getElementById('view_name').textContent = user.name;
            document.getElementById('view_email').textContent = user.email;
            document.getElementById('view_phone').textContent = user.phone;
            document.getElementById('view_created').textContent = user.created_at;
            new bootstrap.Modal(document.getElementById('viewUserModal')).show();
        }
    </script>
</body>
</html>
