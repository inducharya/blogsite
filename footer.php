<footer class="footer">
  <div class="footer-container">
    <!-- About -->
    <div class="footer-section">
      <h3>About MyBlog</h3>
      <p>MyBlog is a modern blogging platform built with PHP, MySQL & JS. Share tutorials, thoughts, and stories with the world! 🚀</p>
    </div>

    <!-- Quick Links -->
    <div class="footer-section">
      <h3>Quick Links</h3>
      <p><a href="index.php">Home</a></p>
      <p><a href="create.php">Create Post</a></p>
      <p><a href="register.php">Register</a></p>
      <p><a href="login.php">Login</a></p>
    </div>

    <!-- Social -->
    <div class="footer-section">
      <h3>Follow Us</h3>
      <div class="social-icons">
        <a href="#" title="Facebook">F</a>
        <a href="#" title="Twitter">T</a>
        <a href="#" title="LinkedIn">L</a>
        <a href="#" title="Instagram">I</a>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <p>© <?php echo date("Y"); ?> MyBlog. Built with PHP, MySQL & JS. All rights reserved.</p>
  </div>
</footer>

<style>
/* Sticky footer setup */
body {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
  margin: 0;
}

main {
  flex: 1; /* main content takes available space */
}

/* Footer styling */
.footer {
  background: linear-gradient(90deg, #007bff, #00aaff);
  color: #fff;
  padding: 40px 20px 20px;
  font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
  box-sizing: border-box;
}

.footer-container {
  max-width: 1100px;
  margin: 0 auto;
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  gap: 20px;
}

.footer-section {
  flex: 1 1 200px;
  min-width: 180px;
}

.footer h3 {
  font-size: 18px;
  margin-bottom: 10px;
  color: #fff;
}

.footer p {
  font-size: 14px;
  line-height: 1.5;
  color: #f0f0f0;
  margin: 4px 0;
}

.footer a {
  color: #f0f0f0;
  text-decoration: none;
  transition: 0.3s;
}

.footer a:hover {
  color: #ffeb3b;
  text-decoration: underline;
}

/* Social Icons */
.social-icons {
  display: flex;
  gap: 10px;
  margin-top: 8px;
}

.social-icons a {
  display: inline-block;
  width: 32px;
  height: 32px;
  background: #fff;
  color: #2b6cb0;
  border-radius: 50%;
  text-align: center;
  line-height: 32px;
  font-size: 16px;
  transition: transform 0.3s, background 0.3s, color 0.3s;
}

.social-icons a:hover {
  transform: translateY(-3px);
  background: #ffeb3b;
  color: #2b6cb0;
}

/* Footer bottom */
.footer-bottom {
  text-align: center;
  margin-top: 20px;
  font-size: 13px;
  color: #dcdcdc;
  border-top: 1px solid rgba(255, 255, 255, 0.2);
  padding-top: 10px;
}

/* Responsive */
@media (max-width: 768px) {
  .footer-container {
    flex-direction: column;
    align-items: center;
    text-align: center;
  }
  .social-icons {
    justify-content: center;
  }
}
</style>
