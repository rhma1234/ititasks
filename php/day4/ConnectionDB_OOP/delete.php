<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Please login first");
    exit;
}

require 'index.php';
require 'home.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    if ($database->delete("users", $id)) {
        header("Location: allUsers.php?message=User has been deleted");
        exit;
    } else {
        header("Location: allUsers.php?error=Failed to delete user");
        exit;
    }
} else {
    echo "<div class='alert alert-danger text-center'>No user ID provided</div>";
}
?>