<?php
$conn = new mysqli("localhost", "root", "", "xaviershop");
if($conn->connect_error){
    die("Database failed lol");
}
?>