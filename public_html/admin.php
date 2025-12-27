<?php
session_start();

include("php/config.php");

if (isset($_POST['submit'])) {
    $admin_email = mysqli_real_escape_string($con, $_POST['admin_email']);
    $admin_password = mysqli_real_escape_string($con, $_POST['admin_password']);

    $result = mysqli_query($con, "SELECT * FROM admins WHERE admin_email='$admin_email' AND admin_password='$admin_password' ") or die("Error");
    $row = mysqli_fetch_assoc($result);

    if (is_array($row) && !empty($row)) {
        $_SESSION["valid"] = $row["admin_email"];
        $_SESSION["admin_username"] = $row["admin_username"];
        $_SESSION["admin_age"] = $row["admin_age"];
        $_SESSION["id"] = $row["id"];
        header("Location: dashboard.php");
        exit(); // Make sure to exit after redirecting
    } else {
        $error_message = "Wrong Username or Password.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shorcut icon" type="x-icon" href="images/websiteicon.png">
    <title>24K Resort | Admin</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap');

        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-image: url('images/adminbackground.png');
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
            backdrop-filter: blur(20px);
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

        .btn {
            height: 35px;
            border: none;
            border-radius: 10px;
            background-color: #7FA4A4;
            margin-top: 10px;
            padding: 0px 10px;
            color: #fff;
            font-weight: 900;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #fff;
            color: #000;
        }
    </style>
    </head>

<body>
    <div class="container">
        <div class="box form-box">
            <header>Admin Login</header>
            <form action="" method="post">
                <div class="field input">
                    <label for="admin_email">Email</label>
                    <input type="email" name="admin_email" id="admin_email" required>
                </div>

                <div class="field input">
                    <label for="admin_password">Password</label>
                    <input type="password" name="admin_password" id="admin_password" required>
                </div>
                
                <?php if (isset($error_message)) { ?>
                <div class='message'>
                    <p style="color: red;"><?php echo $error_message; ?></p>
                </div>
            <?php } ?>
            <br>
                <div class="field">
                    <input type="submit" class="btn" name="submit" value="Login">
                </div>
            </form>
        </div>
    </div>
</body>

</html>
