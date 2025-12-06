<?php
/**
 * Health Tips Page
 * MediConnect - Smart Health Assistance Portal
 */
require_once 'config/functions.php';

$healthTips = getHealthTips();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Tips - MediConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'includes/navbar.php'; ?>

    <!-- Page Header -->
    <section class="bg-primary text-white py-4">
        <div class="container">
            <h1 class="mb-2"><i class="bi bi-heart-pulse me-2"></i>Health Awareness</h1>
            <p class="mb-0 opacity-75">Stay informed with health tips and wellness articles</p>
        </div>
    </section>

    <div class="container py-4">
        <!-- Featured Tips -->
        <div class="row g-4 mb-5">
            <div class="col-12">
                <h3 class="mb-4"><i class="bi bi-star me-2"></i>Featured Health Tips</h3>
            </div>
            <?php 
            if ($healthTips):
                $count = 0;
                while ($tip = $healthTips->fetch_assoc()): 
                    $count++;
            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm health-tip-card">
                        <div class="card-body">
                            <span class="badge bg-<?php 
                                $colors = ['primary', 'success', 'info', 'warning', 'danger', 'secondary'];
                                echo $colors[($count - 1) % 6];
                            ?> mb-3"><?php echo htmlspecialchars($tip['category']); ?></span>
                            <h5 class="card-title"><?php echo htmlspecialchars($tip['title']); ?></h5>
                            <p class="card-text text-muted"><?php echo htmlspecialchars($tip['content']); ?></p>
                        </div>
                        <div class="card-footer bg-transparent border-0">
                            <small class="text-muted">
                                <i class="bi bi-calendar me-1"></i>
                                <?php echo formatDate($tip['created_at']); ?>
                            </small>
                        </div>
                    </div>
                </div>
            <?php 
                endwhile;
            else:
            ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle me-2"></i>Health tips are currently unavailable. Please check back later.
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Health Categories -->
        <div class="row g-4 mb-5">
            <div class="col-12">
                <h3 class="mb-4"><i class="bi bi-grid me-2"></i>Health Categories</h3>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card border-0 shadow-sm text-center p-3 h-100">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mx-auto mb-2">
                        <i class="bi bi-heart text-primary fs-4"></i>
                    </div>
                    <h6 class="mb-0">Heart Health</h6>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card border-0 shadow-sm text-center p-3 h-100">
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-block mx-auto mb-2">
                        <i class="bi bi-cup-hot text-success fs-4"></i>
                    </div>
                    <h6 class="mb-0">Nutrition</h6>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card border-0 shadow-sm text-center p-3 h-100">
                    <div class="bg-info bg-opacity-10 p-3 rounded-circle d-inline-block mx-auto mb-2">
                        <i class="bi bi-person-walking text-info fs-4"></i>
                    </div>
                    <h6 class="mb-0">Fitness</h6>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card border-0 shadow-sm text-center p-3 h-100">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle d-inline-block mx-auto mb-2">
                        <i class="bi bi-moon-stars text-warning fs-4"></i>
                    </div>
                    <h6 class="mb-0">Sleep</h6>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card border-0 shadow-sm text-center p-3 h-100">
                    <div class="bg-danger bg-opacity-10 p-3 rounded-circle d-inline-block mx-auto mb-2">
                        <i class="bi bi-brain text-danger fs-4"></i>
                    </div>
                    <h6 class="mb-0">Mental Health</h6>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card border-0 shadow-sm text-center p-3 h-100">
                    <div class="bg-secondary bg-opacity-10 p-3 rounded-circle d-inline-block mx-auto mb-2">
                        <i class="bi bi-shield-check text-secondary fs-4"></i>
                    </div>
                    <h6 class="mb-0">Prevention</h6>
                </div>
            </div>
        </div>

        <!-- Quick Health Facts -->
        <div class="card border-0 shadow-sm mb-5">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-lightbulb me-2"></i>Quick Health Facts</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="bg-primary bg-opacity-10 p-2 rounded">
                                    <i class="bi bi-droplet text-primary"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">Stay Hydrated</h6>
                                <p class="text-muted mb-0 small">Drink at least 8 glasses (64 oz) of water daily for optimal health.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="bg-success bg-opacity-10 p-2 rounded">
                                    <i class="bi bi-bicycle text-success"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">Move Daily</h6>
                                <p class="text-muted mb-0 small">Aim for at least 30 minutes of moderate physical activity each day.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="bg-warning bg-opacity-10 p-2 rounded">
                                    <i class="bi bi-sun text-warning"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">Get Vitamin D</h6>
                                <p class="text-muted mb-0 small">Spend 10-30 minutes in sunlight daily for natural vitamin D.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="bg-info bg-opacity-10 p-2 rounded">
                                    <i class="bi bi-moon text-info"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">Quality Sleep</h6>
                                <p class="text-muted mb-0 small">Adults need 7-9 hours of quality sleep each night.</p>
                            </div>
                        </div>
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
