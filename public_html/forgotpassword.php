<?php
session_start();

include ("php/config.php");
if (!isset($_SESSION["valid"])) {
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shorcut icon" type="x-icon" href="images/websiteicon.png">
    <title>24K Resort | Login</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap');

        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-image: url('images/userbackground.png');
            background-size: cover;
            background-repeat: no-repeat;
            margin: 0;
            padding: 0;
            height: 80vh;
            background-attachment: fixed;
        }

        .container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 90vh;
            padding-top: 0;
        }

        .box {
            display: flex;
            flex-direction: column;
            padding: 25px 25px;
            border-radius: 20px;
            background-color: transparent;
            backdrop-filter: blur(50px);
            color: #ffffff;
            box-shadow: 0 0 3px 0 rgba(0, 0, 0, 0.3);
        }

        .form-box {
            width: 450px;
            margin: 0px 10px;
        }

        .form-box header {
            font-size: 25px;
            font-weight: 600;
            padding-bottom: 10px;
            border-bottom: 3px solid #fff;
            margin-bottom: 10px;
        }

        .form-box form .field {
            display: flex;
            margin-bottom: 10px;
            flex-direction: column;
        }

        .form-box form .input input {
            height: 40px;
            width: 100%;
            font-size: 16px;
            padding: 0 10px;
            border-radius: 10px;
            border: 1px solid #ccc;
            outline: none;
        }

        button {
            height: 35px;
            width: 100%;
            border: none;
            border-radius: 10px;
            background-color: #74959A;
            margin-top: 10px;
            margin-bottom: 10px;
            padding: 0px 10px;
            color: #fff;
            font-weight: 900;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #fff;
            color: #000;
        }

        .links {
            margin-bottom: 15px;
            text-align: center;
        }
    </style>

</head>

<body>
    <div class="container">
        <div class="box form-box">

            <header>Registered Email</header>

            <form method="post" action="sendpasswordreset.php">

                <form action="" method="post">
                    <div class="field input">
                        <input type="email" name="email" id="email" required>
                    </div>

                    <button>Send</button>
                    <div class="links">
                        Do you want to cancel it? <a href="login.php">Login Now!</a>
                    </div>
                </form>
        </div>
    </div>
</body>

</html>