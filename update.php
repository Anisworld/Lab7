<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

include 'database.php';
include 'user.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the data from the POST request
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    // Create an instance of the Database class and get the connection
    $database = new Database();
    $db = $database->getConnection();

    $user = new User($db);
    $result = $user->updateUser($matric, $name, $role);

    // Close the connection
    $db->close();
    
    // Set success or error message
    if ($result === true) {
        $_SESSION['update_success'] = "User information updated successfully!";
    } else {
        $_SESSION['update_error'] = "Failed to update user information. Please try again.";
    }
    
    // Redirect back to read page
    header('Location: read.php');
    exit();
}
?>