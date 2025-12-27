<?php
$servername = "localhost";
$username = "id22114795_masa";
$password = "1122915Allican*";
$dbname = "id22114795_masadb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$selectedService = $_GET['service'];
$type = $_GET['type'];

if ($type === 'details') {
    $stmt = $conn->prepare("SELECT details FROM services WHERE id = ?");
} elseif ($type === 'price') {
    $stmt = $conn->prepare("SELECT prices FROM services WHERE id = ?");
} else {
    echo "Invalid request type.";
    exit();
}

$stmt->bind_param("s", $selectedService);

$stmt->execute();

$stmt->bind_result($result);

if ($stmt->fetch()) {
    echo $result;
} else {
    echo "No details available for the selected service.";
}

$stmt->close();
$conn->close();
?>