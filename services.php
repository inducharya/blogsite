<?php
require 'db.php';
include 'header.php';
?>
<div class="container" style="max-width:900px;margin:40px auto;">
  <h2>Services</h2>
  <p>We offer the following services:</p>

  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:20px;margin-top:20px;">
    <div style="background:#fff;padding:18px;border-radius:10px;box-shadow:0 6px 20px rgba(0,0,0,0.06);">
      <h4>Content Writing</h4>
      <p>High-quality articles, SEO-friendly blog posts and tutorials.</p>
    </div>

    <div style="background:#fff;padding:18px;border-radius:10px;box-shadow:0 6px 20px rgba(0,0,0,0.06);">
      <h4>Website Setup</h4>
      <p>We help you setup a blog with hosting, domain and deployment.</p>
    </div>

    <div style="background:#fff;padding:18px;border-radius:10px;box-shadow:0 6px 20px rgba(0,0,0,0.06);">
      <h4>Consulting</h4>
      <p>Strategy, UX reviews and technical advice for your project.</p>
    </div>
  </div>

</div>
<?php include 'footer.php'; ?>
