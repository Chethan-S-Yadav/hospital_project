<?php
/**
 * Book Appointment Page
 * MediConnect - Smart Health Assistance Portal
 */
require_once 'config/functions.php';
requireLogin();

$userId = getCurrentUserId();
$error = '';
$success = false;

// Get all active hospitals
$hospitals = getAllHospitals();

// Pre-select hospital if passed in URL
$selectedHospital = isset($_GET['hospital']) ? intval($_GET['hospital']) : 0;

// Process appointment booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hospitalId = intval($_POST['hospital_id'] ?? 0);
    $appointmentDate = sanitize($_POST['appointment_date'] ?? '');
    $appointmentTime = sanitize($_POST['appointment_time'] ?? '');
    $reason = sanitize($_POST['reason'] ?? '');
    
    // Validation
    if ($hospitalId <= 0) {
        $error = "Please select a hospital";
    } elseif (empty($appointmentDate)) {
        $error = "Please select an appointment date";
    } elseif (strtotime($appointmentDate) < strtotime('today')) {
        $error = "Appointment date cannot be in the past";
    } elseif (empty($appointmentTime)) {
        $error = "Please select an appointment time";
    } elseif (empty($reason)) {
        $error = "Please provide a reason for your visit";
    } else {
        // Insert appointment
        $conn = getDBConnection();
        if (!$conn) {
            $error = "Database connection unavailable. Please try again later.";
        } else {
            $stmt = $conn->prepare("INSERT INTO appointments (user_id, hospital_id, appointment_date, appointment_time, reason) VALUES (?, ?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("iisss", $userId, $hospitalId, $appointmentDate, $appointmentTime, $reason);
                
                if ($stmt->execute()) {
                    $success = true;
                    setFlashMessage('success', 'Appointment booked successfully! Awaiting approval.');
                } else {
                    $error = "Failed to book appointment. Please try again.";
                }
            } else {
                $error = "Failed to book appointment. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - MediConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'includes/navbar.php'; ?>

    <!-- Page Header -->
    <section class="bg-primary text-white py-4">
        <div class="container">
            <h1 class="mb-2"><i class="bi bi-calendar-plus me-2"></i>Book Appointment</h1>
            <p class="mb-0 opacity-75">Schedule your visit with healthcare providers</p>
        </div>
    </section>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <?php if ($success): ?>
                    <div class="card border-0 shadow-sm text-center py-5">
                        <div class="card-body">
                            <i class="bi bi-check-circle text-success display-1"></i>
                            <h3 class="mt-3">Appointment Booked!</h3>
                            <p class="text-muted">Your appointment request has been submitted successfully. You will receive confirmation once approved.</p>
                            <div class="d-flex justify-content-center gap-3">
                                <a href="my-appointments.php" class="btn btn-primary">View My Appointments</a>
                                <a href="appointment.php" class="btn btn-outline-primary">Book Another</a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h4 class="card-title mb-4">
                                <i class="bi bi-calendar-event me-2"></i>Appointment Details
                            </h4>

                            <?php if ($error): ?>
                                <div class="alert alert-danger">
                                    <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="" id="appointmentForm">
                                <div class="mb-3">
                                    <label for="hospital_id" class="form-label">Select Hospital/Clinic <span class="text-danger">*</span></label>
                                    <select class="form-select" id="hospital_id" name="hospital_id" required>
                                        <option value="">Choose a hospital...</option>
                                        <?php 
                                        if ($hospitals) {
                                            $hospitals->data_seek(0);
                                            while ($hospital = $hospitals->fetch_assoc()): 
                                        ?>
                                                <option value="<?php echo $hospital['id']; ?>" 
                                                        <?php echo $selectedHospital == $hospital['id'] ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($hospital['name']); ?> - 
                                                    <?php echo htmlspecialchars($hospital['city']); ?>
                                                </option>
                                        <?php 
                                            endwhile;
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="appointment_date" class="form-label">Appointment Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="appointment_date" name="appointment_date" 
                                               min="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="appointment_time" class="form-label">Preferred Time <span class="text-danger">*</span></label>
                                        <select class="form-select" id="appointment_time" name="appointment_time" required>
                                            <option value="">Select time...</option>
                                            <option value="09:00:00">09:00 AM</option>
                                            <option value="09:30:00">09:30 AM</option>
                                            <option value="10:00:00">10:00 AM</option>
                                            <option value="10:30:00">10:30 AM</option>
                                            <option value="11:00:00">11:00 AM</option>
                                            <option value="11:30:00">11:30 AM</option>
                                            <option value="12:00:00">12:00 PM</option>
                                            <option value="14:00:00">02:00 PM</option>
                                            <option value="14:30:00">02:30 PM</option>
                                            <option value="15:00:00">03:00 PM</option>
                                            <option value="15:30:00">03:30 PM</option>
                                            <option value="16:00:00">04:00 PM</option>
                                            <option value="16:30:00">04:30 PM</option>
                                            <option value="17:00:00">05:00 PM</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="reason" class="form-label">Reason for Visit <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="reason" name="reason" rows="4" 
                                              placeholder="Please describe your symptoms or reason for the appointment..." required></textarea>
                                    <div class="form-text">Be as specific as possible to help the healthcare provider prepare for your visit.</div>
                                </div>

                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle me-2"></i>
                                    Your appointment will be confirmed after approval by the hospital. You will be notified once approved.
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bi bi-calendar-check me-2"></i>Book Appointment
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/validation.js"></script>
</body>
</html>
