<?php
require 'db.php';
include 'header.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $errors[] = "Name required";
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email required";
    if ($message === '') $errors[] = "Message required";

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO contacts (name,email,subject,message) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        if ($stmt->execute()) {
            $success = "Thanks — your message has been sent.";
            // Optional: send email to admin
            //mail("you@domain.com","Contact: $subject","From: $name <$email>\n\n$message");
        } else {
            $errors[] = "Database error. Try later.";
        }
    }
}
?>

<div class="container" style="max-width:800px;margin:40px auto;">
  <h2>Contact Us</h2>

  <?php if ($success): ?>
    <div style="background:#e6ffed;border:1px solid #8ae39a;padding:12px;border-radius:6px;"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <?php if ($errors): ?>
    <div style="background:#fff0f0;border:1px solid #f3a6a6;padding:12px;border-radius:6px;">
      <?php foreach($errors as $e) echo "<div>" . htmlspecialchars($e) . "</div>"; ?>
    </div>
  <?php endif; ?>

  <form method="POST" style="margin-top:14px;">
    <label>Name</label><br>
    <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"><br>

    <label>Email</label><br>
    <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"><br>

    <label>Subject</label><br>
    <input type="text" name="subject" class="form-control" value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>"><br>

    <label>Message</label><br>
    <textarea name="message" class="form-control" rows="6" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea><br>

    <button class="btn btn-primary" type="submit">Send Message</button>
  </form>
</div>

<?php include 'footer.php'; ?>
