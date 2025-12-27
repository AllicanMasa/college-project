<?php
// Connect to your database
$con = mysqli_connect("localhost", "id22114795_masa", "1122915Allican*", "id22114795_masadb");

// Check if the ID parameter is set in the request
if (isset($_GET['id'])) {
    // Sanitize the ID parameter to prevent SQL injection
    $id = mysqli_real_escape_string($con, $_GET['id']);

    // Query to fetch reservation details based on the provided ID
    $query = "SELECT reservations.*, users.email, users.cpnumber
              FROM reservations 
              INNER JOIN users ON reservations.users_id = users.id 
              WHERE reservations.id='$id'";
    $result = mysqli_query($con, $query);

    // Check if the query was successful
    if ($result) {
        // Fetch the row from the result set
        $row = mysqli_fetch_assoc($result);

        // Check if a row was found
        if ($row) {
            // Format the reservation details as HTML
            $reservationDetails = "<h2>Reservation Details</h2>";
            $reservationDetails .= "<br>";
            $reservationDetails .= "<p><b>Status:</b> " . $row['status'] . "</p>";
            $reservationDetails .= "<br>";
            $reservationDetails .= "<p><b>Type:</b> " . $row['type'] . "</p>";
            $reservationDetails .= "<p><b>Clients' Name:</b> " . $row['firstname'] . " " . $row['lastname'] . "</p>";
            $reservationDetails .= "<p><b>Mobile Number:</b> " . $row['cpnumber'] . "</p>";
            $reservationDetails .= "<p><b>Email:</b> " . $row['email'] . "</p>";
            $reservationDetails .= "<p><b>Package:</b> " . $row['package'] . "</p>";
            $reservationDetails .= "<p><b>Date Reservation:</b> " . $row['reserve_date'] . "</p>";
            $reservationDetails .= "<p><b>Time:</b> " . date("h:i A", strtotime($row['reserve_time'])) . "</p>";
            $reservationDetails .= "<p><b>Reference Number:</b> " . $row['refnumber'] . "</p>";
            $reservationDetails .= "<p><b>Total:</b> " . $row['total'] . "</p>";
            $reservationDetails .= "<br>";
            $reservationDetails .= "<p><b>Request:</b></p>";
            $reservationDetails .= "<div style='text-align: justify;'>" . $row['extrarequest'] . "</div>";

            echo $reservationDetails;
        } else {
            echo "No reservation found for ID: $id";
        }
    } else {
        echo "Error fetching reservation details";
    }
} else {
    echo "ID parameter is missing";
}
?>