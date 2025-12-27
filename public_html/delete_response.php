<?php
if (isset($_GET['id'])) {

    $id = htmlspecialchars($_GET['id']);

    $con = mysqli_connect("localhost", "id22114795_masa", "1122915Allican*", "id22114795_masadb");

    if ($con) {
        $query = "DELETE FROM chat_response WHERE id = ?";

        $stmt = mysqli_prepare($con, $query);

        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);

            mysqli_close($con);

            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        } else {
            echo "Error: " . mysqli_error($con);
        }
    } else {
        echo "Failed to connect to the database.";
    }
} else {
    echo "ID parameter is missing.";
}
?>