<?php
include "db.php";

if (!isset($_GET['id']) || !isset($_GET['status'])) {
    header("Location: admin.php#bookings");
    exit;
}

$id = intval($_GET['id']);
$status = mysqli_real_escape_string($conn, $_GET['status']);

if (!in_array($status, ['approved','rejected','pending'])) {
    $status = 'pending';
}

mysqli_query($conn, "UPDATE bookings SET status='$status' WHERE booking_id=$id");
mysqli_close($conn);

header("Location: admin.php#bookings");
exit;
?>
