<?php
$servername = "localhost";
$username = "pharisa";
$password = "071121Aa@";
// $password = "YES";
$db = "pharisa";
// Create connection
$conn = mysqli_connect($servername, $username, $password, $db, 3307);
// Check connection
if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}
// echo "Connected successfully";
?>