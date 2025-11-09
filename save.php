<?php
require 'db.php';
session_start();

// Only logged-in users can bookmark
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Login required']);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $post_id = intval($_POST['post_id']);
    $user_id = intval($_SESSION['user_id']);

    // Check if already bookmarked
    $check = $conn->prepare("SELECT id FROM bookmarks WHERE user_id=? AND post_id=?");
    $check->bind_param("ii", $user_id, $post_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // Remove bookmark
        $delete = $conn->prepare("DELETE FROM bookmarks WHERE user_id=? AND post_id=?");
        $delete->bind_param("ii", $user_id, $post_id);
        $delete->execute();
        $bookmarked = false;
    } else {
        // Add bookmark
        $insert = $conn->prepare("INSERT INTO bookmarks(user_id, post_id) VALUES(?, ?)");
        $insert->bind_param("ii", $user_id, $post_id);
        $insert->execute();
        $bookmarked = true;
    }

    // Return JSON response
    echo json_encode([
        'success' => true,
        'bookmarked' => $bookmarked
    ]);
    exit();
}

// For non-POST requests
echo json_encode(['success' => false, 'message' => 'Invalid request']);
exit();
?>
