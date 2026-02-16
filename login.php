<?php
session_start();
include "db.php";

if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$u' AND password='$p'";
    $res = $conn->query($sql);

    if($res->num_rows>0){
        $_SESSION['user']=$u;
        header("Location: home.php");
    } else {
        $error="invalid login :/";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-box">
<h2>Login</h2>
<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="POST">
<input type="text" name="username" placeholder="username" required>
<input type="password" name="password" placeholder="password" required>
<button name="login">Login</button>
</form>
<p>no account? <a href="register.php">register</a></p>
</div>
</body>
</html>
