<?php

$host = "localhost";
$dbname = "id22114795_masadb";
$username = "id22114795_masa";
$password = "1122915Allican*";

$mysqli = new mysqli($host, $username, $password, $dbname);

if ($mysqli->connect_errno) {
    die("Connection error: " . $mysqli->connect_error);
}

return $mysqli;
