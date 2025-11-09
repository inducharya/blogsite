<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

require 'db.php';

// ✅ Avatar function
function getUserAvatar($conn, $user_id, $size = "nav") {
    $stmt = $conn->prepare("SELECT username, profile_pic FROM user WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user) return "";

    $username = $user["username"];
    $profile = $user["profile_pic"];

    // ✅ Profile picture exists
    if (!empty($profile) && file_exists($profile)) {
        return "<img src='$profile' alt='avatar' class='avatar-$size'>";
    }

    // ✅ Initial avatar
    $initial = strtoupper(substr($username, 0, 1));

    return "<div class='avatar-$size avatar-text'>$initial</div>";
}

// Get the current page name
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>My Blog</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    * { box-sizing: border-box; }

    body {
      font-family: "Poppins", sans-serif;
      margin: 0;
      background: #fff;
      color: #333;
    }

    /* ✅ Header with glow hover effect */
    header {
      background: linear-gradient(90deg, #007bff, #00aaff);
      color: #fff;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      transition: 0.3s ease;
    }
    header:hover {
      box-shadow: 0 6px 18px rgba(0,0,0,0.25);
    }

    /* ✅ Logo with a nice hover pop effect */
    header h1 {
      font-size: 1.8rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 8px;
      margin: 0;
      transition: 0.3s ease;
    }
    header h1:hover {
      transform: scale(1.05);
      text-shadow: 0px 0px 10px rgba(255,255,255,0.7);
    }

    /* ✅ NAVBAR AVATAR */
    .avatar-nav {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid rgba(255,255,255,0.7);
      cursor: pointer;
      transition: 0.2s ease;
    }
    .avatar-nav:hover {
      transform: scale(1.1);
      border-color: #fff;
    }

    /* ✅ Text-based avatars */
    .avatar-text {
      display: flex !important;
      justify-content: center;
      align-items: center;
      background: #005f99;
      color: white;
      font-weight: 600;
      border-radius: 50%;
    }

    /* ✅ SIDE MENU AVATAR */
    .avatar-side {
      width: 90px;
      height: 90px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid rgba(255,255,255,0.85);
      box-shadow: 0 0 15px rgba(255,255,255,0.4);
      transition: 0.3s ease;
    }
    .avatar-side:hover {
      transform: scale(1.08);
      box-shadow: 0 0 25px rgba(255,255,255,0.8);
    }

    .nav-and-search { display: flex; align-items: center; gap: 20px; }

    .side-menu-toggle {
      background: none;
      border: none;
      font-size: 26px;
      color: white;
      cursor: pointer;
      margin-right: 15px;
      padding: 0;
      display: flex;
      align-items: center;  /* ✅ correct */
      justify-content: center; /* optional: centers horizontally inside button */
      width: 40px;  /* optional: fixes consistent width */
      height: 40px; /* optional: fixes consistent height */
    }

    .search-bar {
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .search-bar input {
      padding: 6px 12px;
      border-radius: 6px;
      border: none;
      width: 180px;
    }
    .search-bar button {
      border: none;
      background: white;
      color: #007bff;
      padding: 6px 12px;
      border-radius: 6px;
    }

    nav {
      display: flex;
      align-items: center;
      gap: 20px;
    }
    nav a {
      text-decoration: none;
      color: white;
      padding: 8px 14px;
      border-radius: 8px;
      display: flex;
      gap: 6px;
      align-items: center;
    }
    nav a:hover {
      background-color: rgba(255,255,255,0.25);
    }

    /* SIDE MENU */
    #sideMenu {
      position: fixed; top:0; left:0;
      width: 270px; height:100vh;
      background: linear-gradient(90deg, #007bff, #00aaff);
      transform: translateX(-300px);
      transition: 0.3s;
      z-index: 9999;
      padding-top:20px;
      color:white;
      text-align: center;
    }
    #sideMenu.open {
      transform: translateX(0);
    }

    #sideMenuOverlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.4);
      display:none;
      z-index: 9998;
    }
    #sideMenuOverlay.show {
      display:block;
    }

    .side-head {
      display:flex;
      justify-content:space-between;
      padding:15px;
      border-bottom:1px solid #333;
    }

    .side-links {
      list-style:none;
      padding:15px;
      margin:0;
      text-align: left;
    }

    .side-links li { margin-bottom:12px; }

    .side-links a {
      color:white;
      display:flex;
      gap:10px;
      padding:8px;
      border-radius:6px;
      text-decoration:none;
      align-items:center;
    }

    .header-space { height:70px; }
  </style>
