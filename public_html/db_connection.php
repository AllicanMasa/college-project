<?php
// Database configuration
$servername = "localhost";
$username = "id22114795_masa";
$password = "1122915Allican*";
$database = "id22114795_masadb";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>