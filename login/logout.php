<?php
session_start();

// Get role before destroying session
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';


// Destroy all session data
session_unset();
session_destroy();

// Redirect based on role
if ($role === 'admin') {
    header("Location: ../login/index.html"); // Admin goes to login page
    exit();
} else {
    header("Location: ../homepage/home.php"); // User stays on homepage
    exit();
}
?>
