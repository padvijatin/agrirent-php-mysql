<?php
session_start();
include "db.php";
include "header.php";

if (!isset($_SESSION['user']) || ($_SESSION['role'] ?? '') !== 'admin') {
    echo "<div class='alert alert-warning text-center mt-3'>
            Please <a href='login.php'>login</a> as admin to access this page.
          </div>";
    include 'footer.php';
    exit;
}
$uploadMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profilePic'])) {
    $file = $_FILES['profilePic'];
    if ($file['error'] === UPLOAD_ERR_OK) {
        $origName = basename($file['name']);
        $ext = pathinfo($origName, PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png','gif'];
        if (in_array(strtolower($ext), $allowed)) {
            $newName = time().'_'.preg_replace('/[^a-z0-9\.\-_]/i','',$origName);
            $target = __DIR__ . '/uploads/' . $newName;
            if (move_uploaded_file($file['tmp_name'], $target)) {
                $admin_email = $_SESSION['email'] ?? '';
                mysqli_query($conn, "UPDATE users SET profilepic='$newName' WHERE email='$admin_email'");
                $uploadMsg = "Profile picture updated successfully.";
            } else {
                $uploadMsg = "Upload failed.";
            }
        } else {
            $uploadMsg = "Invalid file type. Allowed: jpg, jpeg, png, gif.";
        }
    } else {
        $uploadMsg = "Error uploading file.";
    }
}

$equipments = mysqli_query($conn, "SELECT * FROM equipment ORDER BY id DESC");
$bookings = mysqli_query($conn, "SELECT b.*, e.name AS equipment_name 
                                 FROM bookings b 
                                 LEFT JOIN equipment e ON b.equipment_id = e.id 
                                 ORDER BY b.booking_id DESC");

$admin_email = $_SESSION['email'] ?? '';
$admin_res = mysqli_query($conn, "SELECT profilepic, fullName FROM users WHERE email='$admin_email'");
$admin = mysqli_fetch_assoc($admin_res);
$profile_pic = !empty($admin['profilepic']) ? 'uploads/'.$admin['profilepic'] : 'uploads/default.png';
$admin_name = htmlspecialchars($admin['fullName'] ?? 'Admin');
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Panel - AgriRent</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f8f9fa; font-family: Arial, sans-serif; }
.container { margin-top: 30px; }
h2 { color: #2e8b57; margin-bottom: 20px; }
h4 { margin-top: 30px; color: #333; }
.table img { border-radius: 4px; width: 60px; }
.btn-sm { font-size: 0.8rem; padding: 3px 6px; }
.section-header { border-bottom: 2px solid #28a745; padding-bottom: 8px; margin-bottom: 20px; }
</style>
</head>
<body>

<div class="container">

    <h2 class="section-header">Admin Panel</h2>

    <div class="d-flex align-items-center mb-3">
        <img src="<?= $profile_pic ?>" alt="Profile Picture" style="width:60px; height:60px; border-radius:6px; object-fit:cover; margin-right:15px;">
        <div>
            <strong><?= $admin_name ?></strong><br>
            <small class="text-muted"><?= $_SESSION['role'] ?? '' ?></small>
        </div>
    </div>
    <form method="POST" enctype="multipart/form-data" class="d-flex align-items-center mb-3" style="gap:10px;">
    <input type="file" name="profilePic" class="form-control form-control-sm" style="width:auto;" required>
    <button type="submit" class="btn btn-primary btn-sm">Upload</button>
    <?php if($uploadMsg) echo '<div class="text-success ms-2">'.$uploadMsg.'</div>'; ?>
    </form>
    <div class="mb-4">
      <a href="add_equipment.php" class="btn btn-success">Add Equipment</a>
    </div>
    <h4>Equipment</h4>
    <table class="table table-bordered table-striped">
    <thead class="table-success">
      <tr>
        <th>No.</th>
        <th>Name</th>
        <th>Price</th>
        <th>Image</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php $i=1; while($row = mysqli_fetch_assoc($equipments)): ?>
    <tr>
      <td><?= $i++ ?></td>
      <td><?= htmlspecialchars($row['name']) ?></td>
      <td>₹<?= number_format($row['price_per_day'],2) ?></td>
      <td><img src="e_img/<?= htmlspecialchars($row['image']) ?>" alt="Equipment"></td>
      <td>
        <a href="edit_equipment.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
        <a href="delete_equipment.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</a>
      </td>
    </tr>
    <?php endwhile; ?>
    </tbody>
    </table>

    <h4 class="mt-4">Bookings</h4>
    <table class="table table-striped table-bordered">
    <thead class="table-info">
      <tr>
        <th>No.</th>
        <th>Booking ID</th>
        <th>Equipment</th>
        <th>From</th>
        <th>To</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php $j=1; while($b = mysqli_fetch_assoc($bookings)): ?>
    <tr>
      <td><?= $j++ ?></td>
      <td><?= $b['booking_id'] ?></td>
      <td><?= htmlspecialchars($b['equipment_name']) ?></td>
      <td><?= htmlspecialchars($b['start_date']) ?></td>
      <td><?= htmlspecialchars($b['end_date']) ?></td>
      <td><?= htmlspecialchars($b['status']) ?></td>
      <td>
        <a href="update_booking.php?id=<?= $b['booking_id'] ?>&status=approved" class="btn btn-success btn-sm">Approve</a>
        <a href="update_booking.php?id=<?= $b['booking_id'] ?>&status=rejected" class="btn btn-danger btn-sm">Reject</a>
      </td>
    </tr>
    <?php endwhile; ?>
    </tbody>
    </table>
</div>

<?php include "footer.php"; mysqli_close($conn); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
