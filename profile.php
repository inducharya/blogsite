<?php
require 'db.php';
include 'header.php';

// ✅ Get user ID
$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// ✅ Fetch user details
$stmt = $conn->prepare("SELECT username, email, bio, profile_pic FROM user WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$userResult = $stmt->get_result();

if ($userResult->num_rows == 0) {
    echo "<div class='container mt-5'><h2>User not found</h2></div>";
    include 'footer.php';
    exit();
}

$user = $userResult->fetch_assoc();

// ✅ Fetch user posts
$postQuery = $conn->prepare("SELECT id, title, created_at FROM blogpost WHERE user_id = ? ORDER BY created_at DESC");
$postQuery->bind_param("i", $user_id);
$postQuery->execute();
$posts = $postQuery->get_result();

// ✅ Count bookmarks
$bookmarkCount = $conn->query("SELECT COUNT(*) AS total FROM bookmarks WHERE user_id = $user_id")->fetch_assoc()['total'];
?>

<div class="container" style="max-width:900px;margin-top:40px;">

    <!-- ✅ PROFILE PICTURE -->
    <?php if (!empty($user['profile_pic'])): ?>
        <img src="<?= $user['profile_pic'] ?>" 
             style="width:140px;height:140px;border-radius:50%;object-fit:cover;border:3px solid #3498db;">
    <?php else: ?>
        <img src="https://via.placeholder.com/140" 
             style="width:140px;height:140px;border-radius:50%;object-fit:cover;border:3px solid #ccc;">
    <?php endif; ?>

    <!-- ✅ USERNAME -->
    <h2 style="font-weight:700;margin-top:15px;"><?= htmlspecialchars($user['username']) ?></h2>

    <!-- ✅ EMAIL -->
    <p style="font-size:1.1rem;color:#555;">Email: <?= htmlspecialchars($user['email']) ?></p>

    <!-- ✅ BIO -->
    <p style="font-size:1rem;color:#444;max-width:700px;">
        <?= nl2br(htmlspecialchars($user['bio'] ?: 'No bio added yet.')) ?>
    </p>

    <!-- ✅ EDIT PROFILE BUTTON (only for owner) -->
    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user_id): ?>
        <a href="edit_profile.php" class="btn btn-outline-primary" style="margin-bottom:20px;">
            Edit Profile
        </a>
    <?php endif; ?>

    <!-- ✅ SHOW SAVED POSTS COUNT -->
    <p><strong>Saved Posts:</strong> <?= $bookmarkCount ?></p>

    <hr>

    <!-- ✅ USER POSTS LIST -->
    <h3 style="margin-top:30px;">User's Posts</h3>

    <?php if ($posts->num_rows > 0): ?>
        <?php while ($p = $posts->fetch_assoc()): ?>
            <div style="padding:10px 0;border-bottom:1px solid #ddd;">
                <a href="view.php?id=<?= $p['id'] ?>" 
                   style="font-size:1.2rem;color:#3498db;text-decoration:none;">
                    <?= htmlspecialchars($p['title']) ?>
                </a>
                <br>
                <small style="color:#777;">
                    Posted on <?= date("F j, Y", strtotime($p['created_at'])) ?>
                </small>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No posts created by this user.</p>
    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>
