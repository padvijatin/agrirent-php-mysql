<?php
include "db.php"; 
$msg = "";

if (isset($_POST['submit'])) {
    $fullName = $_POST['fullName'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $role = $_POST['role']; 

    if (!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email)) {
        $msg = "Invalid email format!";
    }
    else if (!preg_match("/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{6,}$/", $password)) {
        $msg = "Password must be at least 6.";
    }
    else if ($password != $confirmPassword) {
        $msg = "Passwords do not match!";
    } 
    else {
        $emailEsc = mysqli_real_escape_string($conn, $email);
        $checkEmail = mysqli_query($conn, "SELECT * FROM users WHERE email='$emailEsc'");
        if (mysqli_num_rows($checkEmail) > 0) {
            $msg = "This email is already registered.";
        } else {
            $fullNameEsc = mysqli_real_escape_string($conn, $fullName);
            $mobileEsc = mysqli_real_escape_string($conn, $mobile);
            $passwordEsc = mysqli_real_escape_string($conn, $password); 
            $roleEsc = mysqli_real_escape_string($conn, $role);

            $sql = "INSERT INTO users (fullName, email, mobile, password, role) 
                    VALUES ('$fullNameEsc', '$emailEsc', '$mobileEsc', '$passwordEsc', '$roleEsc')";
            if (mysqli_query($conn, $sql)) {
                $msg = "Registration successful! <a href='login.php'>Login here</a>";
            } else {
                $msg = "Database Error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
  <style>
     body { font-family: Arial, sans-serif; background: #f9f9f9; }
     .container { width: 350px; margin: 50px auto; background: #fff; padding: 15px; border: 1px solid #ddd; }
     h2 { text-align: center; margin-bottom: 15px; }
     label { font-size: 14px; margin-top: 8px; display: block; }
     input, select { width: 100%; padding: 6px; margin-top: 4px; border: 1px solid #ccc; }
     button { margin-top: 12px; width: 100%; padding: 8px; background:#2e8b57; color: #fff;  }
     p { text-align: center; margin-top: 10px; font-size: 14px; }
     .msg { text-align: center; color: red; font-size: 14px; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Register</h2>
    <?php
     if (!empty($msg)) {
     echo "<p class='msg'>$msg</p>";
     } ?>
    <form action="register.php" method="post">
      <label>Full Name</label>
      <input type="text" name="fullName" required>

      <label>Email</label>
      <input type="email" name="email" required>

      <label>Mobile</label>
      <input type="text" name="mobile" required>

      <label>Password</label>
      <input type="password" name="password" required>

      <label>Confirm Password</label>
      <input type="password" name="confirmPassword" required>

      <label>Role</label>
      <select name="role" required>
        <option value="user">User</option>
        <option value="admin">Admin</option>
      </select>

      <button type="submit" name="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
  </div>
</body>
</html>
