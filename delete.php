<?php
require 'db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ✅ Check if logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // ✅ Check ownership
    $stmt = $conn->prepare("SELECT user_id FROM blogpost WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        header("Location: index.php");
        exit();
    }

    $post = $result->fetch_assoc();

    // ✅ Only owner can delete
    if ($post['user_id'] == $user_id) {
        $delete = $conn->prepare("DELETE FROM blogpost WHERE id = ? AND user_id = ?");
        $delete->bind_param("ii", $id, $user_id);
        $delete->execute();
    }
}

header("Location: index.php");
exit();
?>
