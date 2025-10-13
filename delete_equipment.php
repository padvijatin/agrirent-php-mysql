<?php
include "db.php";

if (!isset($_GET['id'])) {
    header("Location: admin.php#equipment");
    exit;
}
$id = intval($_GET['id']);
$res = mysqli_query($conn, "SELECT image FROM equipment WHERE id=$id");
$row = mysqli_fetch_assoc($res);
if ($row && !empty($row['image']) && file_exists(__DIR__ . '/e_img/' . $row['image'])) {
    @unlink(__DIR__ . '/e_img/' . $row['image']);
}
mysqli_query($conn, "DELETE FROM equipment WHERE id=$id");
mysqli_close($conn);
header("Location: admin.php#equipment");
exit;
