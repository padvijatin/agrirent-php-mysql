<?php
$conn = mysqli_connect("localhost", "root", "", "agrirent");
$equipment_id = $_GET['equipment_id'];
$equipment = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM equipment WHERE id=$equipment_id"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Booking Successful</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="alert alert-success text-center">
        <h4>Booking Successful!</h4>
        <p>You have successfully booked: <b><?= $equipment['name'] ?></b></p>
        <a href="index.php" class="btn btn-primary">Back to Home</a>
        <a href="admin.php" class="btn btn-success">View in Dashboard</a>
    </div>
</div>

</body>
</html><?
