<?php
session_start();
include 'database.php';
include 'user.php';

if (isset($_POST['submit']) && ($_SERVER['REQUEST_METHOD'] == 'POST')) {
    // Create database connection
    $database = new Database();
    $db = $database->getConnection();

    // Sanitize inputs using mysqli_real_escape_string
    $matric = $db->real_escape_string($_POST['matric']);
    $password = $db->real_escape_string($_POST['password']);

    // Validate inputs
    if (!empty($matric) && !empty($password)) {
        $user = new User($db);
        $userDetails = $user->getUser($matric);

        // Check if user exists and verify password
        if ($userDetails && password_verify($password, $userDetails['password'])) {
            // Set session variables
            $_SESSION['logged_in'] = true;
            $_SESSION['user_matric'] = $userDetails['matric'];
            $_SESSION['user_name'] = $userDetails['name'];
            $_SESSION['user_role'] = $userDetails['role'];
            $_SESSION['login_success'] = 'Login successful! Welcome back.';
            
            // Redirect to read page
            header('Location: read.php');
            exit();
        } else {
            // Set error message and redirect back to login
            $_SESSION['login_error'] = 'Invalid matric number or password. Please try again.';
            header('Location: login.php');
            exit();
        }
    } else {
        $_SESSION['login_error'] = 'Please fill in all required fields.';
        header('Location: login.php');
        exit();
    }
}
?>