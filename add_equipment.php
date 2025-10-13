<?php
include "db.php";
include "header.php";

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $orig = basename($_FILES['image']['name']);
        $ext = pathinfo($orig, PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png','gif'];
        if (!in_array(strtolower($ext), $allowed)) {
            $error = "Invalid image type.";
        } else {
            $newName = time() . '_' . preg_replace('/[^a-z0-9\.\-_]/i', '', $orig);
            $target = __DIR__ . '/e_img/' . $newName;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $stmt = mysqli_prepare($conn, "INSERT INTO equipment (name, description, price_per_day, image) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, 'sdss', $name, $desc, $price, $newName);
                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_close($stmt);
                    header("Location: admin.php#equipment");
                    exit;
                } else {
                    $error = "DB insert failed: " . mysqli_error($conn);
                }
            } else {
                $error = "Upload failed.";
            }
        }
    } else {
        $error = "Please select an image.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Add Equipment - AgriRent</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f8f9fa; font-family: Arial, sans-serif; }
.container { max-width: 600px; margin: 30px auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
h3 { color: #2e8b57; margin-bottom: 20px; }
.btn { min-width: 100px; }
.alert { margin-bottom: 20px; }
</style>
</head>
<body>

<div class="container">
<h3>Add Equipment</h3>
<?php if($error) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>

<form method="POST" enctype="multipart/form-data">
  <div class="mb-3">
    <input name="name" class="form-control" placeholder="Name" required>
  </div>
  <div class="mb-3">
    <textarea name="description" class="form-control" placeholder="Description" required></textarea>
  </div>
  <div class="mb-3">
    <input name="price" type="number" step="0.01" class="form-control" placeholder="Price per day" required>
  </div>
  <div class="mb-3">
    <input type="file" name="image" class="form-control" required>
  </div>
  <button class="btn btn-success" type="submit">Add</button>
  <a href="admin.php" class="btn btn-secondary">Back</a>
</form>
</div>

<?php include 'footer.php'; mysqli_close($conn); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?
