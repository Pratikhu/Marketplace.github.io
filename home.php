<?php
session_start();
include "db.php";
if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$res = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
<title>Shop</title>
<link rel="stylesheet" href="style.css">
<script src="script.js"></script>
</head>
<body>
<header>
<h1>Online MarketPlace</h1>
</header>

<div class="nav">
Welcome, <?php echo $_SESSION['user']; ?> |
<a href="logout.php">Logout</a>
</div>

<div class="container">
<input type="text" id="search" placeholder="Search items..." onkeyup="searchItems()">

<div class="products">
<?php while($row=$res->fetch_assoc()){ ?>
<a href="product.php?id=<?php echo $row['id']; ?>" style="text-decoration:none;color:black;">
<div class="card">
<img src="images/<?php echo $row['image']; ?>">
<h3><?php echo $row['name']; ?></h3>
<p><?php echo $row['description']; ?></p>
<b>Rs. <?php echo $row['price']; ?></b>
</div>
</a>

<?php } ?>
</div>
</div>

</body>
</html>
