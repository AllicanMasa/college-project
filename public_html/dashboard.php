<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shorcut icon" type="x-icon" href="images/websiteicon.png">
    <title>24K Resort</title>
    <link rel="stylesheet" href="css/admin.css">
    <script src="https://aframe.io/releases/1.3.0/aframe.min.js"></script>
    <?php include 'includes/adminnavigation.php'; ?>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            margin-top: 2rem;
            max-width: 60%;
            margin: 50px auto;
            background-color: transparent;
            backdrop-filter: blur(5rem);
            border-radius: 20px;
            box-shadow: -6px -6px 10px rgba(252, 252, 252, 0.1),
                6px 6px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            overflow: hidden;
        }

        .metric-container {
            display: flex;
            flex-direction: column;
            align-items: stretch;
        }

        .metrics {
            padding: 20px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        .metrics:last-child {
            border-bottom: none;
        }

        .metric-label {
            font-size: 18px;
            color: #fff;
            margin-bottom: 5px;
        }

        .metric-value {
            font-size: 24px;
            color: #80bdff;
            font-weight: bold;
        }

        h1 {
            color: #fff;
            font-weight: 800;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Reservation Metrics</h1>
        <div class="metric-container">
            <div class="metrics">
                <p class="metric-label">Total Reservations</p>
                <p class="metric-value" id="totalReservations">0</p>
            </div>
            <div class="metrics">
                <p class="metric-label">Total Users</p>
                <p class="metric-value" id="totalUsers">0</p>
            </div>
            <div class="metrics">
                <p class="metric-label">Total Cancelled Reservations</p>
                <p class="metric-value" id="totalCancelled">0</p>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            fetchMetrics();
        });

        function fetchMetrics() {
            // Fetch metrics from the server
            fetch('fetch_metrics.php')
                .then(response => response.json())
                .then(data => {
                    // Update HTML with fetched data
                    document.getElementById('totalReservations').textContent = data.totalReservations;
                    document.getElementById('totalUsers').textContent = data.totalUsers;
                    document.getElementById('totalCancelled').textContent = data.totalCancelled;
                })
                .catch(error => console.error('Error fetching metrics:', error));
        }

    </script>
</body>

</html>