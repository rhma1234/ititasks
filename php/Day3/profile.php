<?php
if (!isset($_GET['name']) || !isset($_GET['email']) || !isset($_GET['image'])) {
    header("Location: login.php?error=unauthorized_access");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
</head>
<body>
    <h1>Profile</h1>
    <img src="images/<?php echo $_GET['image']; ?>" width="100">
    <p>Name: <?php echo $_GET['name']; ?></p>
    <p>Email: <?php echo $_GET['email']; ?></p>
</body>
</html>