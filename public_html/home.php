<?php
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$dbhost = "localhost";
$dbuser = "root";
$dbpass= "";
$dbname = "id22114795_masadb";

$con = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

if(!$con){
    die("Failed to connect to the database");
}

// Fetching data from the database
$sql = "SELECT * FROM services";
$result = $con->query($sql);

// Fetching current user's information
$user_id = $_SESSION['id']; // Assuming you have stored user ID in session
$sql_user = "SELECT * FROM users WHERE id = $user_id";
$result_user = $con->query($sql_user);
$user_data = $result_user->fetch_assoc();

// Close the connection
$con->close();

?>

<!DOCTYPE html>
<html lang="en">

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shorcut icon" type="x-icon" href="images/websiteicon.png">
    <title>24K Resort</title>
    <link rel="stylesheet" href="css/home.css">
    <script src="https://aframe.io/releases/1.3.0/aframe.min.js"></script>
    <?php include 'includes/navbar.php'; ?>

    <style>
        ::-webkit-scrollbar {
            width: 100%px;
            border-radius: 25px;
            display: none;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-slider-thumb {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: transparent;
        }

        h2 {
            margin-bottom: 0.5rem;
        }

        #greeting-container {
            margin-left: 2.5%;
            width: 90%;
            color: #fff;
            margin-top: 1%;
            font-size: 3rem;
            font-weight: 700;
        }

        #karl {
            margin-left: 2.6%;
            color: #fff;
            margin-bottom: 2%;
        }
    </style>
</head>

<body>

    <div id="greeting-container"></div>
    <h2 id="karl">Explore our venue!</h2>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            ?>

            <br>
            <div id="virtual-tour-container">
                <a-scene embedded style="height: 400px;">
                    <a-sky src="<?php echo $row['image_path']; ?>"></a-sky>
                    <a-entity rotation="0 180 0"
                        animation="property: rotation; to: 0 540 0; loop: true; dur: 10000; easing: linear">
                        <a-triangle material="color: #fff; side: double;" scale="0.5 0.5 0.5" position="0 2 -5"
                            rotation="0 0 0"></a-triangle>
                    </a-entity>
                </a-scene>
            </div>

            <div class="venue-info">
                <h2><?php echo $row['details']; ?></h2>
                <p><?php echo $row['packages']; ?></p>
            </div>
            <br>
            <div class="venue-info">
                <p>₱<?php echo $row['prices']; ?></p>
            </div>
            <?php
        }
    }
    ?>
    <br>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var greetingContainer = document.getElementById("greeting-container");
            var user = <?php echo json_encode($user_data); ?>; // Retrieve user data from PHP

            var today = new Date();
            var hour = today.getHours();

            var greeting = "";
            if (hour < 12) {
                greeting = "Good morning";
            } else if (hour < 18) {
                greeting = "Good afternoon";
            } else {
                greeting = "Good evening";
            }

            // Display personalized greeting
            greetingContainer.innerHTML = `<p>${greeting}, ${user.username}!</p>`;
        });
    </script>

    <script>
        function maximizePicture() {
            var virtualTourContainer = document.getElementById("virtual-tour-container");
            var scene = virtualTourContainer.querySelector("a-scene");

            if (virtualTourContainer.style.maxWidth === "none") {
                virtualTourContainer.style.maxWidth = "800px";
                scene.style.height = "400px";
            } else {
                virtualTourContainer.style.maxWidth = "none";
                scene.style.height = "calc(100vh - 100px)";
            }
        }
    </script>
</body>

</html>