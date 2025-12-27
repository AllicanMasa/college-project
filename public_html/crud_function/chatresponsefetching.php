<?php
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

if (isset($_POST["action"])) {
	if ($_POST["action"] == "insert") {
		$chatresponse = $_POST["Messa_request"];
		// $chatresponse = $_POST["input"];s
		//echo  json_encode(chatresponse);

		$query = "SELECT * FROM chat_response WHERE keyword LIKE '{$chatresponse}%' AND isdeleted = 0 AND status = 1";
		// $query ="SELECT * FROM chat_response WHERE keyword = 'thanks!' AND isdeleted = 0 AND status = 1";
		$result = mysqli_query($conn, $query);

		if (mysqli_num_rows($result) > 0) {
			//return the data
			while ($row = mysqli_fetch_assoc($result)) {
				$chatrespo = $row['Response'];
				?>

				<div class="bot-inbox inbox">
					<div class="icon">
						<i class="fas fa-user"></i>
					</div>
					<div class="msg-header">
						<p><?php echo $chatrespo; ?></p>
					</div>
				</div>;
				<?php
			}
			;

			//echo $chatrespo;
		} else {
			echo "nothing";
		}
		;


	} else {
		echo "something is wrong";
	}
}


?>