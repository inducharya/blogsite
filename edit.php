<?php
require 'db.php';
include 'header.php';

// ✅ Check login
if (!isset($_SESSION['user_id'])) {
    echo "<p>❌ Please <a href='login.php'>login</a> to edit a post.</p>";
    include 'footer.php';
    exit();
}

// ✅ Get post ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ✅ Fetch post details
$sql = "SELECT * FROM blogpost WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<p>⚠️ Post not found!</p>";
    include 'footer.php';
    exit();
}

$post = $result->fetch_assoc();

// ✅ Only author can edit
if ($post['user_id'] != $_SESSION['user_id']) {
    echo "<p>❌ You are not allowed to edit this post.</p>";
    include 'footer.php';
    exit();
}

// ✅ Update post on form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category = trim($_POST['category']);
    $thumbnail = $post['thumbnail']; // keep old if not replaced

    // ✅ Handle thumbnail update
    if (!empty($_FILES['thumbnail']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($_FILES["thumbnail"]["name"]);
        move_uploaded_file($_FILES["thumbnail"]["tmp_name"], $target_file);
        $thumbnail = $target_file;
    }

    $update = "UPDATE blogpost SET title=?, content=?, category=?, thumbnail=? WHERE id=?";
    $stmt = $conn->prepare($update);
    $stmt->bind_param("ssssi", $title, $content, $category, $thumbnail, $id);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Post updated successfully!'); window.location='view.php?id=$id';</script>";
    } else {
        echo "<p>❌ Error: " . $stmt->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Post</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f9fafc;
      font-family: 'Poppins', sans-serif;
    }
    .container {
      max-width: 700px;
      margin-top: 60px;
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }
    h2 {
      text-align: center;
      color: #007bff;
      font-weight: 600;
      margin-bottom: 25px;
    }
    label {
      font-weight: 500;
      margin-top: 10px;
    }
    input, textarea, select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 8px;
      margin-top: 5px;
    }
    button {
      background-color: #007bff;
      color: white;
      border: none;
      padding: 12px 18px;
      border-radius: 8px;
      margin-top: 20px;
      width: 100%;
      transition: background-color 0.3s;
    }
    button:hover {
      background-color: #0056b3;
    }
    .preview-img {
      margin-top: 15px;
      border-radius: 10px;
      max-height: 180px;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>✏️ Edit Your Post</h2>
  <form method="POST" enctype="multipart/form-data">
    
    <label>Title:</label>
    <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" required>

    <label>Category:</label>
    <input type="text" name="category" value="<?= htmlspecialchars($post['category']) ?>" required>

    <label>Content:</label>
    <textarea name="content" rows="7" required><?= htmlspecialchars($post['content']) ?></textarea>

    <label>Thumbnail:</label>
    <input type="file" name="thumbnail" accept="image/*">
    
    <?php if (!empty($post['thumbnail'])): ?>
      <img src="<?= htmlspecialchars($post['thumbnail']) ?>" class="preview-img" alt="Thumbnail">
    <?php endif; ?>

    <button type="submit">💾 Update Post</button>
  </form>
</div>

</body>
</html>

<?php include 'footer.php'; ?>
