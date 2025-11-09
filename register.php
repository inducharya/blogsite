<?php
require 'db.php';
session_start(); // must start session at top

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM user WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = "<p class='text-danger'>❌ This email is already registered. Please use another one.</p>";
    } else {
        // Insert new user
        $stmt = $conn->prepare("INSERT INTO user (username, email, password, role) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssss", $username, $email, $password, $role);
            if ($stmt->execute()) {
                // ✅ Get the inserted user's ID
                $user_id = $stmt->insert_id;

                // ✅ Auto-login: set session variables
                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $role;

                // ✅ Redirect to home page with full header
                header("Location: index.php");
                exit();
            } else {
                $message = "<p class='text-danger'>❌ Error: " . htmlspecialchars($stmt->error) . "</p>";
            }
            $stmt->close();
        } else {
            $message = "<p class='text-danger'>❌ Prepare failed: " . htmlspecialchars($conn->error) . "</p>";
        }
    }

    $check->close();
}

// Include header AFTER processing registration
include 'header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="p-4 shadow rounded-4" style="background:#f9f9f9;">
                <h2 class="text-center mb-4"><i class="bi bi-person-plus"></i> Register</h2>
                <?= $message ?>
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="name" class="form-label">Username</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Enter username" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter email address" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="" disabled selected>Select Role</option>
                            <option value="Subscriber">Subscriber</option>
                            <option value="Editor">Editor</option>
                            <option value="Admin">Admin</option>
                        </select>
                    </div>
                    <button type="submit" class="btn w-100 btn-primary"><i class="bi bi-person-check"></i> Register</button>
                </form>
                <p class="text-center mt-3">Already have an account? <a href="login.php">Login here</a></p>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