</head>

<body>

<header>
  <button id="sideMenuBtn" class="side-menu-toggle">
      <i class="fa-solid fa-bars"></i>
  </button>

  <h1><i class="fa-solid fa-pen-nib"></i> Blogger</h1>

  <div class="nav-and-search">

    <?php if ($current_page === 'index.php'): ?>
      <form action="search.php" method="GET" class="search-bar">
        <input type="text" name="q" placeholder="Search posts..." required />
        <button><i class="fa-solid fa-magnifying-glass"></i></button>
      </form>
    <?php endif; ?>

    <nav>
      <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>

      <?php if (isLoggedIn()): ?>
          <a href="create.php"><i class="fa-solid fa-plus"></i> Add Post</a>

          <!-- ✅ NAVBAR PROFILE AVATAR -->
          <a href="profile.php?id=<?= $_SESSION['user_id'] ?>" style="padding:0;">
              <?= getUserAvatar($conn, $_SESSION['user_id'], "nav") ?>
          </a>

      <?php else: ?>
          <a href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
          <a href="register.php"><i class="fa-solid fa-user-plus"></i> Register</a>
      <?php endif; ?>
    </nav>

  </div>
</header>

<div class="header-space"></div>

<div id="sideMenuOverlay"></div>

<div id="sideMenu">

  <div class="side-head">
    <h3>Menu</h3>
    <button id="sideCloseBtn" style="background:none;border:none;color:white;font-size:20px;">
      <i class="fa-solid fa-xmark"></i>
    </button>
  </div>

  <!-- ✅ SIDE MENU AVATAR DISPLAY -->
  <?php if (isLoggedIn()): ?>
      <br>
      <?= getUserAvatar($conn, $_SESSION['user_id'], "side") ?>
      <p style="font-size:1.1rem; font-weight:600; margin-top:10px;">
          <?= $_SESSION['username'] ?>
      </p>
  <?php endif; ?>

  <ul class="side-links">
    <li><a href="index.php"><i class="fa-solid fa-house"></i> Home</a></li>
    <?php if (isLoggedIn()): ?>
      <li><a href="profile.php?id=<?= $_SESSION['user_id'] ?>"><i class="fa-solid fa-user"></i> Profile</a></li>
      <li><a href="saved.php"><i class="fa-solid fa-bookmark"></i> Saved</a></li>
    <?php endif; ?>
    <li><a href="categories.php"><i class="fa-solid fa-list"></i> Categories</a></li>
    <li><a href="services.php"><i class="fa-solid fa-gear"></i> Services</a></li>
    <li><a href="contact.php"><i class="fa-solid fa-envelope"></i> Contact</a></li>
    <?php if (isLoggedIn()): ?>
      <li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
    <?php else: ?>
      <li><a href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Login</a></li>
      <li><a href="register.php"><i class="fa-solid fa-user-plus"></i> Register</a></li>
    <?php endif; ?>
  </ul>

</div>

<script>
  const sideBtn = document.getElementById("sideMenuBtn");
  const sideMenu = document.getElementById("sideMenu");
  const closeBtn = document.getElementById("sideCloseBtn");
  const overlay = document.getElementById("sideMenuOverlay");

  sideBtn.onclick = () => {
    sideMenu.classList.add("open");
    overlay.classList.add("show");
  };

  closeBtn.onclick = overlay.onclick = () => {
    sideMenu.classList.remove("open");
    overlay.classList.remove("show");
  };
</script>

</body>
</html>
