<?php
function storeReservation($userId, $firstname, $lastname, $reserveDate, $reserveTime, $package, $type, $extraRequest, $total)
{
    $servername = "localhost";
    $username = "id22114795_masa";
    $password = "1122915Allican*";
    $dbname = "id22114795_masadb";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        return "Connection failed: " . $conn->connect_error;
    }

    $stmt = $conn->prepare("INSERT INTO reservations (users_id, firstname, lastname, reserve_date, reserve_time, package, type, extrarequest, total, refnumber) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $refNumber = generateReferenceNumber();

    // Bind parameters and execute statement
    $stmt->bind_param("isssssssis", $userId, $firstname, $lastname, $reserveDate, $reserveTime, $package, $type, $extraRequest, $total, $refNumber);
    $result = $stmt->execute();

    // Close statement and connection
    $stmt->close();
    $conn->close();

    // Check if the insertion was successful
    if ($result) {
        return "<div style='text-align: center;'>Reservation saved successfully. Your Reference Number is: " . $refNumber . "</div>";
    } else {
        return "Error: " . $stmt->error;
    }
}

// Function to generate a unique reference number
function generateReferenceNumber()
{
    // Generate a random alphanumeric string
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $refNumber = '';
    for ($i = 0; $i < 8; $i++) {
        $refNumber .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $refNumber;
}

// Usage example:
session_start(); // Start session
$user_id = $_SESSION['id']; // Get user ID from session
$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$reserveDate = $_POST['date'];
$reserveTime = $_POST['time'];
$package = $_POST['service'];
$type = $_POST['type'];
$extraRequest = $_POST['request'];
$total = $_POST['total'];

// Call the function to store the reservation
$result = storeReservation($user_id, $firstname, $lastname, $reserveDate, $reserveTime, $package, $type, $extraRequest, $total);
echo $result;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shorcut icon" type="x-icon" href="images/websiteicon.png">
    <title>Payment Success</title>
</head>

<body>
    <div style="text-align: center;">
        <br>
        <span id="countdown">Redirecting in 5 seconds...</span>
    </div>

    <script>
        // Countdown function
        function countdown() {
            var seconds = 10; // Change the countdown duration here
            var countdownElement = document.getElementById('countdown');
            var interval = setInterval(function () {
                seconds--;
                countdownElement.innerHTML = 'Redirecting in ' + seconds + ' seconds...';
                if (seconds <= 0) {
                    clearInterval(interval);
                    window.location.href = 'mybooking.php'; // Replace 'homepage.php' with the URL of your homepage
                }
            }, 1000); // Update every second
        }
        countdown(); // Start the countdown when the page loads
    </script>
</body>

</html>