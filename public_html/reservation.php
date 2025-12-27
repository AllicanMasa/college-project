<?php
session_start();

// Check if the user is logged in and the user ID is set in the session
if (!isset($_SESSION['id'])) {
    // Redirect the user to the login page or handle unauthorized access
    header("Location: login.php");
    exit(); // Stop further execution
}

$user_id = $_SESSION['id'];
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shorcut icon" type="x-icon" href="images/websiteicon.png">
    <title>24K Resort | Reservation</title>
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
        }

        label {
            font-weight: bold;
        }

        input[type="text"],
        input[type="tel"],
        input[type="email"],
        input[type="date"],
        input[type="time"],
        #amount,
        select,
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #cccccc;
            border-radius: 10px;
            background-color: #ffffff;
            box-sizing: border-box;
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

        #packageDetails {
            width: 100%;
            height: 150px;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #cccccc;
            border-radius: 10px;
            background-color: #ffffff;
            box-sizing: border-box;
            resize: none;
        }

        select {
            appearance: none;
            -webkit-appearance: none;
            background-image: url('data:image/svg+xml;utf8,<svg fill="#555555" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M7 10l5 5 5-5z"/><path d="M0 0h24v24H0z" fill="none"/></svg>');
            background-repeat: no-repeat;
            background-position: right 10px center;
            padding-right: 35px;
        }

        textarea {
            resize: none;
        }

        #reservationButton {
            width: 80%;
            margin: 0 10% auto;
            margin-bottom: 10%;
            background-color: #74959A;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 15px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }

        #reservationButton:hover {
            background-color: #fff;
            color: #000;
        }

        .section {
            background-color: transparent;
            width: 80%;
            margin: 20px auto;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: -6px -6px 10px rgba(252, 252, 252, 0.1),
                6px 6px 10px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            color: #ffffff;
        }

        h2 {
            font-size: 2rem;
            margin-bottom: 10px;
            font-weight: 900;
            color: #ffffff;
        }

        #paypal-button-container {
            margin-left: 20%;
        }

        .blue-link {
            color: #608085;
        }

        .notifi {
            font-size: 0.8rem;
            color: red;
            font-weight: 500;
            align-items: center;
            text-align: center;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5);
        }

        /* Modal content */
        .modal-content {
            border-radius: 2rem;
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            text-align: justify;
        }

        /* Close button */
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        .allican {
            text-align: center;
        }

        .karl {
            color: #000;
        }
    </style>
</head>

