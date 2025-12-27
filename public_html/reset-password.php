<?php

$token = $_GET["token"];

$token_hash = hash("sha256", $token);

$mysqli = require __DIR__ . "/database.php";

$sql = "SELECT * FROM users
            WHERE reset_token_hash = ?";

$stmt = $mysqli->prepare($sql);

$stmt->bind_param("s", $token_hash);

$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

if ($user == null) {
    die("token not found");
}

if (strtotime($user["reset_token_expires_at"]) <= time()) {
    die("token has expired");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

        #password,
        #confirm-password {
            height: 40px;
            width: 100%;
            font-size: 16px;
            padding: 0 10px;
            margin-bottom: 15px;
            border-radius: 10px;
            border: 1px solid #ccc;
            outline: none;
        }

        button {
            height: 35px;
            border: none;
            border-radius: 10px;
            background-color: #74959A;
            margin-top: 10px;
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

        #showPasswordCheckbox {
            height: 15px;
            transform: translateY(1.8px);
            width: 15px;
            margin-left: 63%;
        }
    </style>

</head>

<body>
    <div class="container">
        <form method="post" action="process-reset-password.php">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
            <div class="box form-box">
                <header>Change Password</header>
                <form action="" method="post">

                    <div class="field input">
                        <label for="password">New Password</label>
                        <input type="password" name="password" id="password" required>
                        <small id="password-message"></small>
                        <input type="checkbox" id="showPasswordCheckbox"> Show Password

                    </div>

                    <div class="field input">
                        <label for="confirm-password">Confirm Password</label>
                        <input type="password" name="confirm-password" id="confirm-password" required>
                        <small id="confirm-password-message"></small>

                    </div>
                    <button>Save</button>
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

                <script>
                    function validatePassword() {
                        var password = document.getElementById("password").value;
                        var confirmPassword = document.getElementById("confirm-password").value;
                        var passwordMessage = document.getElementById("password-message");
                        var confirmMessage = document.getElementById("confirm-password-message");

                        var pattern = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*()])[a-zA-Z\d!@#$%^&*()]{8,}$/;

                        if (!pattern.test(password)) {
                            passwordMessage.textContent = "Password must contain at least one uppercase letter, one lowercase letter, one number, one special character, and be at least 8 characters long.";
                            passwordMessage.style.color = "red";
                        } else {
                            passwordMessage.textContent = "";
                        }

                        if (password !== confirmPassword) {
                            confirmMessage.textContent = "Passwords do not match.";
                            confirmMessage.style.color = "red";
                        } else {
                            confirmMessage.textContent = "";
                        }
                    }

                    document.getElementById("password").addEventListener("input", validatePassword);
                    document.getElementById("confirm-password").addEventListener("input", validatePassword);
                </script>
            </div>
    </div>
</body>

</html>