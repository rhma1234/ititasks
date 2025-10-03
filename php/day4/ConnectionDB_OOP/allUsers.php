<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Please login first");
    exit;
}

require 'index.php';
require 'home.php';

$allUsersData = $database->index("users");

if (!$allUsersData) {
    echo "<div class='alert alert-danger text-center'>No users found</div>";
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
foreach ($allUsersData as $user) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($user['name']) . "</td>";
    echo "<td>" . htmlspecialchars($user['email']) . "</td>";
    echo "<td>
            <a href='show.php?id=" . $user['id'] . "' class='btn btn-warning mx-1'>Show</a>
            <a href='update.php?id=" . $user['id'] . "' class='btn btn-primary mx-1'>Update</a>
            <a href='delete.php?id=" . $user['id'] . "' class='btn btn-danger mx-1'>Delete</a>
          </td>";
    echo "</tr>";
}
echo "</tbody>";
echo "</table>";

if (isset($_GET['message'])) {
    echo '<div class="alert alert-info w-75 m-auto text-center" role="alert">' . htmlspecialchars($_GET['message']) . '</div>';
}
?>