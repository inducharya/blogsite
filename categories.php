<?php
require 'db.php';
include 'header.php';

// Fetch all categories
$catsRes = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
if (!$catsRes) {
    die("Category query failed: " . $conn->error);
}

$cat_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$posts = null;
$catName = '';

if ($cat_id) {
    // Get posts in selected category (column name updated to 'category')
    $stmt = $conn->prepare("
        SELECT b.id, b.title, b.thumbnail, b.content, b.created_at, u.username
        FROM blogpost b
        LEFT JOIN user u ON b.user_id = u.id
        WHERE b.category = ?
        ORDER BY b.created_at DESC
    ");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("i", $cat_id);
    $stmt->execute();
    $posts = $stmt->get_result();

    // Get category name
    $cstmt = $conn->prepare("SELECT name FROM categories WHERE id = ?");
    if (!$cstmt) {
        die("Prepare failed: " . $conn->error);
    }
    $cstmt->bind_param("i", $cat_id);
    $cstmt->execute();
    $cRes = $cstmt->get_result();
    $row = $cRes->fetch_assoc();
    $catName = $row['name'] ?? '';
}
?>

<div class="container" style="max-width:1100px;margin:40px auto;">
  <h2>Categories</h2>
  <div style="display:flex;gap:12px;flex-wrap:wrap;">
    <?php if ($catsRes->num_rows > 0): ?>
      <?php while ($c = $catsRes->fetch_assoc()): ?>
        <a href="categories.php?id=<?= $c['id'] ?>"
           style="background:#f1f5f9;padding:8px 12px;border-radius:8px;text-decoration:none;color:#333;">
          <?= htmlspecialchars($c['name']) ?>
        </a>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No categories found. Please add some in your database.</p>
    <?php endif; ?>
  </div>

  <?php if ($cat_id): ?>
    <hr>
    <h3>Posts in: <?= htmlspecialchars($catName) ?></h3>

    <?php if ($posts && $posts->num_rows > 0): ?>
      <?php while ($p = $posts->fetch_assoc()): ?>
        <div style="padding:12px 0;border-bottom:1px solid #eee;">
          <a href="view.php?id=<?= $p['id'] ?>" style="font-weight:600;color:#007bff;">
            <?= htmlspecialchars($p['title']) ?>
          </a>
          <div style="color:#666;font-size:0.9rem;">
            by <?= htmlspecialchars($p['username']) ?> • <?= date("F j, Y", strtotime($p['created_at'])) ?>
          </div>
          <p><?= nl2br(htmlspecialchars(substr($p['content'], 0, 200))) ?>...</p>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No posts in this category yet.</p>
    <?php endif; ?>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
