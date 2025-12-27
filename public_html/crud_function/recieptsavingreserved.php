<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "id22114795_masadb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_GET["action"] == "receiptInsertData") {

  $paypal_name = $_POST["Paypalname"];
  $ref_number = $_POST["refername"];
  $createID = $_SESSION["id"];
  $id = $_POST["t_id"];

  //image renaming before saving
  $orig_name = $_FILES["imageload"]["name"];
  $updated_name = uniqid() . time() . "-" . pathinfo($orig_name, PATHINFO_EXTENSION);
  move_uploaded_file($_FILES["imageload"]["tmp_name"], "UploadImage/" . $updated_name);

  $query = "INSERT INTO `receipt_reservation`(`reserve_id`, `refer_num_reciept`, `paypalname`, `createid`, `image_reciept`) VALUES ('$id','$ref_number' , '$paypal_name', '$createID', '$updated_name')";

  if ($conn->query($query) === TRUE) {

    echo "New record created successfully";

  } else {
    echo "Error: " . $query . "<br>" . $conn->error;
  }

  $conn->close();
}

?>