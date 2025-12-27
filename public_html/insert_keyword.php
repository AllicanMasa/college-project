<?php
$servername = "localhost";
$username = "id22114795_masa";
$password = "1122915Allican*";
$dbname = "id22114795_masadb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['response']) && isset($_POST['keyword'])) {
        $response = $conn->real_escape_string($_POST['response']);
        $keyword = $conn->real_escape_string($_POST['keyword']);

        $sql = "INSERT INTO chat_response (response, keyword) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $response, $keyword);

        if ($stmt->execute()) {
            echo '<script>alert("Saved successfully!"); window.location.href = "admin_chatbot_inventory.php";</script>';
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

        $stmt->close();
    } else {
        echo "Error: All fields are required.";
    }
} else {
    echo "Error: Invalid request method.";
}

$conn->close();
?>