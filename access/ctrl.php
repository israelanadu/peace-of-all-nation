<?php
require "model_login.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["email"];
    $password = $_POST["password"];

    // Check if user is valid
    if (IsUserValid($username, $password)) {
        // Create session immediately
        createSession($username, 2);

        // Redirect to dashboard
        header("Location: ../dash/dashboard.php");
        exit;
    }else {
        ob_start(); // Start output buffering
        echo '<span class="error-message">Invalid username or password</span>';
        $error_message = ob_get_clean(); // Get the buffered content and clear the buffer
        header("Location: ./login.php?error=" . urlencode($error_message)); // Redirect with error message
        exit;
    }
}
?>