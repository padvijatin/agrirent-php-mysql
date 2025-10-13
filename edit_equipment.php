;<?php
include "db.php";
include "header.php";

if (!isset($_GET['id'])) {
    echo "Missing equipment id.";
    include 'footer.php';
    exit;
}
$id = intval($_GET['id']);
$res = mysqli_query($conn, "SELECT * FROM equipment WHERE id=$id");
$equipment = mysqli_fetch_assoc($res);
if (!$equipment) {
    echo "Equipment not found.";
    include 'footer.php';
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $imageToSave = $equipment['image'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $orig = basename($_FILES['image']['name']);
        $ext = pathinfo($orig, PATHINFO_EXTENSION);
        $newName = time() . '_' . preg_replace('/[^a-z0-9\.\-_]/i', '', $orig);
        $target = __DIR__ . '/e_img/' . $newName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            if (!empty($equipment['image']) && file_exists(__DIR__ . '/e_img/' . $equipment['image'])) {
                @unlink(__DIR__ . '/e_img/' . $equipment['image']);
            }
            $imageToSave = $newName;
        } else {
            $error = "Image upload failed.";
        }
    }

    if ($error === '') {
        $stmt = mysqli_prepare($conn, "UPDATE equipment SET name=?, description=?, price_per_day=?, image=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, 'ssdsi', $name, $desc, $price, $imageToSave, $id);
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: admin.php#equipment");
            exit;
        } else {
            $error = "DB update failed: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Equipment - AgriRent</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f8f9fa; font-family: Arial, sans-serif; }
.container { max-width: 600px; margin: 30px auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
h3 { color: #2e8b57; margin-bottom: 20px; }
.btn { min-width: 100px; }
.alert { margin-bottom: 20px; }
img { border-radius: 6px; margin-bottom: 10px; }
</style>
</head>
<body>

<div class="container">
<h3>Edit Equipment</h3>
<?php if($error) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>

<form method="POST" enctype="multipart/form-data">
  <div class="mb-3">
    <input name="name" value="<?= htmlspecialchars($equipment['name']) ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <textarea name="description" class="form-control" required><?= htmlspecialchars($equipment['description']) ?></textarea>
  </div>
  <div class="mb-3">
    <input name="price" type="number" step="0.01" value="<?= $equipment['price_per_day'] ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Current image</label><br>
    <img src="e_img/<?= htmlspecialchars($equipment['image']) ?>" width="120" class="mb-2"><br>
    <input type="file" name="image" class="form-control">
  </div>
  <button class="btn btn-primary" type="submit">Update</button>
  <a href="admin.php" class="btn btn-secondary">Back</a>
</form>
</div>

<?php include 'footer.php'; mysqli_close($conn); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
