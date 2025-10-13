<?php
$conn = mysqli_connect("localhost", "root", "", "agrirent");

$query = isset($_POST['query']) ? mysqli_real_escape_string($conn, $_POST['query']) : "";

$sql = "SELECT * FROM equipment  WHERE name LIKE '%$query%' OR description LIKE '%$query%'";
$result = mysqli_query($conn, $sql) or die("SQL Query Failed.");

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        echo "<div class='card'>";
        echo "<img src='e_img/".htmlspecialchars($row['image'])."' alt='".htmlspecialchars($row['name'])."'>";
        echo "<h3>".htmlspecialchars($row['name'])."</h3>";
        echo "<p>".htmlspecialchars($row['description'])."</p>";
        echo "<p>₹".htmlspecialchars($row['price_per_day'])." / day</p>";
        echo "<a href='book_equipment.php?id=".$row['id']."' class='btn btn-success w-100'>Book Now</a>";
        echo "</div>";
    }
} else {
    echo "<p class='text-center'>No equipment found.</p>";
}
?>
