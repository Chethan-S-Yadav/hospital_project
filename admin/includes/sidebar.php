<?php
/**
 * Admin Sidebar Component
 * MediConnect - Smart Health Assistance Portal
 */
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<div class="admin-sidebar bg-dark">
    <div class="sidebar-header p-3 border-bottom border-secondary">
        <a href="index.php" class="text-white text-decoration-none d-flex align-items-center">
            <i class="bi bi-heart-pulse me-2 fs-4"></i>
            <span class="fw-bold">MediConnect</span>
        </a>
        <small class="text-white-50 d-block">Admin Panel</small>
    </div>
    
    <nav class="sidebar-nav p-3">
        <ul class="nav flex-column">
            <li class="nav-item mb-1">
                <a class="nav-link <?php echo $currentPage == 'index.php' ? 'active' : ''; ?>" href="index.php">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link <?php echo $currentPage == 'hospitals.php' ? 'active' : ''; ?>" href="hospitals.php">
                    <i class="bi bi-hospital me-2"></i>Hospitals
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link <?php echo $currentPage == 'users.php' ? 'active' : ''; ?>" href="users.php">
                    <i class="bi bi-people me-2"></i>Users
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link <?php echo $currentPage == 'appointments.php' ? 'active' : ''; ?>" href="appointments.php">
                    <i class="bi bi-calendar-check me-2"></i>Appointments
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link <?php echo $currentPage == 'reports.php' ? 'active' : ''; ?>" href="reports.php">
                    <i class="bi bi-file-medical me-2"></i>Medical Reports
                </a>
            </li>
            <li class="nav-item mt-4 pt-3 border-top border-secondary">
                <a class="nav-link" href="../index.php" target="_blank">
                    <i class="bi bi-box-arrow-up-right me-2"></i>View Website
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-danger" href="logout.php">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                </a>
            </li>
        </ul>
    </nav>
</div>
