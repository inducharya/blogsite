<?php
require 'db.php';
session_start(); // ✅ Must be here before any output

// ✅ PROCESS LOGIN BEFORE ANY HTML OUTPUT
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']); // ✅ Check if "Remember Me" is checked

    $sql = "SELECT * FROM user WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {

        if (password_verify($password, $row['password'])) {

            // ✅ Set session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];

            // ✅ Handle "Remember Me" cookie
            if ($remember) {
                // Set cookie for 30 days
                setcookie("remember_email", $email, time() + (30 * 24 * 60 * 60), "/");
                setcookie("remember_token", $row['password'], time() + (30 * 24 * 60 * 60), "/"); // store hashed password
            } else {
                // Clear cookies if unchecked
                setcookie("remember_email", "", time() - 3600, "/");
                setcookie("remember_token", "", time() - 3600, "/");
            }

            // ✅ Redirect BEFORE showing any HTML
            header("Location: index.php");
            exit();

        } else {
            $error = "❌ Invalid password.";
        }

    } else {
        $error = "❌ No user found with that email.";
    }
}

// ✅ Auto-login using cookies if session not set
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_email'], $_COOKIE['remember_token'])) {
    $email = $_COOKIE['remember_email'];
    $token = $_COOKIE['remember_token'];

    $sql = "SELECT * FROM user WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Compare stored password hash with token
        if ($token === $row['password']) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            header("Location: index.php");
            exit();
        }
    }
}
?>

<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Blog</title>

<style>
    body {
        font-family: "Poppins", sans-serif;
        background-color: #f5f7fa;
        margin: 0;
        padding: 0;
    }

    .login-container {
        max-width: 420px;
        margin: 60px auto;
        background: #fff;
        padding: 35px 40px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        text-align: center;
    }

    .login-container h2 {
        margin-bottom: 25px;
        font-size: 26px;
    }

    .login-container label {
        display: block;
        text-align: left;
        margin-bottom: 6px;
        font-weight: 600;
        color: #444;
    }

    .login-container input[type="email"],
    .login-container input[type="password"] {
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
    }

    .login-container input:focus {
        border-color: #007bff;
        outline: none;
    }

    .login-container button {
        width: 100%;
        background-color: #007bff;
        color: white;
        border: none;
        padding: 12px;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
    }

    .login-container .error {
        color: #d8000c;
        background-color: #ffbaba;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .signup-link {
        margin-top: 12px;
        display: block;
        color: #007bff;
    }

    .remember-me {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }

    .remember-me input {
        margin-right: 8px;
    }
</style>
</head>

<body>

<div class="login-container">
    <h2>🔐 Login to Your Account</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Email:</label>
        <input type="email" name="email" value="<?= isset($_COOKIE['remember_email']) ? htmlspecialchars($_COOKIE['remember_email']) : '' ?>" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <div class="remember-me">
            <input type="checkbox" name="remember" id="remember" <?= isset($_COOKIE['remember_email']) ? 'checked' : '' ?>>
            <label for="remember">Remember Me</label>
        </div>

        <button type="submit">Login</button>

        <a href="register.php" class="signup-link">Don't have an account? Register</a>
    </form>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
