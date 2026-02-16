<?php
session_start();
include "db.php";

if(!isset($_GET['id'])){
    echo "no product selected lol";
    exit();
}

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM products WHERE id=$id");
$product = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $product['name']; ?></title>
<link rel="stylesheet" href="style.css">

<style>

.product-wrapper{
    display: flex;
    gap: 40px;
    width: 80%;
    margin: 40px auto;
    background: white;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 15px;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

.left img{
    width: 350px;
    border: 1px solid #ddd;
}

.right{
    flex: 1;
    font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
}

.right h2{
    margin-top: 0;
}

.detail{
    margin: 8px 0;
    font-size: 15px;
}

.qty-box{
    display: flex;
    align-items: center;
    margin: 15px 0;
}

.qty-box button{
    width: 30px;
    height: 30px;
    font-size: 18px;
}

.qty-box input{
    width: 50px;
    text-align: center;
    margin: 0 5px;
}

.buy-btn{
    background: #28a745;
    margin-right: 10px;
}

.cart-btn{
    background: #007bff;
}

button{
    padding: 10px 15px;
    color: white;
    border: none;
    cursor: pointer;
}

button:hover{
    opacity: 0.85;
}
</style>

<script>
function increaseQty(){
    let qty = document.getElementById("qty");
    qty.value = parseInt(qty.value) + 1;
}

function decreaseQty(){
    let qty = document.getElementById("qty");
    if(qty.value > 1){
        qty.value = parseInt(qty.value) - 1;
    }
}
</script>

</head>
<body>

<header>
<h1><?php echo $product['name']; ?></h1>
</header>

<div class="product-wrapper">

    <!-- LEFT: IMAGE -->
    <div class="left">
        <img src="images/<?php echo $product['image']; ?>">
    </div>

    <!-- RIGHT: DETAILS -->
    <div class="right">
        <h2><?php echo $product['name']; ?></h2>

        <p class="detail"><b>Brand:</b> <?php echo $product['brand'] ?? 'Unknown'; ?></p>
        <p class="detail"><b>Model Name:</b> <?php echo $product['name']; ?></p>
        <p class="detail"><b>Model Number:</b> <?php echo $product['model_no'] ?? 'N/A'; ?></p>
        <p class="detail"><b>Company:</b> <?php echo $product['brand'] ?? 'Generic Corp'; ?></p>
        <p class="detail"><b>Product ID:</b> <?php echo $product['id']; ?></p>
        <p class="detail"><b>Registration No:</b> REG-<?php echo 1000 + $product['id']; ?></p>

        <h3>Price: Rs. <?php echo $product['price']; ?></h3>

        <!-- Quantity Selector -->
        <div class="qty-box">
            <button onclick="decreaseQty()">-</button>
            <input type="text" id="qty" value="1" readonly>
            <button onclick="increaseQty()">+</button>
        </div>

        <!-- Buttons (non-functional for now) -->
        <button class="buy-btn">Buy Now</button>
        <button class="cart-btn">Add to Cart</button>

        <br><br>
        <a href="home.php">⬅ Back to Shop</a>
    </div>

</div>

</body>
</html>
