<?php
session_start();
include_once 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_SESSION['id'])) {
        $users_id = $_SESSION['id'];

        if (isset($_POST['reservation_id'])) {
            $reservation_id = $_POST['reservation_id'];

            // Check if the reservation belongs to the logged-in user and its status is pending
            $sql = "SELECT * FROM reservations WHERE id = $reservation_id AND users_id = $users_id AND status = 'pending'";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                // Update the status of the reservation to "Cancelled"
                $update_sql = "UPDATE reservations SET status = 'Cancelled' WHERE id = $reservation_id";
                if (mysqli_query($conn, $update_sql)) {
                    // Reservation cancelled successfully
                    echo "success";
                } else {
                    // Failed to update the reservation status
                    echo "error";
                }
            } else {
                // Reservation not found or status is not pending
                echo "not_found";
            }
        } else {
            // Reservation ID not provided
            echo "invalid_reservation_id";
        }
    } else {
        // User not logged in
        echo "not_logged_in";
    }
} else {
    // Invalid request method
    echo "invalid_request";
}
?>