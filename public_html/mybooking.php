<?php
session_start();
include_once 'php/config.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shorcut icon" type="x-icon" href="images/websiteicon.png">
    <title>24K Resort | My Booking</title>
    <?php include 'includes/navbar.php'; ?>

    <style>
        body {
            background-image: url('images/userbackground.png');
            background-size: cover;
            background-repeat: no-repeat;
            margin: 0;
            padding: 0;
            height: 100vh;
            background-attachment: fixed;
            scroll-behavior: smooth;
        }

        .section {
            background-color: transparent;
            padding: 15px;
            margin: 20px auto;
            width: 85%;
            margin-bottom: 20px;
            border-radius: 10px;
            backdrop-filter: blur(50px);
            box-shadow: -6px -6px 10px rgba(252, 252, 252, 0.1),
                6px 6px 10px rgba(0, 0, 0, 0.1);
            color: #ffffff;
        }

        h2 {
            font-size: 2rem auto;
            margin-bottom: 10px;
            font-weight: 900;
            color: #ffffff;
            text-align: left;
        }

        p {
            font-size: 1em auto;
            margin-bottom: 10px;
            color: #ffffff;
            text-align: left;
        }

        #cancelButton {
            width: 85%;
            margin: 0 7.5% auto;
            margin-bottom: 5%;
            background-color: red;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 15px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }

        #cancelButton:hover {
            background-color: #fff;
            color: #000;
        }

        .textarea {
            width: 100%;
            height: 100px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        p.login-prompt {
            color: #FF0000;
            font-style: italic;
        }

        input[type="text"],
        input[type="password"],
        input[type="email"],
        input[type="tel"],
        input[type="number"],
        input[type="search"],
        textarea {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            color: #333;
            background-color: #fff;
        }

        select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            color: #333;
            background-color: #fff;
            align-items: center;
            text-align: center;
        }

        small {
            font-size: 0.8rem;
            color: red;
            font-weight: 500;
            align-items: center;
            text-align: center;
        }

        .message-container {
            background-color: transparent;
            text-align: center;
            margin: 20px auto;
            min-height: 15%;
            max-height: 20%;
            margin-top: 15%;
            min-width: 30%;
            max-width: 40%;
            border-radius: 10px;
            backdrop-filter: blur(50px);
            box-shadow: -6px -6px 10px rgba(252, 252, 252, 0.1),
                        6px 6px 10px rgba(0, 0, 0, 0.1);
            color: #ffffff;
        }

        .error {
            text-align: center;
            transform: translateY(150%);
            font-weight: 700;
            font-size: 1.5rem auto;
        }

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

        .cancelButton.disabled {
            background-color: #ccc !important;
            color: #999 !important;
            cursor: not-allowed;
        }
    </style>
</head>

<body>

    <?php
    if (isset($_SESSION['id'])) {
        $users_id = $_SESSION['id'];

        $sql = "SELECT reservations.*, users.email, users.cpnumber
                FROM reservations
                INNER JOIN users ON reservations.users_id = users.id
                WHERE reservations.users_id = $users_id;";
        $result = mysqli_query($con, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {

                $res_status = $row['status'];

                $res_date = $row['reserve_date'];
                $res_time = $row['reserve_time'];
                $res_package = $row['package'];
                $res_request = $row['extrarequest'];

                $res_total = $row['total'];
                $res_refnum = $row['refnumber'];

                $res_fname = $row['firstname'];
                $res_lname = $row['lastname'];
                $res_email = $row['email'];
                $res_phone = $row['cpnumber'];

                ?>

                <div class="container">
                    <div class="section">
                        <h2>Your Reservation is:</h2>
                        <p>Status: <b><?php echo $res_status; ?></b></p>
                    </div>

                    <div class="section">
                        <h2>Reservation Details</h2>
                        <p>Date: <b><?php echo $res_date; ?></b></p>
                        <p>Arrival Time: <b><?php echo $res_time; ?></b></p>
                        <p>Package: <b><?php echo $res_package; ?></b></p>
                        <p style='text-align: justify;'>Request: <b><?php echo $res_request; ?></b></p>
                    </div>

                    <div class="section">
                        <h2>Payment Information</h2>
                        <p>Total Amount: <b>₱<?php echo $res_total; ?>.00</b></p>
                        <p>Reference Number: <b><?php echo $res_refnum; ?></b></p>
                    </div>

                    <div class="section">
                        <h2>Contact Information</h2>
                        <p>Name: <b><?php echo $res_fname . " " . $res_lname; ?></b></p>
                        <p>Email: <b><?php echo $res_email; ?></b></p>
                        <p>Phone: <b><?php echo $res_phone; ?></b></p>
                    </div>
                    <div class="section">
                        <small><i>Cancelling a reservation is only applicable if its status is pending.</i></small>
                    </div>
                    <button id="cancelButton" class="cancelButton" type="button" onclick="cancelBooking(<?php echo $row['id']; ?>)"
                        data-status="<?php echo $res_status; ?>">Cancel Reservation</button>
                </div>

                <?php
            }
        } else {
            echo "<div class='message-container'>";
            echo "<p class='error'>No reservation.</p>";
            echo "</div>";
        }
    }
    ?>

    <script>
        function cancelBooking(reservationId) {
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "cancel_reservation.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    if (xhr.responseText === "success") {
                        alert("Reservation cancelled successfully.");
                    } else {
                        alert("Failed to cancel reservation. Please try again later.");
                    }
                }
            };
            xhr.send("reservation_id=" + reservationId);
        }
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var cancelButtons = document.querySelectorAll('.cancelButton');
            cancelButtons.forEach(function (cancelButton) {
                var status = cancelButton.dataset.status;
                if (status === 'Cancelled' || status === 'Accepted') {
                    cancelButton.classList.add('disabled');
                    cancelButton.disabled = true;
                }
            });
        });
    </script>


</body>

</html>