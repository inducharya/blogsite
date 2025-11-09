<?php
require 'db.php';
require 'header.php';

// basic check
if (!isset($_GET['q']) || trim($_GET['q']) === "") {
    echo "<div style='width:80%;margin:40px auto;text-align:center;'>
            <h2>Please enter a search term 🔍</h2>
          </div>";
    require 'footer.php';
    exit();
}

$q = trim($_GET['q']);
$q_norm = mb_strtolower($q);         // normalized for comparisons
$q_like = "%" . $q_norm . "%";

// ------ 1) Try exact / CSV category matches first (case-insensitive) ------
// This finds rows where category = 'technology' OR category contains 'technology' in a comma list e.g. "music, technology"
$sqlCat = "
    SELECT * FROM blogpost
    WHERE LOWER(category) = ?
      OR FIND_IN_SET(?, REPLACE(LOWER(category), ' ', ''))
";
$stmtCat = $conn->prepare($sqlCat);
if ($stmtCat === false) {
    die("Prepare failed: " . $conn->error);
}
$stmtCat->bind_param("ss", $q_norm, $q_norm);
$stmtCat->execute();
$resCat = $stmtCat->get_result();

// If we found category-matching posts, show only them
if ($resCat && $resCat->num_rows > 0) {
    $result = $resCat;
    $showing_category_only = true;
} else {
    // ------ 2) No category exact match found -> fallback to general search (title/content/category) ------
    $sql = "
        SELECT * FROM blogpost
        WHERE LOWER(category) LIKE ?
           OR LOWER(title) LIKE ?
           OR LOWER(content) LIKE ?
        ORDER BY created_at DESC
    ";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("sss", $q_like, $q_like, $q_like);
    $stmt->execute();
    $result = $stmt->get_result();
    $showing_category_only = false;
}
?>

<div style="width:85%; margin:40px auto;">
    <h2 style="font-weight:600;">
        Search Results for: <span style="color:#007bff;"><?= htmlspecialchars($q) ?></span>
        <?php if ($showing_category_only): ?>
            <small style="font-weight:400;color:#666;"> — showing posts in category</small>
        <?php endif; ?>
    </h2>
    <hr>

    <?php if (!$result || $result->num_rows === 0): ?>
        <p style="font-size:1.1rem; margin-top:20px;">No posts found 😕</p>
    <?php else: ?>

        <?php while ($post = $result->fetch_assoc()): ?>
            <div style="margin:25px 0; padding:20px; border-radius:10px;
                        background:#f3f9ff; border-left:5px solid #007bff;">

                <a href="view.php?id=<?= $post['id'] ?>"
                   style="font-size:1.5rem; font-weight:600; color:#007bff; text-decoration:none;">
                    <?= htmlspecialchars($post['title']) ?>
                </a>

                <p style="color:#007bff; font-weight:bold; margin:6px 0;">
                    Category: <?= htmlspecialchars($post['category']) ?>
                </p>

                <p style="margin-top:10px;color:#555;">
                    <?= htmlspecialchars(substr(strip_tags($post['content']), 0, 180)) ?>...
                </p>

                <a href="view.php?id=<?= $post['id'] ?>"
                   style="color:#0056d6; text-decoration:underline; font-weight:500;">
                    Read More →
                </a>
            </div>
        <?php endwhile; ?>

    <?php endif; ?>
</div>

<?php require 'footer.php'; ?>
