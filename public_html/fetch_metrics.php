<?php
// Connect to MySQL database
$servername = "localhost";
$username = "id22114795_masa";
$password = "1122915Allican*";
$database = "id22114795_masadb";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch metrics
$totalReservations = 0;
$totalUsers = 0;
$totalCancelled = 0;

// Fetch total reservations
$sql = "SELECT COUNT(*) AS total FROM reservations";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $totalReservations = $row["total"];
}

// Fetch total users
$sql = "SELECT COUNT(*) AS total FROM users";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $totalUsers = $row["total"];
}

// Fetch total cancelled reservations
$sql = "SELECT COUNT(*) AS total FROM reservations WHERE status = 'cancelled'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $totalCancelled = $row["total"];
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode(
    array(
        'totalReservations' => $totalReservations,
        'totalUsers' => $totalUsers,
        'totalCancelled' => $totalCancelled
    )
);

$conn->close();
?>