<?php
require 'db.php';
require 'header.php';

// ✅ Only logged-in users can add posts
if (!isLoggedIn()) {
    echo "<p style='text-align:center;margin-top:50px;'>❌ Please <a href='login.php'>login</a> to add a post.</p>";
    include 'footer.php';
    exit();
}

$message = '';
$showSuccess = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    $title = trim($_POST['title']);
    $category = intval($_POST['category'] ?? 0);
    $content = trim($_POST['content']);
    $user_id = $_SESSION['user_id'];

    // Handle thumbnail upload
    $thumbnail = '';
    if (!empty($_FILES['thumbnail']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $fileName = time() . '_' . basename($_FILES['thumbnail']['name']);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $targetFile)) {
            $thumbnail = $targetFile;
        } else {
            $message = "<p class='msg error'>❌ Failed to upload thumbnail.</p>";
        }
    }

    // Insert post
    $sql = "INSERT INTO blogpost (user_id, title, category, content, thumbnail) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) die("<p class='msg error'>Prepare failed: " . $conn->error . "</p>");

    $stmt->bind_param("issss", $user_id, $title, $category, $content, $thumbnail);

    if ($stmt->execute()) {
        $showSuccess = true;
        $_POST = [];
    } else {
        $message = "<p class='msg error'>❌ Failed to add post: " . htmlspecialchars($stmt->error) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Post</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/easymde/dist/easymde.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
/* ✅ Fix header spacing on all pages */
body::before {
    content: "";
    display: block;
    height: 0px; /* matches .header-space */
}

body { 
    font-family: 'Poppins', sans-serif; 
    background: #f5f8ff; 
    color: #333; 
    margin:0; 
    padding:0;
}

/* Main container */
.container { 
    background: #fff; 
    margin:40px auto; 
    padding:35px 45px; 
    border-radius:12px; 
    box-shadow:0 4px 20px rgba(0,0,0,0.08); 
    width:90%; 
    max-width:750px; 
    position: relative;
}

h2 { 
    text-align:center; 
    color:#007bff; 
    margin-bottom:25px; 
    font-weight:600; 
}

label { 
    font-weight:500; 
    margin-top:15px; 
    display:block; 
    color:#333; 
}

input, select, textarea { 
    width:100%; 
    padding:10px 12px; 
    border-radius:8px; 
    border:1px solid #ccc; 
    margin-top:5px; 
    font-size:15px; 
    background:#fafafa; 
}

input:focus, textarea:focus, select:focus { 
    border-color:#007bff; 
    box-shadow:0 0 5px rgba(0,123,255,0.3); 
    outline:none; 
}

input[type=file] { 
    background:#fff; 
    border:1px solid #ddd; 
    padding:8px; 
}

button { 
    margin-top:25px; 
    width:100%; 
    padding:12px; 
    border:none; 
    border-radius:8px; 
    background:linear-gradient(90deg,#007bff,#00aaff); 
    color:white; 
    font-weight:600; 
    cursor:pointer; 
    transition:all 0.3s; 
}

button:hover { 
    background:linear-gradient(90deg,#00aaff,#007bff); 
    transform:translateY(-2px); 
}

.msg { 
    text-align:center; 
    margin-bottom:10px; 
    font-weight:500; 
}
.success { color: #28a745; }
.error { color: #dc3545; }

/* ✅ EasyMDE Editor */
.EasyMDEContainer { 
    background:#fff !important; 
    border-radius:8px; 
    border:1px solid #ddd !important; 
    box-shadow:0 2px 8px rgba(0,0,0,0.05); 
    overflow:hidden; 
    margin-top:10px; 
}

.editor-toolbar { 
    background:#f9fbff !important; 
    border-bottom:1px solid #ddd !important; 
    padding:5px 10px !important; 
    overflow-x:auto !important; 
}

.editor-toolbar button:hover { 
    background:#e7f3ff !important; 
    border-radius:6px; 
}

.CodeMirror { 
    background:#fff !important; 
    color:#333 !important; 
    font-family:'Poppins',sans-serif; 
    font-size:15px; 
    min-height:300px !important; 
}

/* ✅ Bottom success popup */
.success-popup {
  position: fixed;
  bottom: 30px;
  left: 50%;
  transform: translateX(-50%) translateY(50px);
  background: linear-gradient(135deg, #00aaff, #0077cc);
  color: #fff;
  padding: 15px 25px;
  border-radius: 50px;
  font-weight: 600;
  box-shadow: 0 8px 25px rgba(0,0,0,0.25);
  display: flex;
  align-items: center;
  gap: 20px;
  opacity: 0;
  transition: all 0.5s ease;
  z-index: 9999;
  min-width: 300px;
}
.success-popup.show {
  opacity: 1;
  transform: translateX(-50%) translateY(0);
}
.success-popup button {
  background: #fff;
  color: #00aaff;
  border: none;
  padding: 8px 15px;
  border-radius: 25px;
  cursor: pointer;
  font-weight: 600;
}
.success-popup button:hover {
  background: #e6f7ff;
}
</style>
</head>

<body>

<div class="container">
  <?php if ($message) echo $message; ?>
  
  <h2>📝 Create a New Post</h2>

  <form method="POST" enctype="multipart/form-data" id="createPostForm">
    
    <label>Title</label>
    <input type="text" name="title" placeholder="Enter post title" required 
           value="<?= isset($_POST['title']) ? htmlspecialchars($_POST['title']) : '' ?>">

    <label>Category</label>
    <select name="category" required>
        <option value="">Select Category</option>
        <option value="1">Technology</option>
        <option value="2">Wildlife</option>
        <option value="3">Education</option>
        <option value="4">Travel</option>
        <option value="5">Food</option>
        <option value="6">Music</option>
        <option value="7">Others</option>
    </select>

    <label>Body (Markdown Supported)</label>
    <textarea name="content" id="markdown" placeholder="Write your post content..." required>
      <?= isset($_POST['content']) ? htmlspecialchars($_POST['content']) : '' ?>
    </textarea>

    <label>Add Thumbnail</label>
    <input type="file" name="thumbnail" accept="image/*">

    <button type="submit">Publish Post</button>

  </form>

  <!-- ✅ Success Popup -->
  <div class="success-popup" id="successPopup">
     ✅ Post Published Successfully!
     <button onclick="window.location.href='index.php'">Go to Home</button>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/easymde/dist/easymde.min.js"></script>
<script>
const easyMDE = new EasyMDE({
  element: document.getElementById("markdown"),
  spellChecker: false,
  placeholder: "Write something awesome in Markdown...",
  forceSync: true,
  toolbar: [
    "bold","italic","heading","|",
    "quote","unordered-list","ordered-list","|",
    "link","image","code","table","|",
    "preview","side-by-side","fullscreen","|","guide"
  ]
});

// ✅ Show popup after success
<?php if ($showSuccess): ?>
document.getElementById('successPopup').classList.add('show');
<?php endif; ?>
</script>

<?php include 'footer.php'; ?>
</body>
</html>
