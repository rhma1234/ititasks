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
    $user = $database->show("users", $id);
    if (!$user) {
        header("Location: allUsers.php?error=User not found");
        exit;
    }
}

if (isset($_POST['btn-update'])) {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if (empty($name) || empty($email)) {
        header("Location: update.php?id=$id&error=All fields are required");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: update.php?id=$id&error=Invalid email format");
        exit;
    }

    $database->update("users", ["name" => $name, "email" => $email], $id);
    header("Location: allUsers.php?message=User updated successfully");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h3 class="mb-0">✏️ Edit User</h3>
                </div>
                <div class="card-body p-4">
                    <?php
                    if (isset($_GET['error'])) {
                        echo '<div class="alert alert-danger text-center" role="alert">' . htmlspecialchars($_GET['error']) . '</div>';
                    }
                    ?>
                    <form method="POST" action="">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']); ?>">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Name</label>
                            <input type="text" name="name" value="<?= htmlspecialchars($user['name']); ?>" class="form-control form-control-lg rounded-3" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" class="form-control form-control-lg rounded-3" required>
                        </div>
                        <div class="d-flex justify-content-between mt-4">
                            <button type="submit" name="btn-update" class="btn btn-success px-4 rounded-3">✅ Update</button>
                            <a href="allUsers.php" class="btn btn-outline-danger px-4 rounded-3">❌ Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>