<?php
session_start();
include "db.php";
$msg = "";

if(isset($_COOKIE['login_email']) && isset($_COOKIE['login_password'])){
    $_POST['emailOrPhone'] = $_COOKIE['login_email'];
    $_POST['password'] = $_COOKIE['login_password'];
    $_POST['submit'] = true;
}

if (isset($_SESSION['user'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

if (isset($_POST['submit'])) {
    $emailOrPhone = mysqli_real_escape_string($conn, $_POST['emailOrPhone']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $remember = $_POST['remember'] ?? '';

    if (!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $emailOrPhone) &&
        !preg_match("/^[0-9]{10}$/", $emailOrPhone)) {
        $msg = "Enter a valid Email or 10-digit Phone number!";
    } 
    else if (!preg_match("/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{6,}$/", $password)) {
        $msg = "Password must be at least 6 characters and include letters, numbers, and symbols.";
    } 
    else {
        $sql = "SELECT * FROM users WHERE (email='$emailOrPhone' OR mobile='$emailOrPhone') AND password='$password'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);

            $_SESSION['user'] = $row['fullName'];  
            $_SESSION['email'] = $row['email'];
            $_SESSION['role']  = $row['role']; 

            if($remember === 'yes'){
            setcookie('login_email', $emailOrPhone, time() + (24*60*60), "/"); // 24 hours
            setcookie('login_password', $password, time() + (24*60*60), "/");    // 24 hours
          } else {
            setcookie('login_email', '', time() - 3600, "/");
            setcookie('login_password', '', time() - 3600, "/");
}
            $to = $row['email'];
            $subject = "Welcome to AgriRent";
            $message = "Hello " . $row['fullName'] . ",\n\nThank you for logging in!\n\nRegards,\nTeam AgriRent";
            $headers = "From: jatinpadvi63@gmail.com";
            mail($to, $subject, $message, $headers);

            if ($row['role'] === 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $msg = "Invalid Email/Phone or Password!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login - AgriRent</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f9f9f9; }
    .container { width: 350px; margin: 50px auto; background: #fff; padding: 15px; border: 1px solid #ddd; }
    h2 { text-align: center; margin-bottom: 15px; }
    label { font-size: 14px; margin-top: 8px; display: block; }
    input { width: 100%; padding: 6px; margin-top: 4px; border: 1px solid #ccc; }
    button { margin-top: 12px; width: 100%; padding: 8px; background: #2e8b57; color: #fff; }
    p { text-align: center; margin-top: 10px; font-size: 14px; }
    .msg { text-align: center; color: red; font-size: 14px; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Login</h2>
    <?php if (!empty($msg)) echo "<p class='msg'>$msg</p>"; ?>
    <form action="login.php" method="post">
      <label>Email or Phone</label>
      <input type="text" name="emailOrPhone" required value="<?= htmlspecialchars($_COOKIE['login_email'] ?? '') ?>">
      <label>Password</label>
      <input type="password" name="password" required value="<?= htmlspecialchars($_COOKIE['login_password'] ?? '') ?>">
      <label>
    <label style="display: inline-flex; align-items: center; cursor: pointer;">
    <input type="checkbox" name="remember" value="yes" <?= isset($_COOKIE['login_email']) ? 'checked' : '' ?> style="margin-right: 5px;">
    <span>Remember Me</span>
    </label>
      <button type="submit" name="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="register.php">Register here</a></p>
  </div>
</body>
</html>
