<?php
/**
 * Homepage
 * MediConnect - Smart Health Assistance Portal
 */
require_once 'config/functions.php';

$healthTips = getHealthTips(6);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediConnect - Smart Health Assistance Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <?php include 'includes/navbar.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-75">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold text-white mb-4">
                        Your Health, <span class="text-warning">Our Priority</span>
                    </h1>
                    <p class="lead text-white-50 mb-4">
                        MediConnect provides smart health assistance with hospital finder, appointment booking, 
                        digital health records, and 24/7 emergency support.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <?php if (isLoggedIn()): ?>
                            <a href="dashboard.php" class="btn btn-warning btn-lg px-4">
                                <i class="bi bi-speedometer2 me-2"></i>Go to Dashboard
                            </a>
                        <?php else: ?>
                            <a href="register.php" class="btn btn-warning btn-lg px-4">
                                <i class="bi bi-person-plus me-2"></i>Get Started
                            </a>
                            <a href="login.php" class="btn btn-outline-light btn-lg px-4">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-6 text-center mt-5 mt-lg-0">
                    <img src="https://placehold.co/500x400/0d6efd/white?text=MediConnect" alt="Healthcare" class="img-fluid rounded-4 shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light" id="features">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Services</h2>
                <p class="text-muted">Comprehensive healthcare solutions at your fingertips</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm feature-card">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon bg-primary bg-gradient text-white rounded-circle mb-3 mx-auto">
                                <i class="bi bi-hospital"></i>
                            </div>
                            <h5 class="card-title">Hospital Finder</h5>
                            <p class="card-text text-muted">Find hospitals and clinics near you with detailed information and contact details.</p>
                            <a href="hospitals.php" class="btn btn-outline-primary">Find Hospitals</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm feature-card">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon bg-success bg-gradient text-white rounded-circle mb-3 mx-auto">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <h5 class="card-title">Book Appointments</h5>
                            <p class="card-text text-muted">Schedule appointments with healthcare providers easily and manage your bookings.</p>
                            <a href="appointment.php" class="btn btn-outline-success">Book Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm feature-card">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon bg-danger bg-gradient text-white rounded-circle mb-3 mx-auto">
                                <i class="bi bi-telephone"></i>
                            </div>
                            <h5 class="card-title">Emergency Help</h5>
                            <p class="card-text text-muted">Quick access to emergency services with one-click call functionality.</p>
                            <a href="emergency.php" class="btn btn-outline-danger">Get Help</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm feature-card">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon bg-info bg-gradient text-white rounded-circle mb-3 mx-auto">
                                <i class="bi bi-file-medical"></i>
                            </div>
                            <h5 class="card-title">Health Records</h5>
                            <p class="card-text text-muted">Store and manage your medical reports digitally for easy access anytime.</p>
                            <a href="records.php" class="btn btn-outline-info">Manage Records</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm feature-card">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon bg-warning bg-gradient text-white rounded-circle mb-3 mx-auto">
                                <i class="bi bi-clipboard2-pulse"></i>
                            </div>
                            <h5 class="card-title">Symptom Checker</h5>
                            <p class="card-text text-muted">Get basic health guidance based on your symptoms with our interactive tool.</p>
                            <a href="symptoms.php" class="btn btn-outline-warning">Check Symptoms</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm feature-card">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon bg-secondary bg-gradient text-white rounded-circle mb-3 mx-auto">
                                <i class="bi bi-heart-pulse"></i>
                            </div>
                            <h5 class="card-title">Health Tips</h5>
                            <p class="card-text text-muted">Stay informed with health awareness articles and wellness tips.</p>
                            <a href="health-tips.php" class="btn btn-outline-secondary">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Health Tips Section -->
    <section class="py-5" id="health-tips">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Health Awareness</h2>
                <p class="text-muted">Stay informed with our latest health tips and articles</p>
            </div>
            <div class="row g-4">
                <?php if ($healthTips): ?>
                    <?php while ($tip = $healthTips->fetch_assoc()): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <span class="badge bg-primary mb-2"><?php echo htmlspecialchars($tip['category']); ?></span>
                                <h5 class="card-title"><?php echo htmlspecialchars($tip['title']); ?></h5>
                                <p class="card-text text-muted"><?php echo htmlspecialchars(substr($tip['content'], 0, 150)) . '...'; ?></p>
                            </div>
                            <div class="card-footer bg-transparent border-0">
                                <a href="health-tips.php" class="text-primary text-decoration-none">Read More <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="bi bi-info-circle me-2"></i>Health tips are currently unavailable. Please check back later.
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Emergency Banner -->
    <section class="py-4 bg-danger text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Need Emergency Help?</h4>
                    <p class="mb-0 opacity-75">Get immediate access to emergency services</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="emergency.php" class="btn btn-light btn-lg">
                        <i class="bi bi-telephone-fill me-2"></i>Emergency Numbers
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
