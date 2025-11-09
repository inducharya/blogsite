<?php
require 'db.php';
session_start();

$uid = $_SESSION['user_id'];
$bio = $_POST['bio'];

// ✅ Upload profile image
$picPath = "";

if (!empty($_FILES['profile_pic']['name'])) {
    $file = $_FILES['profile_pic'];
    $folder = "uploads/profile/";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $picPath = $folder . time() . "_" . basename($file['name']);
    move_uploaded_file($file['tmp_name'], $picPath);

    // Update with picture
    $stmt = $conn->prepare("UPDATE user SET bio=?, profile_pic=? WHERE id=?");
    $stmt->bind_param("ssi", $bio, $picPath, $uid);
} else {
    // Update without picture
    $stmt = $conn->prepare("UPDATE user SET bio=? WHERE id=?");
    $stmt->bind_param("si", $bio, $uid);
}

$stmt->execute();

header("Location: profile.php?id=$uid");
