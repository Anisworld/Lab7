<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

include 'database.php';
include 'user.php';

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    // Retrieve the matric value from the GET request
    $matric = $_GET['matric'];

    // Create an instance of the Database class and get the connection
    $database = new Database();
    $db = $database->getConnection();

    // Create an instance of the User class
    $user = new User($db);
    
    // Get user details before deletion for the success message
    $userDetails = $user->getUser($matric);
    $userName = $userDetails ? $userDetails['name'] : 'User';
    
    // Delete the user
    $result = $user->deleteUser($matric);

    // Close the connection
    $db->close();
    
    // Set success or error message
    if ($result === true) {
        $_SESSION['delete_success'] = "User '$userName' has been deleted successfully!";
    } else {
        $_SESSION['delete_error'] = "Failed to delete user. Please try again.";
    }
    
    // Redirect back to read page
    header('Location: read.php');
    exit();
}
?>