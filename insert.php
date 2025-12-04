<?php
session_start();
include 'database.php';
include 'user.php';

// Create an instance of the Database class and get the connection
$database = new Database();
$db = $database->getConnection();

// Create an instance of the User class
$user = new User($db);

// Check if matric already exists
$existingUser = $user->getUser($_POST['matric']);

if ($existingUser) {
    // Matric already exists
    $_SESSION['register_error'] = 'Matric number already exists. Please use a different matric number.';
    header('Location: register_form.php');
    exit();
}

// Register the user using POST data
$result = $user->createUser($_POST['matric'], $_POST['name'], $_POST['password'], $_POST['role']);

// Close the connection
$db->close();

if ($result === true) {
    // Set success message
    $_SESSION['register_success'] = 'Registration successful! You can now login.';
    // Redirect to login page after successful registration
    header('Location: login.php');
    exit();
} else {
    // Set error message
    $_SESSION['register_error'] = 'Registration failed. Please try again.';
    header('Location: register_form.php');
    exit();
}
?>