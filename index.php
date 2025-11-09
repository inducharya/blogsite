<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);

session_start();
require 'db.php';
include 'header.php';

// =========================
// CATEGORY MAPPING
// =========================
$categories = [
    1 => "Technology",
    2 => "Wildlife",
    3 => "Education",
    4 => "Travel",
    5 => "Food",
    6 => "Music"
];

// Fetch all blog posts with author names
$sql = "SELECT b.*, u.username 
        FROM blogpost b 
        JOIN user u ON b.user_id = u.id 
        ORDER BY b.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Blog</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background-color: #f4f7fa; font-family: 'Poppins', sans-serif; }
.container { max-width: 1200px; margin: 50px auto; padding: 0 15px; }
h2.page-title { text-align: center; font-weight: 700; margin-bottom: 50px; color: #2c3e50; }

.post-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px; }
.post-card { display: flex; flex-direction: column; justify-content: space-between; background: #fff; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.08); transition: transform 0.3s, box-shadow 0.3s; cursor: pointer; text-decoration: none; color: inherit; }
.post-card:hover { transform: translateY(-8px); box-shadow: 0 15px 35px rgba(0,0,0,0.15); }
.post-thumbnail { width: 100%; height: 220px; object-fit: cover; transition: transform 0.3s; }
.post-card:hover .post-thumbnail { transform: scale(1.05); }
.post-content-wrapper { padding: 20px; display: flex; flex-direction: column; flex-grow: 1; }
.post-title { font-size: 1.35rem; font-weight: 600; color: #2c3e50; margin-bottom: 10px; }
.post-title:hover { color: #3498db; }
.post-meta a { color: #2c3e50; text-decoration: none; }
.post-meta a:hover { text-decoration: underline; }
.post-content { flex-grow: 1; }

.action-row {
    margin-top: 12px;
    padding-top: 10px;
    border-top: 1px solid #eee;
    display: flex;
    align-items: center;
    gap: 20px;
    color: #555;
    flex-shrink: 0;
}

.action-row i {
    transition: transform 0.2s, color 0.2s;
}

.action-row i:hover {
    transform: scale(1.2);
    color: #3498db;
}

/* Like & bookmark colors */
.fa-thumbs-up.active { color: black; }
.fa-bookmark { color: red; } /* outline red initially */
.fa-bookmark.solid { color: red; } /* filled red when active */

.add-post-btn { position: fixed; bottom: 30px; right: 30px; background: #3498db; color: white; padding: 16px; border-radius: 100%; font-size: 1.6rem; box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
</style>
</head>

<body>
<div class="container">
<h2 class="page-title">Latest Blog Posts</h2>

<?php if ($result && $result->num_rows > 0): ?>
<div class="post-grid">

<?php while ($row = $result->fetch_assoc()): ?>
<?php
    $pid = $row['id'];

    $likeCount = $conn->query("SELECT COUNT(*) AS total FROM likes WHERE post_id=$pid")->fetch_assoc()['total'];
    $comCount = $conn->query("SELECT COUNT(*) AS total FROM comments WHERE post_id=$pid")->fetch_assoc()['total'];

    $saved = false;
    $liked = false;
    if (isset($_SESSION['user_id'])) {
        $uid = $_SESSION['user_id'];
        $saved = $conn->query("SELECT id FROM bookmarks WHERE user_id=$uid AND post_id=$pid")->num_rows > 0;
        $liked = $conn->query("SELECT id FROM likes WHERE user_id=$uid AND post_id=$pid")->num_rows > 0;
    }

    $postLink = "view.php?id=$pid";
?>
<div class="post-card">
    <div onclick="window.location='<?= $postLink ?>'">
        <?php if (!empty($row['thumbnail']) && file_exists($row['thumbnail'])): ?>
            <img src="<?= htmlspecialchars($row['thumbnail']) ?>" class="post-thumbnail">
        <?php else: ?>
            <img src="https://via.placeholder.com/600x300?text=No+Image" class="post-thumbnail">
        <?php endif; ?>
    </div>

    <div class="post-content-wrapper">
        <h3 class="post-title" onclick="window.location='<?= $postLink ?>'"><?= htmlspecialchars($row['title']) ?></h3>
        <p class="post-meta">
            <i class="fa-solid fa-user"></i>
            <a href="profile.php?id=<?= $row['user_id'] ?>" onclick="event.stopPropagation();"><?= htmlspecialchars($row['username']) ?></a>
            •
            <i class="fa-regular fa-clock"></i> <?= date("F j, Y", strtotime($row['created_at'])) ?>
        </p>
        <p class="post-content"><?= htmlspecialchars(substr($row['content'], 0, 200)) ?>...</p>

        <div class="action-row">
            <span>
                <i class="fa-regular fa-thumbs-up <?= $liked ? 'active' : '' ?>" style="cursor:pointer;" onclick="toggleLike(event, <?= $pid ?>, this)"></i> 
                <span class="like-count"><?= $likeCount ?></span>
            </span>

            <span>
                <i class="fa-regular fa-comment" style="cursor:pointer;" onclick="goToComments(event, <?= $pid ?>)"></i> 
                <span class="comment-count"><?= $comCount ?></span>
            </span>

            <?php if (isset($_SESSION['user_id'])): ?>
            <span>
                <i class="<?= $saved ? 'fa-solid fa-bookmark solid' : 'fa-regular fa-bookmark' ?>" style="cursor:pointer;" onclick="toggleBookmark(event, <?= $pid ?>, this)"></i>
            </span>
            <?php endif; ?>

            <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $row['user_id']): ?>
            <a href="edit.php?id=<?= $pid ?>" onclick="event.stopPropagation();"><i class="fa-solid fa-pen-to-square"></i></a>
            <a href="delete.php?id=<?= $pid ?>" onclick="event.stopPropagation(); return confirm('Are you sure?');"><i class="fa-solid fa-trash"></i></a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endwhile; ?>

</div>
<?php else: ?>
<p>No blog posts available.</p>
<?php endif; ?>
</div>

<?php if (isset($_SESSION['user_id'])): ?>
<a href="create.php" class="add-post-btn"><i class="fa-solid fa-plus"></i></a>
<?php endif; ?>

<script>
// LIKE TOGGLE
function toggleLike(e, postId, elem) {
    e.stopPropagation();
    fetch('like.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'post_id=' + postId
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            elem.nextElementSibling.textContent = data.likes;
            elem.classList.toggle('active');
        } else {
            alert(data.message);
        }
    });
}

// BOOKMARK TOGGLE
function toggleBookmark(e, postId, elem) {
    e.stopPropagation();
    fetch('save.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'post_id=' + postId
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            if(data.bookmarked){
                elem.classList.remove('fa-regular');
                elem.classList.add('fa-solid','solid');
            } else {
                elem.classList.remove('fa-solid','solid');
                elem.classList.add('fa-regular');
            }
        } else {
            alert(data.message);
        }
    });
}

// COMMENT CLICK → GO TO VIEW PAGE BOTTOM
function goToComments(e, postId) {
    e.stopPropagation();
    window.location.href = 'view.php?id=' + postId + '#comments';
}
</script>

<?php include 'footer.php'; ?>
</body>
</html>
