<?php
/**
 * Location Map Page
 * MediConnect - Smart Health Assistance Portal
 */
require_once 'config/functions.php';

// Get all active hospitals
$conn = getDBConnection();
$hospitals = [];
if ($conn) {
    $result = getAllHospitals('active');
    if ($result) {
        while ($hospital = $result->fetch_assoc()) {
            $hospitals[] = $hospital;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Nearby Healthcare - MediConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        #map {
            height: calc(100vh - 200px);
            width: 100%;
            border-radius: 8px;
        }
        .location-controls {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 15px;
        }
        .hospital-info {
            max-width: 300px;
        }
        .hospital-info h6 {
            color: #0d6efd;
            margin-bottom: 10px;
        }
        .hospital-info p {
            margin-bottom: 5px;
            font-size: 14px;
        }
        .distance-badge {
            background: #28a745;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .category-filter {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }
        .category-btn {
            padding: 5px 12px;
            border: 1px solid #dee2e6;
            background: white;
            border-radius: 20px;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.3s;
        }
        .category-btn.active {
            background: #0d6efd;
            color: white;
            border-color: #0d6efd;
        }
        .category-btn:hover {
            background: #e9ecef;
        }
        .category-btn.active:hover {
            background: #0b5ed7;
        }
    </style>
</head>
<body class="bg-light">
    <?php include 'includes/navbar.php'; ?>

    <!-- Page Header -->
    <section class="bg-primary text-white py-4">
        <div class="container">
            <h1 class="mb-2"><i class="bi bi-geo-alt me-2"></i>Find Nearby Healthcare Facilities</h1>
            <p class="mb-0 opacity-75">Discover hospitals, clinics, and healthcare centers near you</p>
        </div>
    </section>

    <div class="container py-4">
        <div class="location-controls">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="mb-2"><i class="bi bi-funnel me-2"></i>Filter by Category</h5>
                    <div class="category-filter">
                        <button class="category-btn active" data-category="all">All Facilities</button>
                        <button class="category-btn" data-category="General">General Hospitals</button>
                        <button class="category-btn" data-category="Specialty">Specialty Centers</button>
                        <button class="category-btn" data-category="Clinic">Clinics</button>
                        <button class="category-btn" data-category="Emergency">Emergency Centers</button>
                        <button class="category-btn" data-category="Diagnostic">Diagnostic Labs</button>
                    </div>
                </div>
                <button id="getLocationBtn" class="btn btn-primary">
                    <i class="bi bi-crosshair me-2"></i>Use My Location
                </button>
            </div>
        </div>

        <div id="map" style="min-height: 500px; background: #e9ecef; display: flex; align-items: center; justify-content: center; border: 2px solid #dee2e6; border-radius: 8px;">
            <div id="mapLoading" class="text-center text-muted p-5">
                <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <h5>Loading Google Maps...</h5>
                <p class="text-muted">Please wait while we initialize the map</p>
            </div>
        </div>

        <div class="alert alert-info mt-3" id="locationAlert" style="display: none;">
            <i class="bi bi-info-circle me-2"></i>
            <span id="locationAlertText">Please allow location access to find nearby healthcare facilities.</span>
        </div>

    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        let map;
        let userLocation = null;
        let markers = [];
        let infoWindows = [];
        let hospitals = <?php echo json_encode($hospitals); ?>;
        let geocoder;
        let selectedCategory = 'all';

        // Initialize map
        function initMap() {
            try {
            // Hide loading indicator
            const mapLoading = document.getElementById('mapLoading');
            if (mapLoading) {
                mapLoading.style.display = 'none';
            }

            // Check if google.maps is available
            if (typeof google === 'undefined' || typeof google.maps === 'undefined') {
                throw new Error('Google Maps API failed to load');
            }

            // Default center (can be changed based on user location)
            const defaultCenter = { lat: 40.7128, lng: -74.0060 }; // New York
            
            map = new google.maps.Map(document.getElementById('map'), {
                center: defaultCenter,
                zoom: 12,
                mapTypeControl: true,
                streetViewControl: true,
                fullscreenControl: true
            });

            geocoder = new google.maps.Geocoder();

            // Geocode hospitals and add markers
            hospitals.forEach((hospital, index) => {
                geocodeHospital(hospital, index);
            });

            // Request user location
            requestUserLocation();
            } catch (error) {
                console.error('Error initializing map:', error);
                handleMapError(error);
            }
        }

        // Handle Google Maps API loading errors
        function gm_authFailure() {
            const mapLoading = document.getElementById('mapLoading');
            if (mapLoading) {
                mapLoading.innerHTML = `
                    <div class="text-danger">
                        <i class="bi bi-exclamation-triangle fs-1"></i>
                        <p class="mt-2 fw-bold">API Authentication Failed</p>
                        <p class="small">Please check your API key in Google Cloud Console</p>
                    </div>
                `;
            }
            showAlert('Google Maps API authentication failed. Please check your API key and ensure required APIs are enabled.', 'danger');
        }

        // Handle specific Google Maps errors
        function handleMapError(error) {
            const mapLoading = document.getElementById('mapLoading');
            let errorMessage = '';
            let errorTitle = 'Map Error';
            
            if (error && error.message) {
                if (error.message.includes('ApiNotActivatedMapError') || error.message.includes('ApiNotActivated')) {
                    errorTitle = 'API Not Activated';
                    errorMessage = 'Maps JavaScript API is not enabled. Please enable it in Google Cloud Console.';
                } else if (error.message.includes('BillingNotEnabledMapError') || error.message.includes('BillingNotEnabled')) {
                    errorTitle = 'Billing Not Enabled';
                    errorMessage = 'Billing must be enabled for your Google Cloud project. Please enable billing in Google Cloud Console.';
                } else {
                    errorMessage = error.message;
                }
            }
            
            if (mapLoading) {
                mapLoading.innerHTML = `
                    <div class="text-danger">
                        <i class="bi bi-exclamation-triangle fs-1"></i>
                        <p class="mt-2 fw-bold">${errorTitle}</p>
                        <p class="small">${errorMessage}</p>
                        <div class="mt-3">
                            <a href="https://console.cloud.google.com/google/maps-apis" target="_blank" class="btn btn-sm btn-primary">
                                <i class="bi bi-box-arrow-up-right me-1"></i>Open Google Cloud Console
                            </a>
                        </div>
                    </div>
                `;
            }
            showAlert(errorMessage || 'An error occurred while loading the map.', 'danger');
        }

        // Global error handlers for Google Maps
        window.gm_authFailure = gm_authFailure;
        
        // Track errors
        let mapErrors = {
            apiNotActivated: false,
            billingNotEnabled: false
        };

        // Update error display
        function updateErrorDisplay() {
            const errorDisplay = document.getElementById('mapErrorDisplay');
            const errorList = document.getElementById('errorList');
            
            if (!errorDisplay || !errorList) return;
            
            let errorMessages = [];
            if (mapErrors.apiNotActivated) {
                errorMessages.push('<li><strong>Maps JavaScript API is not activated</strong> - <a href="https://console.cloud.google.com/google/maps-apis/overview" target="_blank">Enable Maps JavaScript API</a></li>');
            }
            if (mapErrors.billingNotEnabled) {
                errorMessages.push('<li><strong>Billing is not enabled</strong> - <a href="https://console.cloud.google.com/billing" target="_blank">Enable Billing</a> (Free $200 credit monthly)</li>');
            }
            
            if (errorMessages.length > 0) {
                errorList.innerHTML = errorMessages.join('');
                errorDisplay.style.display = 'block';
            }
        }

        // Catch initialization errors
        window.addEventListener('error', function(e) {
            if (e.message) {
                if (e.message.includes('ApiNotActivated') || e.message.includes('ApiNotActivatedMapError')) {
                    mapErrors.apiNotActivated = true;
                    updateErrorDisplay();
                }
                if (e.message.includes('BillingNotEnabled') || e.message.includes('BillingNotEnabledMapError')) {
                    mapErrors.billingNotEnabled = true;
                    updateErrorDisplay();
                }
            }
            if (e.message && (e.message.includes('ApiNotActivated') || e.message.includes('BillingNotEnabled'))) {
                handleMapError({ message: e.message });
            }
        }, true);


        // Also listen to console errors (Google Maps errors are logged there)
        const originalError = console.error;
        console.error = function(...args) {
            originalError.apply(console, args);
            const errorMsg = args.join(' ');
            if (errorMsg.includes('ApiNotActivatedMapError')) {
                mapErrors.apiNotActivated = true;
                updateErrorDisplay();
            }
            if (errorMsg.includes('BillingNotEnabledMapError')) {
                mapErrors.billingNotEnabled = true;
                updateErrorDisplay();
            }
        };


        // Load Google Maps API with callback
        function loadGoogleMaps() {
            const script = document.createElement('script');
            // ⬇️ ADD YOUR GOOGLE MAPS API KEY HERE ⬇️
            // Replace 'YOUR_API_KEY_HERE' with your actual Google Maps API key
            // Get your API key from: https://console.cloud.google.com/google/maps-apis/credentials
            script.src = 'https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY_HERE&libraries=places,geometry&callback=initMap&loading=async';
            // ⬆️ ADD YOUR GOOGLE MAPS API KEY ABOVE ⬆️
            script.async = true;
            script.defer = true;
            script.onerror = function() {
                const mapLoading = document.getElementById('mapLoading');
                if (mapLoading) {
                    mapLoading.innerHTML = '<div class="text-danger"><i class="bi bi-exclamation-triangle fs-1"></i><p class="mt-2">Failed to Load Maps API</p><p class="small">Please check your internet connection</p></div>';
                }
                showAlert('Failed to load Google Maps API. Please check your internet connection and API key.', 'danger');
            };
            document.head.appendChild(script);
        }

        // Start loading when page is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', loadGoogleMaps);
        } else {
            loadGoogleMaps();
        }

        // Geocode hospital address
        function geocodeHospital(hospital, index) {
            const address = `${hospital.address}, ${hospital.city}`;
            
            geocoder.geocode({ address: address }, (results, status) => {
                if (status === 'OK' && results[0]) {
                    const location = results[0].geometry.location;
                    hospital.lat = location.lat();
                    hospital.lng = location.lng();
                    addHospitalMarker(hospital, index);
                } else {
                    console.error('Geocode failed for:', address, status);
                }
            });
        }

        // Add hospital marker to map
        function addHospitalMarker(hospital, index) {
            if (!hospital.lat || !hospital.lng) return;

            // Choose icon color based on category
            const iconColors = {
                'General': '#0d6efd',
                'Specialty': '#28a745',
                'Clinic': '#ffc107',
                'Emergency': '#dc3545',
                'Diagnostic': '#17a2b8'
            };

            const marker = new google.maps.Marker({
                position: { lat: hospital.lat, lng: hospital.lng },
                map: map,
                title: hospital.name,
                icon: {
                    path: google.maps.SymbolPath.CIRCLE,
                    scale: 8,
                    fillColor: iconColors[hospital.category] || '#6c757d',
                    fillOpacity: 1,
                    strokeColor: '#ffffff',
                    strokeWeight: 2
                },
                animation: google.maps.Animation.DROP,
                hospitalData: hospital
            });

            // Create info window
            const infoWindow = new google.maps.InfoWindow();
            
            marker.addListener('click', () => {
                // Close all other info windows
                infoWindows.forEach(iw => iw.close());
                
                // Calculate distance if user location is available
                let distanceHtml = '';
                if (userLocation) {
                    const distance = calculateDistance(
                        userLocation.lat,
                        userLocation.lng,
                        hospital.lat,
                        hospital.lng
                    );
                    distanceHtml = `<p class="mb-2">
                        <span class="distance-badge">
                            <i class="bi bi-signpost-2 me-1"></i>${distance}
                        </span>
                    </p>`;
                }

                const content = `
                    <div class="hospital-info">
                        <h6>${hospital.name}</h6>
                        ${distanceHtml}
                        <p><strong>Category:</strong> ${hospital.category}</p>
                        <p><strong>Address:</strong> ${hospital.address}, ${hospital.city}</p>
                        <p><strong>Phone:</strong> 
                            <a href="tel:${hospital.phone}" class="text-decoration-none">
                                <i class="bi bi-telephone me-1"></i>${hospital.phone}
                            </a>
                        </p>
                        <div class="mt-3">
                            <a href="appointment.php?hospital=${hospital.id}" class="btn btn-sm btn-primary me-2">
                                <i class="bi bi-calendar-plus me-1"></i>Book Appointment
                            </a>
                            <a href="tel:${hospital.phone}" class="btn btn-sm btn-success">
                                <i class="bi bi-telephone me-1"></i>Call Now
                            </a>
                        </div>
                    </div>
                `;

                infoWindow.setContent(content);
                infoWindow.open(map, marker);
            });

            markers.push(marker);
            infoWindows.push(infoWindow);
        }

        // Calculate distance between two points
        function calculateDistance(lat1, lng1, lat2, lng2) {
            const R = 6371; // Radius of the Earth in km
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLng = (lng2 - lng1) * Math.PI / 180;
            const a = 
                Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLng / 2) * Math.sin(dLng / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            const distance = R * c;

            if (distance < 1) {
                return (distance * 1000).toFixed(0) + ' m';
            } else {
                return distance.toFixed(2) + ' km';
            }
        }

        // Request user location
        function requestUserLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        userLocation = {
                            lat: position.coords.latitude,
                            lng: position.coords.longitude
                        };

                        // Center map on user location
                        map.setCenter(userLocation);
                        map.setZoom(13);

                        // Add user location marker
                        const userMarker = new google.maps.Marker({
                            position: userLocation,
                            map: map,
                            title: 'Your Location',
                            icon: {
                                path: google.maps.SymbolPath.CIRCLE,
                                scale: 10,
                                fillColor: '#ff0000',
                                fillOpacity: 1,
                                strokeColor: '#ffffff',
                                strokeWeight: 3
                            },
                            animation: google.maps.Animation.BOUNCE
                        });

                        // Update distances for all markers
                        updateDistances();

                        showAlert('Location found! Showing nearby healthcare facilities.', 'success');
                    },
                    (error) => {
                        console.error('Geolocation error:', error);
                        showAlert('Unable to get your location. Please use the "Use My Location" button or allow location access.', 'warning');
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 5000,
                        maximumAge: 0
                    }
                );
            } else {
                showAlert('Geolocation is not supported by your browser.', 'warning');
            }
        }

        // Update distances for all markers
        function updateDistances() {
            if (!userLocation) return;

            markers.forEach((marker, index) => {
                if (marker.hospitalData && marker.hospitalData.lat) {
                    const distance = calculateDistance(
                        userLocation.lat,
                        userLocation.lng,
                        marker.hospitalData.lat,
                        marker.hospitalData.lng
                    );
                    marker.hospitalData.distance = distance;
                }
            });

            // Sort markers by distance
            markers.sort((a, b) => {
                const distA = a.hospitalData?.distance || Infinity;
                const distB = b.hospitalData?.distance || Infinity;
                return parseFloat(distA) - parseFloat(distB);
            });
        }

        // Filter markers by category
        function filterByCategory(category) {
            markers.forEach((marker, index) => {
                if (category === 'all' || marker.hospitalData.category === category) {
                    marker.setVisible(true);
                } else {
                    marker.setVisible(false);
                    infoWindows[index].close();
                }
            });
        }

        // Show alert
        function showAlert(message, type) {
            const alert = document.getElementById('locationAlert');
            const alertText = document.getElementById('locationAlertText');
            alertText.textContent = message;
            alert.className = `alert alert-${type} mt-3`;
            alert.style.display = 'block';
            
            setTimeout(() => {
                alert.style.display = 'none';
            }, 5000);
        }

        // Event listeners
        document.getElementById('getLocationBtn').addEventListener('click', () => {
            requestUserLocation();
        });

        // Category filter buttons
        document.querySelectorAll('.category-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                selectedCategory = btn.getAttribute('data-category');
                filterByCategory(selectedCategory);
            });
        });

        // Map initialization is handled by the callback in loadGoogleMaps()
    </script>
</body>
</html>

