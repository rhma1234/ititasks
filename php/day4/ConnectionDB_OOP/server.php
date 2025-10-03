<?php
session_start();
require 'index.php';

if (isset($_POST['btn-register'])) {
    $name = trim($_POST['userName']);
    $email = trim($_POST['userEmail']);
    $password = trim($_POST['userPassword']);
    $check = isset($_POST['userCheck']) ? 1 : 0;

    if (empty($name) || empty($email) || empty($password)) {
        header("Location: register.php?error=All fields are required");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: register.php?error=Invalid email format");
        exit;
    }

    // Check if email already exists
    $existingUser = $database->showByEmail("users", $email);
    if ($existingUser) {
        header("Location: register.php?error=Email already registered");
        exit;
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $data = [
        "name" => $name,
        "email" => $email,
        "password" => $hashedPassword
    ];
    if ($database->insert("users", $data)) {
        header("Location: login.php?message=Registration successful. Please login.");
        exit;
    } else {
        header("Location: register.php?error=Registration failed");
        exit;
    }
}

if (isset($_POST['btn-login'])) {
    $email = trim($_POST['userEmail']);
    $password = trim($_POST['userPassword']);

    if (empty($email) || empty($password)) {
        header("Location: login.php?error=All fields are required");
        exit;
    }

    $user = $database->showByEmail("users", $email);
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: allUsers.php?message=Login successful");
        exit;
    } else {
        header("Location: login.php?error=Invalid email or password");
        exit;
    }
}

header("Location: login.php?error=Invalid request");
exit;
?>