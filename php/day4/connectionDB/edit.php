<?php
require 'index.php';
require 'home.php';

if (!isset($_GET['id'])) {
    header("Location: profile.php?error=Invalid user");
    exit();
}

$id = $_GET['id'];

// ✅ جلب بيانات اليوزر
$userData = "SELECT * FROM users WHERE id=$id";
$user = $connection->query($userData)->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "<div class='alert alert-danger text-center'>User not found</div>";
    exit();
}

 
if (isset($_POST['update'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];

    $updateQuery = "UPDATE users SET name='$name', email='$email' WHERE id=$id";
    if ($connection->query($updateQuery)) {
        header("Location: profile.php?msg=User updated successfully");
        exit();
    } else {
        echo "<div class='alert alert-danger text-center'>Error updating user</div>";
    }
}
?>


<div class="w-50 m-auto mt-5">
    <form method="POST">
        <div class="form-group mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo $user['name']; ?>" required>
        </div>

        <div class="form-group mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>" required>
        </div>

        <button type="submit" name="update" class="btn btn-success">Update</button>
        <a href="profile.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
