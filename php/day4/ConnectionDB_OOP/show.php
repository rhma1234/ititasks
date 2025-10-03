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
    $userData = $database->show("users", $id);

    if (!$userData) {
        echo "<div class='alert alert-danger text-center'>No user found</div>";
        exit;
    }

    echo "<table class='table table-bordered w-50 mx-auto text-center my-5'>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>Name</th>";
    echo "<th>Email</th>";
    echo "<th>Actions</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";
    echo "<tr>";
    echo "<td>" . htmlspecialchars($userData['name']) . "</td>";
    echo "<td>" . htmlspecialchars($userData['email']) . "</td>";
    echo "<td>
            <a href='delete.php?id=" . $id . "' class='btn btn-danger mx-1'>Delete</a>
            <a href='allUsers.php' class='btn btn-info mx-1'>Back</a>
          </td>";
    echo "</tr>";
    echo "</tbody>";
    echo "</table>";
} else {
    echo "<div class='alert alert-danger text-center'>No user ID provided</div>";
}
?>