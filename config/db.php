<?php
$host = "localhost";
$username = "root";
$password = ""; 
$dbname = "personal_finance_tracker";
$port = 3308;
$conn = mysqli_connect($host, $username, $password, $dbname, $port);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
