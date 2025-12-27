<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="shorcut icon" type="x-icon" href="images/websiteicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shorcut icon" type="x-icon" href="images/websiteicon.png">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/index.css">
    <title>24K Resort</title>

    <style>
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
    </style>
</head>

<body>
    <nav>
        <div class="nav_header">
            <div class="nav_logo">
                <a id="greeting">24K</a>
            </div>
            <div class="nav_menu_btn" id="menu-btn">
                <i class="ri-menu-line"></i>
            </div>
        </div>
        <ul class="nav_links" id="nav-links">
            <li><a href="login.php">Login</a></li>
            <li><a href="#" onclick="openAboutUs()">About Us</a></li>
            <li><a href="#" onclick="openEditModal()">Privacy</a></li>
        </ul>
        <button class="btn"></button>
    </nav>
    <div class="container">
        <div class="container_left">
            <h1>Enjoy Your Holidays</h1>
            <div class="container_btn">
                <button onclick="window.location.href='register.php'" class="btn">SIGN UP NOW!</button>
            </div>
        </div>
        <div class="container_right">
            <div class="images">
                <img src="images/gardenresort.png" alt="gardenresort" class="gardenresort" />
                <img src="images/mainevent.png" alt="mainevent" class="mainevent" />
            </div>
            <div class="content">
                <h4>Escape. Explore. Embrace.</h4>
                <h2>24K Resort</h2>
                <h3>Secure Your Spot, Seize the Serenity!</h3>
                <p>Unforgettable Experiences Await – Reserve Your Blissful Escape Today!</p>
            </div>
        </div>
        <div class="location">
            <span>
                <a
                    href="https://www.bing.com/maps?osid=5dd09b98-eb60-4f20-9969-5a72b235e3a2&cp=14.831435~121.000543&lvl=16&pi=0&v=2&sV=2&form=S00027"><i
                        class="ri-map-pin-fill"></i></a>
            </span>
            OUR LOCATION
        </div>
        <div class="socials">
            <span>
                <a href="https://www.instagram.com/taylorswift?igsh=MXYwbWxxY3FnNWpr"><i
                        class="ri-instagram-fill"></i></a>
            </span>
        </div>
    </div>

    <script>
        // Get current time
        var currentTime = new Date().getHours();

        // Select the greeting element
        var greetingElement = document.getElementById('greeting');

        // Set the greeting based on the time of day
        if (currentTime >= 5 && currentTime < 12) {
            greetingElement.innerHTML = '<a href="index.php">Good morning!</a>';
        } else if (currentTime >= 12 && currentTime < 18) {
            greetingElement.innerHTML = '<a href="index.php">Good afternoon!</a>';
        } else {
            greetingElement.innerHTML = '<a href="index.php">Good evening!</a>';
        }
    </script>
    <script src="https://unpkg.com/scrollreveal"></script>
    <script src="js/index.js"></script>

    <script>
        function openEditModal() {
            var modalContent = `
                <h1 class="allican" >Privacy Policy for 24K Hotel Reservation</h1>
                <br>
                <p>Welcome to 24K Hotel Reservation, where safeguarding the privacy and security of our clients' personal information is our top priority. This Privacy Policy articulates the types of personal data we gather, how it's utilized, and the protective measures we employ.</p>
                <br>
                <h2>Information Collection:</h2>
                <p>Personal Data: When you reserve a room, we may gather personal details like your name, contact information, payment specifics, and any special requests or preferences you may have. Usage Information: We may also collect data on your interactions with our website or chatbot, encompassing IP addresses, browser specifications, and the pages you visit.</p>
                <br>
                <h2>Data Utilization:</h2>
                <p>Reservation Handling: Your personal information is utilized to process and confirm your hotel booking efficiently. Communication: With your consent, we may use your contact information to transmit booking confirmations, updates, promotional offers, and handle billing matters. Enhancing Service Quality: We analyze usage data to enhance our website's functionality, ensuring a more user-friendly experience for our clientele.</p>
                <br>
                <h2>Data Retention:</h2>
                <p>We don't retain chatbot conversation history between clients. Once a conversation concludes, the data is promptly discarded and not stored in any manner.</p>
                <br>
                <h2>Data Security:</h2>
                <p>To prevent unauthorized access, disclosure, alteration, or destruction of your personal data, we employ suitable technical and organizational measures.</p>
                <br>
                <h2>Your Rights:</h2>
                <p>You maintain the right to access, rectify, or erase your personal information. Should you have any queries or concerns regarding our data usage, please contact us using the provided details.</p>
                <br>
                <h2>Contact Information:</h2>
                <p>For inquiries or concerns about our Privacy Policy or data handling practices, please reach out to us at <a href="mailto:24k.resort.25@gmail.com">24k.resort.25@gmail.com</a>. By utilizing our website, you agree to the stipulations outlined in this Privacy Policy.</p>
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

    <script>
        function openAboutUs() {
            var modalContent = `
        <h1 class="allican">About Us</h1>
        <br>
        <p>Our mission is to revolutionize your vacation planning at 24K Resort. With our cutting-edge web-based reservation and billing system, combined with immersive virtual tours and chatbot integration, we're here to make booking your dream getaway as effortless as a click. Join us on a journey where luxury meets convenience, and every moment is an opportunity to create unforgettable memories. Welcome to 24K Resort, where your perfect escape awaits.</p>
        <br>
        <p><strong>Disclaimer:</strong> Please note that this system is intended for study or research purposes only.</p>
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

</html>