<?php
// --- DATABASE CONNECTION ---
$servername = "localhost";
$username   = "root";
$password   = ""; // Assumes you have set "No password" for root in phpMyAdmin
$dbname     = "pelleclinic_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- FORM DATA PROCESSING ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieve and sanitize form data
    $full_name = htmlspecialchars($_POST['full_name']);
    $email_address = htmlspecialchars($_POST['email_address']);
    $phone_number = htmlspecialchars($_POST['phone_number']);
    $select_service = htmlspecialchars($_POST['select_service']);
    $appointment_date = htmlspecialchars($_POST['appointment_date']);
    $message = htmlspecialchars($_POST['message']);

    // Prepare and bind the SQL query to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO appointments (full_name, email, phone, service, appointment_date, message) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $full_name, $email_address, $phone_number, $select_service, $appointment_date, $message);

    // Execute the statement and redirect or show error
    if ($stmt->execute()) {
        // On success, redirect to the thank-you page
        header("Location: Thank.html");
        exit();
    } else {
        // Generic error for the user
        echo "Oops! Something went wrong. Please try again later.";
        // You could log the detailed error for yourself like this:
        // error_log("Execute failed: (" . $stmt->errno . ") " . $stmt->error);
    }

    $stmt->close();
}

$conn->close();
?>