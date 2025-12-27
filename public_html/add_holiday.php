<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if all required fields are filled
    if (isset($_POST['holidayname']) && isset($_POST['date'])) {
        // Retrieve form data
        $holidayname = $_POST['holidayname'];
        $date = $_POST['date'];

        // Perform database connection
        $con = mysqli_connect("localhost", "id22114795_masa", "1122915Allican*", "id22114795_masadb");

        // Check if connection is successful
        if ($con === false) {
            die("Error: Could not connect. " . mysqli_connect_error());
        }

        // Prepare insert statement
        $sql = "INSERT INTO holiday (holidayname, date) VALUES (?, ?)";

        // Prepare and bind parameters
        if ($stmt = mysqli_prepare($con, $sql)) {
            mysqli_stmt_bind_param($stmt, "ss", $holidayname, $date);

            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                echo '<script>window.location.href = "holiday.php";</script>';
                exit();
            } else {
                // Error: Display error message
                echo "Error: Could not execute query. Please try again later.";
            }

            // Close statement
            mysqli_stmt_close($stmt);
        }

        // Close connection
        mysqli_close($con);
    } else {
        // Error: Required fields not filled
        echo "Error: All fields are required.";
    }
}
?>