<?php
/**
 * Emergency Help Page
 * MediConnect - Smart Health Assistance Portal
 */
require_once 'config/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergency Help - MediConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'includes/navbar.php'; ?>

    <!-- Emergency Banner -->
    <section class="bg-danger text-white py-4">
        <div class="container text-center">
            <i class="bi bi-exclamation-triangle display-4 mb-3"></i>
            <h1 class="mb-2">Emergency Help</h1>
            <p class="mb-0 opacity-75">Quick access to emergency services - One click to call</p>
        </div>
    </section>

    <div class="container py-5">
        <!-- Primary Emergency Numbers -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow emergency-card bg-danger text-white">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-heart-pulse display-1 mb-3"></i>
                        <h3 class="card-title">Ambulance</h3>
                        <p class="display-4 fw-bold mb-3">911</p>
                        <p class="card-text opacity-75 mb-4">For medical emergencies requiring immediate ambulance service</p>
                        <a href="tel:911" class="btn btn-light btn-lg w-100">
                            <i class="bi bi-telephone-fill me-2"></i>Call Now
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow emergency-card bg-primary text-white">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-shield-fill display-1 mb-3"></i>
                        <h3 class="card-title">Police</h3>
                        <p class="display-4 fw-bold mb-3">911</p>
                        <p class="card-text opacity-75 mb-4">For emergencies requiring police assistance or reporting crimes</p>
                        <a href="tel:911" class="btn btn-light btn-lg w-100">
                            <i class="bi bi-telephone-fill me-2"></i>Call Now
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow emergency-card bg-warning text-dark">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-fire display-1 mb-3"></i>
                        <h3 class="card-title">Fire Department</h3>
                        <p class="display-4 fw-bold mb-3">911</p>
                        <p class="card-text opacity-75 mb-4">For fire emergencies, rescue operations, and hazmat situations</p>
                        <a href="tel:911" class="btn btn-dark btn-lg w-100">
                            <i class="bi bi-telephone-fill me-2"></i>Call Now
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Emergency Numbers -->
        <h3 class="mb-4"><i class="bi bi-telephone me-2"></i>Other Important Numbers</h3>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="bg-info bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                            <i class="bi bi-capsule text-info fs-3"></i>
                        </div>
                        <h5>Poison Control</h5>
                        <p class="fw-bold text-primary mb-2">1-800-222-1222</p>
                        <a href="tel:18002221222" class="btn btn-outline-info btn-sm">
                            <i class="bi bi-telephone me-1"></i>Call
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="bg-purple bg-opacity-10 p-3 rounded-circle d-inline-block mb-3" style="background-color: rgba(102, 51, 153, 0.1);">
                            <i class="bi bi-chat-heart fs-3" style="color: #663399;"></i>
                        </div>
                        <h5>Suicide Prevention</h5>
                        <p class="fw-bold text-primary mb-2">988</p>
                        <a href="tel:988" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-telephone me-1"></i>Call
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="bg-danger bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                            <i class="bi bi-heart-fill text-danger fs-3"></i>
                        </div>
                        <h5>Domestic Violence</h5>
                        <p class="fw-bold text-primary mb-2">1-800-799-7233</p>
                        <a href="tel:18007997233" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-telephone me-1"></i>Call
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                            <i class="bi bi-person-arms-up text-success fs-3"></i>
                        </div>
                        <h5>Child Abuse Hotline</h5>
                        <p class="fw-bold text-primary mb-2">1-800-422-4453</p>
                        <a href="tel:18004224453" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-telephone me-1"></i>Call
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Emergency Tips -->
        <div class="card border-0 shadow-sm mt-5">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-lightbulb me-2"></i>Emergency Tips</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <h6 class="text-primary"><i class="bi bi-check-circle me-2"></i>When Calling Emergency Services:</h6>
                        <ul class="list-unstyled ms-4">
                            <li class="mb-2"><i class="bi bi-arrow-right me-2"></i>Stay calm and speak clearly</li>
                            <li class="mb-2"><i class="bi bi-arrow-right me-2"></i>Provide your exact location</li>
                            <li class="mb-2"><i class="bi bi-arrow-right me-2"></i>Describe the emergency situation</li>
                            <li class="mb-2"><i class="bi bi-arrow-right me-2"></i>Follow the dispatcher's instructions</li>
                            <li class="mb-2"><i class="bi bi-arrow-right me-2"></i>Don't hang up until told to do so</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary"><i class="bi bi-check-circle me-2"></i>Information to Have Ready:</h6>
                        <ul class="list-unstyled ms-4">
                            <li class="mb-2"><i class="bi bi-arrow-right me-2"></i>Your name and phone number</li>
                            <li class="mb-2"><i class="bi bi-arrow-right me-2"></i>Address or location of emergency</li>
                            <li class="mb-2"><i class="bi bi-arrow-right me-2"></i>Type of emergency</li>
                            <li class="mb-2"><i class="bi bi-arrow-right me-2"></i>Number of people involved</li>
                            <li class="mb-2"><i class="bi bi-arrow-right me-2"></i>Any immediate dangers</li>
                        </ul>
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
