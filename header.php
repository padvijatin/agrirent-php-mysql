<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?><link rel="stylesheet" href="style.css">
<div class="navbar">
  <div><a href="index.php">AgriRent</a></div>
  <div>
    <a href="index.php">Home</a>
    <a href="aboutus.php">About</a>
    <a href="contactus.php">Contact</a>
    <a href="admin.php">Admin</a>
    <?php if(isset($_SESSION['user'])): ?>
      <span style="color:white; margin-left:15px;">Welcome, <b><?php echo $_SESSION['user']; ?></b></span>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="register.php">Register</a>
      <a href="login.php">Login</a>
    <?php endif; ?>
  </div>
</div>
