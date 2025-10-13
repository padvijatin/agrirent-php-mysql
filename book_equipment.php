<?php
$conn = mysqli_connect("localhost", "root", "", "agrirent");

$equipment_id = $_GET['id'];
$equipment = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM equipment WHERE id=$equipment_id"));
$msg = "";
$booking_id = 0; 

if (isset($_POST['confirm_booking'])) {
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    
    mysqli_query($conn, "INSERT INTO bookings (equipment_id, start_date, end_date, status, created_at) 
                         VALUES ($equipment_id, '$start_date', '$end_date', 'pending', CURRENT_TIMESTAMP)");
    $booking_id = mysqli_insert_id($conn);

    $msg = "Booking confirmed! Please complete payment below.";
}

if (isset($_POST['pay_now'])) {
    $booking_id = $_POST['booking_id'];
    $card_name = $_POST['card_name'];
    $card_number = $_POST['card_number'];
    $expiry = $_POST['expiry'];
    $cvv = $_POST['cvv'];
    $amount = $equipment['price_per_day'];

    mysqli_query($conn, "INSERT INTO payments (booking_id, card_name, card_number, expiry, cvv, amount, status) 
                         VALUES ($booking_id, '$card_name', '$card_number', '$expiry', '$cvv', $amount, 'Paid')");

    header("Location: booking_success.php?equipment_id=" . $equipment_id);
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book Equipment</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .booking-box { max-width: 500px; margin: 40px auto; }
    .booking-box img { display: block; margin: 0 auto 15px; border-radius: 5px; }
    .payment-section {
        margin-top: 30px;
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 8px;
        background-color: #f8f9fa;
    }
    .payment-section h3 { margin-bottom: 20px; color: #2E8B57; }
    .payment-section label { font-weight: bold; }
    .alert { text-align:center; margin-bottom:20px; }
  </style>
</head>
<body>
<?php include "header.php"; ?>

<div class="booking-box">
  <h2>Book: <?php echo $equipment['name']; ?></h2>
  <img src="e_img/<?php echo $equipment['image']; ?>" width="200"><br>
  <p><?php echo $equipment['description']; ?></p>
  <p>Price: ₹<?php echo $equipment['price_per_day']; ?> / day</p>

  <?php if($msg != "") { ?>
    <div class="alert alert-success"><?php echo $msg; ?></div>
  <?php } ?>

  <?php if(!isset($_POST['confirm_booking'])): ?>
  <form method="POST">
    <input type="hidden" name="equipment_id" value="<?php echo $equipment_id; ?>">
    <div class="mb-3">
      <label for="start_date" class="form-label">Start Date</label>
      <input type="date" name="start_date" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="end_date" class="form-label">End Date</label>
      <input type="date" name="end_date" class="form-control" required>
    </div>
    <button type="submit" name="confirm_booking" class="btn btn-success w-100">Confirm Booking</button>
  </form>
  <?php endif; ?>

  <?php if(isset($_POST['confirm_booking'])): ?>
  <div class="payment-section">
    <h3>Payment</h3>
    <form method="POST">
      <input type="hidden" name="booking_id" value="<?php echo $booking_id; ?>">
      <div class="mb-3">
        <label for="card_name">Cardholder Name</label>
        <input type="text" name="card_name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="card_number">Card Number</label>
        <input type="text" name="card_number" class="form-control" required>
      </div>
      <div class="row mb-3">
        <div class="col">
          <label for="expiry">Expiry</label>
          <input type="text" name="expiry" class="form-control" placeholder="MM/YY" required>
        </div>
        <div class="col">
          <label for="cvv">CVV</label>
          <input type="text" name="cvv" class="form-control" placeholder="XXX" required>
        </div>
      </div>
      <button type="submit" name="pay_now" class="btn btn-primary w-100">Pay Now</button>
    </form>
  </div>
  <?php endif; ?>
</div>

<?php include "footer.php"; ?>
</body>
</html>
