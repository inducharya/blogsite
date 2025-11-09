<?php
require 'db.php';
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];

// Fetch current data
$stmt = $conn->prepare("SELECT username, email, bio, profile_pic FROM user WHERE id=?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

?>

<div class="container" style="max-width:600px; margin-top:40px;">
    <h2>Edit Profile</h2>
    <form action="update_profile.php" method="POST" enctype="multipart/form-data">

        <label>Profile Picture:</label><br>
        <?php if (!empty($user['profile_pic'])): ?>
            <img src="<?= $user['profile_pic'] ?>" width="120" style="border-radius:50%;"><br><br>
        <?php endif; ?>
        <input type="file" name="profile_pic"><br><br>

        <label>Bio:</label>
        <textarea name="bio" class="form-control" rows="4"><?= htmlspecialchars($user['bio']) ?></textarea><br>

        <button class="btn btn-primary" type="submit">Save Changes</button>
    </form>
</div>

<?php include 'footer.php'; ?>