<body>
    <form method="POST" id="reservationForm" action="store_reservation.php">
        <div class="section">
            <h2>Client Information</h2>
            <label for="firstname">First Name:</label>
            <input type="text" id="firstname" name="firstname" required />

            <br />

            <label for="lastname">Last Name:</label>
            <input type="text" id="lastname" name="lastname" required />

            <br />
        </div>

        <div class="section">
            <h2>Choose Date</h2>
            <label for="date">Date:</label>
            <input type="date" id="date" name="date" required />

            <br />

            <label for="time">Arrival Time:</label>
            <input type="time" id="time" name="time" required />
            <br />
        </div>

        <div class="section">
            <h2>Package Selection</h2>
            <label for="service">Select Package:</label>
            <select id="service" name="service">
                <?php include 'get_packages.php'; ?>
            </select>

            <br />

            <div id="packageInfo">
                <label for="packageDetails">Package Details:</label>
                <textarea id="packageDetails" name="packageDetails" readonly></textarea>
                <br />
            </div>
        </div>

        <div class="section">
            <h2>Event Type</h2>
            <label for="type">Select Event Type:</label>
            <select id="type" name="type">
                <option value="birthday">Birthday</option>
                <option value="wedding">Wedding</option>
                <option value="christening">Christening</option>
                <option value="christmasparty">Christmas Party</option>
                <option value="businessparty">Business Party</option>
                <option value="familyparty">Family Party</option>
                <option value="reunion">Reunion</option>
                <option value="other">Other</option>
            </select>

            <br />

            <label for="request">Extra Requests:</label>
            <textarea id="request" name="request" style="overflow: hidden;"
                placeholder="Things like number of chairs, customize decoration, or type of food can be write here..."></textarea>
            <br />
        </div>

        <div class="section">
            <h2>Payment</h2>
            <label for="total">Total Purchase Amount:</label>
            <input type="text" id="total" name="total" readonly />
            <br />
        </div>

        <div class="section">
            <label>
                <input type="checkbox" id="termsAndConditions" required />
                I agree to the <a class="blue-link" href="#" onclick="openTerms()">Terms and Conditions</a>
            </label>
        </div>

        <div class="section">
            <label class="notifi"><small>Make sure to fill out all the questions to enable the payment
                    button.</small></label>
        </div>

        <div id="paypal-button-container" style="display: none;"></div>

        <script>
            // Function to check if all required fields are filled
            function validateForm() {
                var inputs = document.querySelectorAll('input[required], select[required], textarea[required]');
                for (var i = 0; i < inputs.length; i++) {
                    if (inputs[i].type === 'checkbox' && !inputs[i].checked) {
                        return false; // Return false if any required checkbox is unchecked
                    }
                    if (!inputs[i].value) {
                        return false; // Return false if any required field is empty
                    }
                }
                return true; // Return true if all required fields are filled
            }

            // Function to show/hide the PayPal button container based on form validation
            function togglePaypalButton() {
                var paypalButtonContainer = document.getElementById("paypal-button-container");
                if (validateForm()) {
                    paypalButtonContainer.style.display = "block"; // Show PayPal button container if form is valid
                } else {
                    paypalButtonContainer.style.display = "none"; // Hide PayPal button container if form is not valid
                }
            }

            // Event listeners for form elements to trigger form validation
            var formElements = document.querySelectorAll('input[required], select[required], textarea[required]');
            for (var i = 0; i < formElements.length; i++) {
                formElements[i].addEventListener('input', togglePaypalButton);
            }

            // Render the PayPal button only when all required fields are filled
            togglePaypalButton();
        </script>

        <script>
            function updatePackageInfo(type) {
                var serviceSelect = document.getElementById("service");
                var targetElement = (type === "details") ? document.getElementById("packageDetails") : document.getElementById("total");
                var selectedService = serviceSelect.value;

                var xhr = new XMLHttpRequest();
                xhr.onreadystatechange = function () {
                    if (xhr.readyState === XMLHttpRequest.DONE) {
                        if (xhr.status === 200) {
                            targetElement.value = xhr.responseText;
                            document.getElementById("packageInfo").style.display = "block";
                        } else {
                            console.error('Failed to fetch ' + type);
                        }
                    }
                };

                xhr.open("GET", "get_package_details.php?service=" + encodeURIComponent(selectedService) + "&type=" + encodeURIComponent(type), true);
                xhr.send();
            }

            document.getElementById("service").addEventListener("change", function () {
                updatePackageInfo("details");
                updatePackageInfo("price");
            });

            updatePackageInfo("details");
            updatePackageInfo("price");
        </script>

        <script>
            function disableReservedDatesAndTimes() {
                var serviceSelect = document.getElementById("service");
                var selectedService = serviceSelect.value;
                var reserveDateInput = document.getElementById("date");
                var reserveTimeInput = document.getElementById("time");

                var xhr = new XMLHttpRequest();
                xhr.onreadystatechange = function () {
                    if (xhr.readyState === XMLHttpRequest.DONE) {
                        if (xhr.status === 200) {
                            var reservations = JSON.parse(xhr.responseText);

                            reservations.forEach(function (reservation) {
                                if (reservation.package === selectedService &&
                                    reservation.reserve_date === reserveDateInput.value &&
                                    reservation.reserve_time === reserveTimeInput.value) {
                                    reserveDateInput.disabled = true;
                                    reserveTimeInput.disabled = true;
                                }
                            });
                        } else {
                            console.error('Failed to fetch reservations');
                        }
                    }
                };

                xhr.open("GET", "get_reservations.php", true);
                xhr.send();
            }

            document.getElementById("service").addEventListener("change", disableReservedDatesAndTimes);
            document.getElementById("date").addEventListener("change", disableReservedDatesAndTimes);
            document.getElementById("time").addEventListener("change", disableReservedDatesAndTimes);

            disableReservedDatesAndTimes();

        </script>


        <!-- Include PayPal SDK -->
        <script
            src="https://www.paypal.com/sdk/js?client-id=AWr1EN4VvBu2VpVAqbfwZ7rU2Kkd_PRgYIkbOl20jTmgJr6VQIM_wcbqrTt0zSyQ21Gr7V2OYGWCJcQB&currency=PHP"></script>
        <!-- Add JavaScript for PayPal integration -->
        <script>
            // Render the PayPal button
            paypal.Buttons({
                createOrder: function (data, actions) {
                    // This function sets up the details of the transaction
                    return actions.order.create({
                        purchase_units: [{
                            amount: {
                                value: document.getElementById('total').value // Use the total amount from the hidden input field
                            }
                        }]
                    });
                },
                onApprove: function (data, actions) {
                    // This function captures the funds from the transaction
                    return actions.order.capture().then(function (details) {
                        // Show a success message to the buyer
                        alert('Transaction completed by ' + details.payer.name.given_name + '!');

                        // Submit the form to store the reservation details in the database
                        document.getElementById("reservationForm").submit();
                    });
                },
                onError: function (err) {
                    // Show an error message to the buyer
                    console.error(err);
                    alert('An error occurred. Please try again.');
                }
            }).render('#paypal-button-container');
        </script>

    </form>

    <script>
        function openTerms() {
            var modalContent = `
                <h1 class="allican" >Reservation Cancellation Policy for 24K Hotel</h1>
                <br>
                <p>Thank you for choosing 24K Hotel. Please be advised of our Reservation Cancellation Policy:</p>
                <br>
                <h2 class="karl">Cancellation Terms:</h2>
                <p>When cancelling a reservation, users acknowledge and agree to the following terms: Reservation cancellations are non-refundable, regardless of the circumstances. Users are responsible for adhering to the cancellation policy outlined at the time of booking. Any charges incurred through the cancellation process are the user's responsibility.</p>
                <br>
                <h2 class="karl">Policy Enforcement:</h2>
                <p>It is imperative that users carefully review and understand the cancellation terms prior to making a reservation. By proceeding with a reservation, users implicitly consent to the terms and conditions of our Reservation Cancellation Policy.</p>
                <br>
                <h2 class="karl">Contact Information:</h2>
                <p>If you have any inquiries or require further clarification regarding our Reservation Cancellation Policy, please do not hesitate to contact us at <a href="mailto:24k.resort.25@gmail.com">24k.resort.25@gmail.com</a>.</p>
            `;

            document.getElementById("modal-content").innerHTML = modalContent;
            document.getElementById("myModal").style.display = "block";
        }

        function closeModal() {
            document.getElementById("myModal").style.display = "none";
        }
    </script>

    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div id="modal-content"></div>
        </div>
    </div>
</body>

<br>

</html>