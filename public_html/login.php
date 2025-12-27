<?php
session_start();

include("php/config.php");

if (!isset($_SESSION["valid"])) {
    if (isset($_POST['submit'])) {
        $email = mysqli_real_escape_string($con, $_POST['email']);
        $password = mysqli_real_escape_string($con, $_POST['password']);

        $result = mysqli_query($con, "SELECT * FROM users WHERE email='$email'") or die("Error");
        $row = mysqli_fetch_assoc($result);

        if (is_array($row) && !empty($row) && password_verify($password, $row['password'])) {
            $_SESSION["valid"] = $row["email"];
            $_SESSION["username"] = $row["username"];
            $_SESSION["age"] = $row["age"];
            $_SESSION["id"] = $row["id"];
            header("Location: home.php");
            exit();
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
    <link rel="shortcut icon" type="image/x-icon" href="images/websiteicon.png">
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
        color: #f3f2f2;
        box-shadow: -6px -6px 10px rgba(252, 252, 252, 0.1),
                    6px 6px 10px rgba(0, 0, 0, 0.1);
    }

    .form-box {
        width: 450px;
        margin: 0px 10px;
    }

    .form-box header {
        font-size: 25px;
        color: #f3f2f2;
        font-weight: 600;
        padding-bottom: 10px;
        border-bottom: 3px solid #f3f2f2;
        margin-bottom: 10px;
    }

    .form-box form .field {
        display: flex;
        color: #f3f2f2;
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
        background-color: #74959A;
        margin-top: 10px;
        padding: 0px 10px;
        color: #f3f2f2;
        font-weight: 900;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .btn:hover {
        background-color: #fff;
        color: #342d2d;
    }

    #showPasswordCheckbox {
        height: 15px;
        transform: translateY(1.8px);
        width: 15px;
        margin-bottom: 1rem;
    }
    
    .message {
        align-items: center;
        text-align: center;
        margin-bottom: 1rem;
    }
    
    .links {
        margin-left: 10%;
    }
    </style>

</head>

<body>
    <div class="container">
        <div class="box form-box">
            <header>Login</header>
            <form action="" method="post">
                <?php if (isset($error_message)) { ?>
                <div class='message'>
                    <p class="masa" style="color: red;"><?php echo $error_message; ?></p>
                </div>
                <?php } ?>
                
                <div class="field input">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" required>
                </div>

                <div class="field input">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required>
                </div>
                
                <input type="checkbox" id="showPasswordCheckbox"> Show Password
                
                <br>
                
                <a href="forgotpassword.php">Forgot Password?</a>

                <div class="field">
                    <input type="submit" class="btn" name="submit" value="Login">
                </div>
                <div class="links">
                    Don't have an account? <a href="register.php">Sign up now!</a>
                </div>
            </form>

            <script>
                const passwordField = document.getElementById("password");
                const showPasswordCheckbox = document.getElementById("showPasswordCheckbox");

                showPasswordCheckbox.addEventListener("change", function () {
                    if (this.checked) {
                        passwordField.type = "text";
                    } else {
                        passwordField.type = "password";
                    }
                });
            </script>
        </div>
    </div>
</body>

</html>
<?php } else {
    header("Location: home.php");
    exit();
} ?>