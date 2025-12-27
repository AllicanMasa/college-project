<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="shorcut icon" type="x-icon" href="images/websiteicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

    <style>
        .card-container {
            display: flex;
            justify-content: space-evenly;
            margin-top: 9rem;
        }

        .card {
            width: 130px;
            background-color: transparent;
            backdrop-filter: blur(10rem);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.9s ease;
        }

        .card:hover {
            box-shadow: 0px 0px 20px rgba(252, 252, 252, 0.5);
            border: 0.5px solid white;
            transform: scale(1.05);
        }

        .card h2 {
            font-size: 20px;
            margin-bottom: 10px;
            text-align: center;
            color: #fff;
        }

        a.button:hover {
            color: #2eb8b8;
        }

        .card a.button {
            font-size: 6rem;
            text-align: center;
            display: block;
        }

        @media (width > 500px) {
            .card-container {
                display: flex;
                justify-content: space-evenly;
                margin-top: 7rem;
            }

            .card {
                width: 200px;
                background-color: transparent;
                backdrop-filter: blur(10rem);
                border-radius: 10px;
                padding: 20px;
                box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            }
        }
    </style>
    <?php include 'includes/adminnavigation.php'; ?>
    <title>24K | Inventory</title>

</head>

<body>

    <div class="card-container">
        <div class="card">
            <h2>View Chatbot</h2>
            <a href="admin_chatbot_inventory.php" class="button"><i class="ri-robot-3-fill"></i></a>
        </div>

        <div class="card">
            <h2>View Services</h2>
            <a href="adminservices.php" class="button"><i class="ri-service-fill"></i></a>
        </div>

        <div class="card">
            <h2>View Holiday</h2>
            <a href="holiday.php" class="button"><i class="ri-calendar-fill"></i></i></a>
        </div>
    </div>

</body>

</html>