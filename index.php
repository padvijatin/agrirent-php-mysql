<?php
$conn = mysqli_connect("localhost", "root", "", "agrirent");
$sql = "SELECT * FROM equipment";
$result = mysqli_query($conn, $sql);
?>
<?php include "header.php"; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<div class="container text-center my-5">
  <h1>Rent Quality Farming Equipment</h1>
  <p>Affordable solutions for your agricultural needs</p>
</div>
<div class="searchbar">
    <input type="text" id="search-box" placeholder="Search equipment..." onkeyup="searchEquipment()">
</div>
<div id="equipment-container" class="card-container">
<?php
while($row = mysqli_fetch_assoc($result)) {
?>
  <div class="card">
    <img src="e_img/<?php echo $row['image']?>" alt="">
    <h3><?php echo $row['name']?></h3>
    <p><?php echo $row['description']?></p>
    <p>₹<?php echo $row['price_per_day']?> / day</p>
   <a href="book_equipment.php?id=<?php echo $row['id']; ?>" class="btn btn-success">Book Now</a>
  </div>
<?php
}
?>
</div>
<script>
function searchEquipment() {
    var query = document.getElementById("search-box").value;

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById("equipment-container").innerHTML = this.responseText;
        }
    };

    xhr.open("POST", "search_equipment.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.send("query=" + encodeURIComponent(query));
}
</script>

<div class="container text-center my-5">
  <h2>How It Works</h2>
  <p>Search → Book → Use</p>
</div>

<?php include "footer.php"; ?>
