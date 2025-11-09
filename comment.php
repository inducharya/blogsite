<?php
require 'db.php';
session_start();

// ✅ Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("You must login to comment.");
}

$user_id = intval($_SESSION['user_id']);

// Function to redirect back to post
function redirect_to_post($post_id) {
    header("Location: view.php?id=" . $post_id);
    exit();
}

// ==========================
// ADD COMMENT
// ==========================
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $post_id = intval($_POST['post_id']);
    $comment = trim($_POST['comment']);

    if ($comment === "") {
        die("Comment cannot be empty.");
    }

    $sql = "INSERT INTO comments (post_id, user_id, comment) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $post_id, $user_id, $comment);

    if ($stmt->execute()) {
        redirect_to_post($post_id);
    } else {
        echo "Error saving comment: " . $conn->error;
    }
}

// ==========================
// EDIT COMMENT
// ==========================
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $comment_id = intval($_POST['comment_id']);
    $comment = trim($_POST['comment']);

    if ($comment === "") {
        die("Comment cannot be empty.");
    }

    // Only allow editing own comments
    $sql = "UPDATE comments SET comment = ? WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $comment, $comment_id, $user_id);

    if ($stmt->execute()) {
        // Get post_id to redirect
        $result = $conn->query("SELECT post_id FROM comments WHERE id = $comment_id");
        if ($row = $result->fetch_assoc()) {
            redirect_to_post($row['post_id']);
        } else {
            echo "Comment not found.";
        }
    } else {
        echo "Error updating comment: " . $conn->error;
    }
}

// ==========================
// DELETE COMMENT
// ==========================
if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    $comment_id = intval($_POST['comment_id']);

    // Only allow deleting own comments
    $sql = "DELETE FROM comments WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $comment_id, $user_id);

    if ($stmt->execute()) {
        redirect_to_post(intval($_POST['post_id']));
    } else {
        echo "Error deleting comment: " . $conn->error;
    }
}

// ==========================
// FETCH COMMENTS FOR POST
// ==========================
if (isset($_GET['post_id'])) {
    $post_id = intval($_GET['post_id']);
    $comments = $conn->query("SELECT c.*, u.username 
                              FROM comments c 
                              JOIN users u ON c.user_id = u.id 
                              WHERE post_id = $post_id 
                              ORDER BY c.id DESC");
} else {
    die("Post ID not provided.");
}

?>

<!-- HTML to display comments -->
<h3>Comments</h3>
<?php while ($row = $comments->fetch_assoc()): ?>
    <div style="border:1px solid #ccc; padding:10px; margin-bottom:5px;">
        <strong><?php echo htmlspecialchars($row['username']); ?>:</strong>
        <p><?php echo htmlspecialchars($row['comment']); ?></p>

        <?php if ($row['user_id'] === $user_id): ?>
            <!-- Edit Form -->
            <form method="POST" style="display:inline;">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="comment_id" value="<?php echo $row['id']; ?>">
                <input type="text" name="comment" value="<?php echo htmlspecialchars($row['comment']); ?>" required>
                <button type="submit">Update</button>
            </form>

            <!-- Delete Form -->
            <form method="POST" style="display:inline;">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="comment_id" value="<?php echo $row['id']; ?>">
                <input type="hidden" name="post_id" value="<?php echo $post_id; ?>">
                <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
        <?php endif; ?>
    </div>
<?php endwhile; ?>

<!-- Add Comment Form -->
<form method="POST">
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="post_id" value="<?php echo $post_id; ?>">
    <textarea name="comment" placeholder="Add your comment..." required></textarea><br>
    <button type="submit">Post Comment</button>
</form>

