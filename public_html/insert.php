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
    $targetDirectory = "uploads/";
    $targetFile = $targetDirectory . basename($_FILES["image"]["name"]);
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
        $imagePath = $targetFile;
        $placename = $_POST['placename'];
        $details = $_POST['details'];
        $packages = $_POST['packages'];
        $prices = $_POST['prices'];

        $sql = "INSERT INTO services (image_path, placename, details, packages, prices) VALUES ('$imagePath', '$placename', '$details', '$packages', '$prices')";

        if ($conn->query($sql) === TRUE) {
            echo '<script>alert("File saved successfully!"); window.location.href = "adminservices.php";</script>';
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Error uploading file";
    }
}

$conn->close();
?>