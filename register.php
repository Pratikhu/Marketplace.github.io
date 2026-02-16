<?php
include "db.php";

if(isset($_POST['register'])){
    $u=$_POST['username'];
    $e=$_POST['email'];
    $p=$_POST['password'];

    $sql="INSERT INTO users(username,email,password)
          VALUES('$u','$e','$p')";
    if($conn->query($sql)){
        header("Location: login.php");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register </title>
<link rel="stylesheet" href="style.css">
<script src="script.js"></script>
</head>
<body>
<div class="form-box">
<h2>Register an account</h2>
<form method="POST" onsubmit="return validateRegister()">
<input id="username" type="text" name="username" placeholder="username" required>
<input type="email" name="email" placeholder="email" required>
<input id="password" type="password" name="password" placeholder="password" required>
<button name="register">Register</button>
</form>
<p>already have an account? <a href="login.php">login</a> here</p>
</div>
</body>
</html>
