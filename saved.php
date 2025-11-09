<?php
require 'db.php';
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];

$sql = "SELECT b.* FROM bookmarks bm 
        JOIN blogpost b ON bm.post_id = b.id 
        WHERE bm.user_id = $uid
        ORDER BY bm.id DESC";

$result = $conn->query($sql);
?>

<div class="container" style="max-width:900px;margin-top:40px;">
<h2>Saved Posts</h2>
<hr>

<?php if ($result->num_rows > 0): ?>
    <?php while ($post = $result->fetch_assoc()): ?>
        <div style="padding:10px 0;border-bottom:1px solid #ddd;">
            <a href="view.php?id=<?= $post['id'] ?>" style="font-size:1.3rem;">
                <?= htmlspecialchars($post['title']) ?>
            </a>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No saved posts.</p>
<?php endif; ?>

</div>

<?php include 'footer.php'; ?>
