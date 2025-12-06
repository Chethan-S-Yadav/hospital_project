<?php
/**
 * Symptom Checker Page
 * MediConnect - Smart Health Assistance Portal
 */
require_once 'config/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Symptom Checker - MediConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'includes/navbar.php'; ?>

    <!-- Page Header -->
    <section class="bg-primary text-white py-4">
        <div class="container">
            <h1 class="mb-2"><i class="bi bi-clipboard2-pulse me-2"></i>Symptom Checker</h1>
            <p class="mb-0 opacity-75">Get basic health guidance based on your symptoms</p>
        </div>
    </section>

    <div class="container py-4">
        <!-- Disclaimer -->
        <div class="alert alert-warning mb-4">
            <h5 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Important Disclaimer</h5>
            <p class="mb-0">This symptom checker provides general health information only and is NOT a substitute for professional medical advice, diagnosis, or treatment. Always consult a qualified healthcare provider for medical concerns.</p>
        </div>

        <div class="row g-4">
            <!-- Symptom Selection -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Select Your Symptoms</h5>
                    </div>
                    <div class="card-body">
                        <form id="symptomForm">
                            <div class="mb-3">
                                <label class="form-label fw-bold">How are you feeling today?</label>
                                <p class="text-muted small">Select all symptoms that apply:</p>
                            </div>

                            <div class="symptom-list">
                                <!-- Head & Neurological -->
                                <h6 class="text-primary mb-2"><i class="bi bi-emoji-dizzy me-1"></i>Head & Neurological</h6>
                                <div class="form-check mb-2">
                                    <input class="form-check-input symptom-check" type="checkbox" value="headache" id="headache">
                                    <label class="form-check-label" for="headache">Headache</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input symptom-check" type="checkbox" value="dizziness" id="dizziness">
                                    <label class="form-check-label" for="dizziness">Dizziness</label>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input symptom-check" type="checkbox" value="fatigue" id="fatigue">
                                    <label class="form-check-label" for="fatigue">Fatigue / Tiredness</label>
                                </div>

                                <!-- Respiratory -->
                                <h6 class="text-primary mb-2"><i class="bi bi-lungs me-1"></i>Respiratory</h6>
                                <div class="form-check mb-2">
                                    <input class="form-check-input symptom-check" type="checkbox" value="cough" id="cough">
                                    <label class="form-check-label" for="cough">Cough</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input symptom-check" type="checkbox" value="sore_throat" id="sore_throat">
                                    <label class="form-check-label" for="sore_throat">Sore Throat</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input symptom-check" type="checkbox" value="runny_nose" id="runny_nose">
                                    <label class="form-check-label" for="runny_nose">Runny / Stuffy Nose</label>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input symptom-check" type="checkbox" value="breathing_difficulty" id="breathing_difficulty">
                                    <label class="form-check-label" for="breathing_difficulty">Difficulty Breathing</label>
                                </div>

                                <!-- General -->
                                <h6 class="text-primary mb-2"><i class="bi bi-thermometer-half me-1"></i>General</h6>
                                <div class="form-check mb-2">
                                    <input class="form-check-input symptom-check" type="checkbox" value="fever" id="fever">
                                    <label class="form-check-label" for="fever">Fever</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input symptom-check" type="checkbox" value="chills" id="chills">
                                    <label class="form-check-label" for="chills">Chills</label>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input symptom-check" type="checkbox" value="body_aches" id="body_aches">
                                    <label class="form-check-label" for="body_aches">Body Aches</label>
                                </div>

                                <!-- Digestive -->
                                <h6 class="text-primary mb-2"><i class="bi bi-activity me-1"></i>Digestive</h6>
                                <div class="form-check mb-2">
                                    <input class="form-check-input symptom-check" type="checkbox" value="stomach_pain" id="stomach_pain">
                                    <label class="form-check-label" for="stomach_pain">Stomach Pain</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input symptom-check" type="checkbox" value="nausea" id="nausea">
                                    <label class="form-check-label" for="nausea">Nausea / Vomiting</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input symptom-check" type="checkbox" value="diarrhea" id="diarrhea">
                                    <label class="form-check-label" for="diarrhea">Diarrhea</label>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input symptom-check" type="checkbox" value="loss_appetite" id="loss_appetite">
                                    <label class="form-check-label" for="loss_appetite">Loss of Appetite</label>
                                </div>

                                <!-- Other -->
                                <h6 class="text-primary mb-2"><i class="bi bi-plus-circle me-1"></i>Other</h6>
                                <div class="form-check mb-2">
                                    <input class="form-check-input symptom-check" type="checkbox" value="rash" id="rash">
                                    <label class="form-check-label" for="rash">Skin Rash</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input symptom-check" type="checkbox" value="chest_pain" id="chest_pain">
                                    <label class="form-check-label" for="chest_pain">Chest Pain</label>
                                </div>
                            </div>

                            <hr>
                            <button type="button" id="checkSymptoms" class="btn btn-primary w-100">
                                <i class="bi bi-search me-2"></i>Check Symptoms
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Results -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-clipboard-check me-2"></i>Health Guidance</h5>
                    </div>
                    <div class="card-body">
                        <div id="resultsContainer">
                            <div class="text-center py-5">
                                <i class="bi bi-clipboard2-pulse text-muted display-1"></i>
                                <h5 class="mt-3">Select Your Symptoms</h5>
                                <p class="text-muted">Choose the symptoms you're experiencing from the list and click "Check Symptoms" to get health guidance.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- When to Seek Help -->
                <div class="card border-0 shadow-sm mt-4 border-danger">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0"><i class="bi bi-exclamation-octagon me-2"></i>Seek Immediate Medical Help If:</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><i class="bi bi-arrow-right text-danger me-2"></i>Severe difficulty breathing or shortness of breath</li>
                            <li class="mb-2"><i class="bi bi-arrow-right text-danger me-2"></i>Chest pain or pressure</li>
                            <li class="mb-2"><i class="bi bi-arrow-right text-danger me-2"></i>Confusion or inability to stay awake</li>
                            <li class="mb-2"><i class="bi bi-arrow-right text-danger me-2"></i>Bluish lips or face</li>
                            <li class="mb-2"><i class="bi bi-arrow-right text-danger me-2"></i>Severe or persistent vomiting</li>
                            <li class="mb-0"><i class="bi bi-arrow-right text-danger me-2"></i>Signs of stroke (face drooping, arm weakness, speech difficulty)</li>
                        </ul>
                        <div class="mt-3">
                            <a href="emergency.php" class="btn btn-danger">
                                <i class="bi bi-telephone me-2"></i>Emergency Numbers
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/symptom-checker.js"></script>
</body>
</html>
