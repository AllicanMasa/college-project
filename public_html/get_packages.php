<?php
include 'db_connection.php';

$query = "SELECT id, placename FROM services";
$result = mysqli_query($conn, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<option value='" . $row['id'] . "'>" . $row['placename'] . "</option>";
    }
} else {
    echo "<option value=''>No services available</option>";
}

mysqli_close($conn);
?>