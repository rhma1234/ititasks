<?php

// super global variables
// 1- $_POST
// 2- $_GET
// 3- $_REQUEST
// 4- $_SERVER
// 5- $_SESSION

if (isset($_POST['btn-register'])) {
    $name = $_POST['userName'];
    $email = $_POST['userEmail'];
    $password = $_POST['userPassword'];
    $image = $_FILES['userImage'];

    // التحقق من الحقول المطلوبة
    if (empty($name) || empty($email) || empty($password) || empty($image['name'])) {
        header("Location: register.php?error=missing_required_fields");
        exit;
    }

    // التحقق من صيغة الإيميل
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: register.php?error=invalid_email_format");
        exit;
    }

    // التحقق من نوع الصورة وحجمها
    $validExtensions = ['png', 'gif', 'jpg', 'jpeg'];
    if (!in_array(pathinfo($image['name'], PATHINFO_EXTENSION), $validExtensions)) {
        header("Location: register.php?error=invalid_image_format");
        exit;
    }
    if ($image['size'] > 2 * 1024 * 1024) {
        header("Location: register.php?error=invalid_image_size");
        exit;
    }

    // التحقق من تكرار الإيميل
    if (file_exists("data.json")) {
        $currentData = file_get_contents("data.json");
        $decodedData = json_decode($currentData, true);
        foreach ($decodedData as $user) {
            if ($user['email'] === $email) {
                header("Location: register.php?error=email_already_exists");
                exit;
            }
        }
    } else {
        file_put_contents("data.json", "[]");
        $decodedData = [];
    }

 
    if (!is_dir("images")) {
        mkdir("images");
    }
    $newImage = time() . "." . pathinfo($image['name'], PATHINFO_EXTENSION);
    move_uploaded_file($image['tmp_name'], "images/" . $newImage);


    $userData = [
        "name" => $name,
        "email" => $email,
        "password" => $password,
        "image" => $newImage
    ];
    $decodedData[] = $userData;
    $finalData = json_encode($decodedData);
    file_put_contents("data.json", $finalData);

    header("Location: login.php?message=registration_successful");
    exit;
}

if (isset($_POST['btn-login'])) {
    $email = $_POST['userEmail'];
    $password = $_POST['userPassword'];

    if (!file_exists("data.json")) {
        header("Location: login.php?error=no_users_found");
        exit;
    }

    $currentUsers = file_get_contents("data.json");
    $decodedData = json_decode($currentUsers, true);
    $userFound = false;

    foreach ($decodedData as $user) {
        if ($user['email'] === $email && $user['password'] === $password) {
            $userFound = true;
            header("Location: profile.php?name=" . urlencode($user['name']) . "&email=" . urlencode($user['email']) . "&image=" . urlencode($user['image']));
            exit;
        }
    }

    if (!$userFound) {
        header("Location: login.php?error=invalid_email_or_password");
        exit;
    }
}

?>