<?php
require 'db.php';

// =========================
// HANDLE COMMENT ACTIONS
// =========================
session_start(); // Only if not already started in header.php
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Handle POST actions (Add/Edit/Delete comment)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user_id > 0) {
    $action = $_POST['action'] ?? 'add';
    $comment_text = trim($_POST['comment'] ?? '');
    $comment_id = intval($_POST['comment_id'] ?? 0);

    if ($action === 'add' && $comment_text !== '') {
        $sql = "INSERT INTO comments (post_id, user_id, comment) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iis", $id, $user_id, $comment_text);
        $stmt->execute();
        header("Location: view.php?id=$id");
        exit();
    }

    if ($action === 'edit' && $comment_text !== '' && $comment_id > 0) {
        $sql = "UPDATE comments SET comment = ? WHERE id = ? AND user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sii", $comment_text, $comment_id, $user_id);
        $stmt->execute();
        header("Location: view.php?id=$id");
        exit();
    }

    if ($action === 'delete' && $comment_id > 0) {
        $sql = "DELETE FROM comments WHERE id = ? AND user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $comment_id, $user_id);
        $stmt->execute();
        header("Location: view.php?id=$id");
        exit();
    }
}

// =========================
// FETCH POST DATA
// =========================
$sql = "SELECT b.*, u.username 
        FROM blogpost b 
        JOIN user u ON b.user_id = u.id 
        WHERE b.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    echo "<div class='container mt-5'><h2>Post not found</h2></div>";
    include 'footer.php';
    exit();
}

// Get like count
$likeQuery = $conn->prepare("SELECT COUNT(*) AS total FROM likes WHERE post_id = ?");
$likeQuery->bind_param("i", $id);
$likeQuery->execute();
$likeCount = $likeQuery->get_result()->fetch_assoc()['total'];

include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($post['title']) ?></title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* Your CSS styling from before */
.post-container { max-width: 900px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); font-family: 'Poppins', sans-serif; }
.post-title { font-size: 2rem; font-weight: 700; margin-bottom: 15px; color: #2c3e50; }
.post-meta { color: #7f8c8d; margin-bottom: 20px; }
img.post-thumb { width: 100%; border-radius: 10px; margin-bottom: 20px; }
.medium-like-btn { background: #ffffff; color: #444; border: 1px solid #d0d0d0; padding: 7px 18px; border-radius: 25px; font-size: 0.95rem; font-weight: 500; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: 0.25s ease; }
.medium-like-btn:hover { background: #f5f5f5; border-color: #000; color: #000; }
.medium-like-btn i { font-size: 1rem; }
.like-count { font-size: 1rem; margin-left: 8px; color: #333; }
.comment-box { margin-top: 30px; }
.comment-box textarea { width: 100%; height: 130px; padding: 12px; border-radius: 10px; border: 1px solid #ccc; resize: vertical; font-size: 1rem; }
.comment-box button { margin-top: 12px; padding: 10px 20px; border: none; background: #3498db; color: white; border-radius: 8px; cursor: pointer; font-size: 1rem; }
.comment-box button:hover { background: #217ac7; }
.comment-display { margin-top: 30px; padding: 20px; background: #fafafa; border-radius: 10px; }
.comment-item { padding: 12px 0; border-bottom: 1px solid #e0e0e0; }
.comment-item:last-child { border-bottom: none; }
.comment-user { font-weight: 600; color: #2c3e50; }
.comment-text { margin-top: 4px; color: #555; }
.comment-form-inline { display: flex; gap: 10px; margin-top: 5px; }
.comment-form-inline input[type="text"] { flex: 1; padding: 6px 8px; border-radius: 5px; border: 1px solid #ccc; }
.comment-form-inline button { padding: 6px 12px; border-radius: 5px; border: none; cursor: pointer; }
</style>
</head>
<body>

<div class="post-container">

    <h1 class="post-title"><?= htmlspecialchars($post['title']) ?></h1>
    <p class="post-meta">
        <i class="fa-solid fa-user"></i> <?= htmlspecialchars($post['username']) ?> •
        <i class="fa-regular fa-clock"></i> <?= date("F j, Y", strtotime($post['created_at'])) ?>
    </p>

    <?php if (!empty($post['thumbnail']) && file_exists($post['thumbnail'])): ?>
        <img src="<?= htmlspecialchars($post['thumbnail']) ?>" class="post-thumb" alt="Thumbnail">
    <?php endif; ?>

    <?php if ($user_id > 0): ?>
        <form action="like.php" method="POST" style="display:inline;">
            <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
            <button type="submit" class="medium-like-btn"><i class="fa-regular fa-thumbs-up"></i> Like</button>
        </form>
        <span class="like-count">👍 <?= $likeCount ?> Likes</span>
    <?php else: ?>
        <span class="like-count">👍 <?= $likeCount ?> Likes</span>
        <p style="font-size:0.9rem;color:#888;">Login to like this post.</p>
    <?php endif; ?>

    <hr>

    <div style="font-size:1.1rem; line-height:1.7; color:#444;">
        <?= nl2br(htmlspecialchars($post['content'])) ?>
    </div>

    <hr>

    <div class="comment-box">
        <h3>Add Comment</h3>
        <?php if ($user_id > 0): ?>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <textarea name="comment" required placeholder="Write your comment..."></textarea>
                <button type="submit">Post Comment</button>
            </form>
        <?php else: ?>
            <p style="color:#777;">You must <a href="login.php">login</a> to comment.</p>
        <?php endif; ?>
    </div>

    <div class="comment-display">
        <h3>Comments</h3>
        <?php
        $com = $conn->prepare("SELECT c.*, u.username FROM comments c JOIN user u ON c.user_id = u.id WHERE c.post_id = ? ORDER BY c.id DESC");
        $com->bind_param("i", $id);
        $com->execute();
        $comments = $com->get_result();

        if ($comments->num_rows > 0):
            while ($c = $comments->fetch_assoc()):
        ?>
            <div class="comment-item">
                <div class="comment-user"><?= htmlspecialchars($c['username']) ?></div>
                <div class="comment-text"><?= htmlspecialchars($c['comment']) ?></div>

                <?php if ($c['user_id'] === $user_id): ?>
                    <form method="POST" class="comment-form-inline">
                        <input type="hidden" name="comment_id" value="<?= $c['id'] ?>">
                        <input type="hidden" name="action" value="edit">
                        <input type="text" name="comment" value="<?= htmlspecialchars($c['comment']) ?>" required>
                        <button type="submit">Update</button>
                    </form>
                    <form method="POST" class="comment-form-inline" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="comment_id" value="<?= $c['id'] ?>">
                        <input type="hidden" name="action" value="delete">
                        <button type="submit" style="background:#e74c3c;color:white;">Delete</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php
            endwhile;
        else:
            echo "<p style='color:#888;'>No comments yet.</p>";
        endif;
        ?>
    </div>

</div>

<?php include 'footer.php'; ?>
</body>
</html>
