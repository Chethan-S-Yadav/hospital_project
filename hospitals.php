<?php
/**
 * Hospital Finder Page
 * MediConnect - Smart Health Assistance Portal
 */
require_once 'config/functions.php';

$searchCity = isset($_GET['city']) ? sanitize($_GET['city']) : '';
$searchCategory = isset($_GET['category']) ? sanitize($_GET['category']) : '';

// Build query
$sql = "SELECT * FROM hospitals WHERE status = 'active'";
$params = [];
$types = "";

if (!empty($searchCity)) {
    $sql .= " AND city LIKE ?";
    $params[] = "%$searchCity%";
    $types .= "s";
}

if (!empty($searchCategory)) {
    $sql .= " AND category = ?";
    $params[] = $searchCategory;
    $types .= "s";
}

$sql .= " ORDER BY name";

$conn = getDBConnection();
$hospitals = null;
$cities = null;

if ($conn) {
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $hospitals = $stmt->get_result();
    }
    
    // Get unique cities for filter
    $citiesResult = $conn->query("SELECT DISTINCT city FROM hospitals WHERE status = 'active' ORDER BY city");
    if ($citiesResult) {
        $cities = $citiesResult;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Hospitals - MediConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'includes/navbar.php'; ?>

    <!-- Page Header -->
    <section class="bg-primary text-white py-4">
        <div class="container">
            <h1 class="mb-2"><i class="bi bi-hospital me-2"></i>Find Hospitals & Clinics</h1>
            <p class="mb-0 opacity-75">Search and find healthcare facilities near you</p>
        </div>
    </section>

    <div class="container py-4">
        <!-- Search Filters -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-5">
                        <label for="city" class="form-label">Search by City</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                            <input type="text" class="form-control" id="city" name="city" 
                                   placeholder="Enter city name" value="<?php echo htmlspecialchars($searchCity); ?>">
                        </div>
                    </div>
                    <div class="col-md-5">
                        <label for="category" class="form-label">Category</label>
                        <select class="form-select" id="category" name="category">
                            <option value="">All Categories</option>
                            <option value="General" <?php echo $searchCategory == 'General' ? 'selected' : ''; ?>>General Hospital</option>
                            <option value="Specialty" <?php echo $searchCategory == 'Specialty' ? 'selected' : ''; ?>>Specialty Center</option>
                            <option value="Clinic" <?php echo $searchCategory == 'Clinic' ? 'selected' : ''; ?>>Clinic</option>
                            <option value="Emergency" <?php echo $searchCategory == 'Emergency' ? 'selected' : ''; ?>>Emergency Center</option>
                            <option value="Diagnostic" <?php echo $searchCategory == 'Diagnostic' ? 'selected' : ''; ?>>Diagnostic Lab</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-1"></i>Search
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Results Count -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <p class="mb-0 text-muted">
                Found <strong><?php echo $hospitals ? $hospitals->num_rows : 0; ?></strong> hospitals
                <?php if ($searchCity): ?> in "<?php echo htmlspecialchars($searchCity); ?>"<?php endif; ?>
            </p>
            <?php if ($searchCity || $searchCategory): ?>
                <a href="hospitals.php" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-x me-1"></i>Clear Filters
                </a>
            <?php endif; ?>
        </div>

        <!-- Hospital Cards -->
        <div class="row g-4">
            <?php if ($hospitals && $hospitals->num_rows > 0): ?>
                <?php while ($hospital = $hospitals->fetch_assoc()): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm hospital-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="hospital-icon bg-primary bg-opacity-10 p-3 rounded-circle">
                                        <i class="bi bi-hospital text-primary fs-4"></i>
                                    </div>
                                    <span class="badge bg-<?php 
                                        echo $hospital['category'] == 'Emergency' ? 'danger' : 
                                            ($hospital['category'] == 'Specialty' ? 'info' : 
                                            ($hospital['category'] == 'Clinic' ? 'success' : 'primary')); 
                                    ?>">
                                        <?php echo htmlspecialchars($hospital['category']); ?>
                                    </span>
                                </div>
                                <h5 class="card-title"><?php echo htmlspecialchars($hospital['name']); ?></h5>
                                <p class="card-text text-muted mb-2">
                                    <i class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars($hospital['address']); ?>
                                </p>
                                <p class="card-text text-muted mb-2">
                                    <i class="bi bi-pin-map me-1"></i><?php echo htmlspecialchars($hospital['city']); ?>
                                </p>
                                <p class="card-text">
                                    <i class="bi bi-telephone me-1 text-primary"></i>
                                    <a href="tel:<?php echo htmlspecialchars($hospital['phone']); ?>" class="text-decoration-none">
                                        <?php echo htmlspecialchars($hospital['phone']); ?>
                                    </a>
                                </p>
                            </div>
                            <div class="card-footer bg-transparent border-0 pt-0">
                                <div class="d-grid gap-2">
                                    <a href="appointment.php?hospital=<?php echo $hospital['id']; ?>" class="btn btn-primary">
                                        <i class="bi bi-calendar-plus me-1"></i>Book Appointment
                                    </a>
                                    <a href="tel:<?php echo htmlspecialchars($hospital['phone']); ?>" class="btn btn-outline-secondary">
                                        <i class="bi bi-telephone me-1"></i>Call Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-hospital text-muted display-1"></i>
                            <h4 class="mt-3">No Hospitals Found</h4>
                            <p class="text-muted">Try adjusting your search criteria or browse all hospitals.</p>
                            <a href="hospitals.php" class="btn btn-primary">View All Hospitals</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
