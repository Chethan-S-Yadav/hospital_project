<?php
/**
 * Admin Logout Handler
 * MediConnect - Smart Health Assistance Portal
 */
require_once '../config/session.php';

// Destroy session
session_unset();
session_destroy();

// Redirect to admin login
header("Location: login.php");
exit();
?>
