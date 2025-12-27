<?php
// Check if userInput is set
if (isset($_POST['userInput'])) {
    // Establish database connection
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "id22114795_masadb";

    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get user input
    $userInput = $_POST['userInput'];

    // Fetch keyword suggestions from database
    $sql = "SELECT keyword FROM chat_response WHERE keyword LIKE '%$userInput%' AND status = 1 AND isdeleted = 0";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Output keyword suggestions
        while ($row = $result->fetch_assoc()) {
            echo "<div class='suggestion'>" . $row['keyword'] . "</div>";
        }
    } else {
        echo "<div class='suggestion'>No suggestions found</div>";
    }

    $conn->close();
}
?>