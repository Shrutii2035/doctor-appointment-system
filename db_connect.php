<?php
$host = "localhost";
$user = "root";   // default for WAMP
$pass = "";       // default for WAMP
$dbname = "project2";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>


