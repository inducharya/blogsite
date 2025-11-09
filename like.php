<?php
require 'db.php';
session_start();

// Only logged-in users can like
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Login required']);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $post_id = intval($_POST['post_id']);
    $user_id = $_SESSION['user_id'];

    // Check if user already liked this post
    $check = $conn->prepare("SELECT id FROM likes WHERE post_id=? AND user_id=?");
    $check->bind_param("ii", $post_id, $user_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows == 0) {
        // Add like
        $stmt = $conn->prepare("INSERT INTO likes(post_id,user_id) VALUES(?,?)");
        $stmt->bind_param("ii", $post_id, $user_id);
        $stmt->execute();
    } else {
        // Remove like (toggle)
        $stmt = $conn->prepare("DELETE FROM likes WHERE post_id=? AND user_id=?");
        $stmt->bind_param("ii", $post_id, $user_id);
        $stmt->execute();
    }

    // Get updated like count
    $likeCount = $conn->prepare("SELECT COUNT(*) AS total FROM likes WHERE post_id=?");
    $likeCount->bind_param("i", $post_id);
    $likeCount->execute();
    $likeResult = $likeCount->get_result()->fetch_assoc();

    echo json_encode([
        'success' => true,
        'likes' => $likeResult['total']
    ]);
    exit();
}

// For non-POST requests
echo json_encode(['success' => false, 'message' => 'Invalid request']);
exit();
?>
