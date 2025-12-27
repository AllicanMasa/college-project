<?php

session_start();
///include "$_SERVER['DOCUMENT_ROOT']./php/config.php";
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
;

if ($_GET["action"] == "infoInsertData") {

  $firstname = mysqli_escape_string($conn, $_POST["firstname"]);
  $lastname = mysqli_escape_string($conn, $_POST["lastName"]);
  $mobilenumber = mysqli_escape_string($conn, $_POST["mobile"]);
  $emailadd = mysqli_escape_string($conn, $_POST["email"]);
  $reserve_date = mysqli_escape_string($conn, $_POST["date"]);
  $reserve_time = mysqli_escape_string($conn, $_POST["time"]);
  $package = mysqli_escape_string($conn, $_POST["package"]);
  $type = mysqli_escape_string($conn, $_POST["type"]);
  $extrarequest = mysqli_escape_string($conn, $_POST["request"]);
  $total = mysqli_escape_string($conn, $_POST["total"]);
  $paymentmethod = mysqli_escape_string($conn, $_POST["paymentmethod"]);


  $query = "INSERT INTO `reservations`(`firstname`, `lastname`, `mobilenumber`, `emailadd`, `reserve_date`, `reserve_time`, `package`, `type`, `extrarequest`, `total`, `paymentmethod`) 
                               VALUES ('$firstname', '$lastname', '$mobilenumber', '$emailadd', '$reserve_date', '$reserve_time', '$package', '$type', '$extrarequest', '$total', '$paymentmethod')";

  if ($conn->query($query) === TRUE) {
    // Get the id of the inserted row
    $ids = $conn->insert_id;

    if ($paymentmethod == "walkin") {
      $accountNumber = $_POST["accountNumber"];
      $contactNum = $_POST["contactNum"];
      $createID = $_SESSION["id"];
      $reserved_id = $ids; //$_POST["t_id"];

      $query = "INSERT INTO `walkin_reservation`
                   (`reserved_id`, `receptionist_assign`, `createid`, `contactnumber_assign`) 
            VALUES ('$reserved_id','$accountNumber','$createID','$contactNum')";

      if ($conn->query($query) === FALSE) {

        echo "Error: " . $query . "<br>" . $conn->error;
      }

      echo "New record created successfully";
    } else {
      //paypal
      echo $ids;
    }
  } else {
    echo "Error: " . $query . "<br>" . $conn->error;
  }
  $conn->close();
}
;

?>