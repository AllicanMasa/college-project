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
    <?php include 'includes/adminnavigation.php'; ?>
    <title>24K Resort | Manage Profile</title>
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
            height: 100vh;
            background-attachment: fixed;
            margin-bottom: 3%;
        }

        .box {
            max-width: 90%;
            height: calc(100vh 90px);
            margin: 0 auto;
            background-color: transparent;
            backdrop-filter: blur(5px);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            padding: 25px 25px;
            border-radius: 20px;
            box-shadow: 0 0 3px 0 rgba(0, 0, 0, 0.3);
        }

        .form-box {
            width: 450px;
            text-align: left;
            padding: 20px;
        }

        .form-box header {
            font-size: 25px;
            font-weight: 600;
            padding-bottom: 20px;
            border-bottom: 2px solid #000;
            margin-bottom: 20px;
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
            background-color: #518383;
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

        .links {
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="box form-box">
        <?php
        if (isset($_POST['submit'])) {
            $admin_username = $_POST['admin_username'];
            $admin_email = $_POST['admin_email'];
            $admin_mobile = $_POST['admin_mobile'];
            $admin_age = $_POST['admin_age'];
            $admin_password = $_POST['admin_password'];

            $id = $_SESSION['id'];

            $edit_query = mysqli_query($con, "UPDATE admins SET admin_username='$admin_username', admin_email='$admin_email', admin_mobile='$admin_mobile', admin_age='$admin_age', admin_password='$admin_password' WHERE id=$id ") or die("error occured");

            if ($edit_query) {
                echo "<div class='message'>
                <p>Saved Successfully!</p>
                </div> <br>";
                echo "<a href='dashboard.php'><button class='btn'>Back</button>";
            }
        } else {
            $id = $_SESSION["id"];
            $query = mysqli_query($con, "SELECT * FROM admins WHERE id=$id ");

            while ($result = mysqli_fetch_assoc($query)) {
                $res_admin_username = $result['admin_username'];
                $res_admin_email = $result['admin_email'];
                $res_admin_mobile = $result['admin_mobile'];
                $res_admin_age = $result['admin_age'];
                $res_admin_password = $result['admin_password'];
            }

            ?>
            <form action="" method="post">
                <div class="field input">
                    <label for="admin_username">Username</label>
                    <input type="text" name="admin_username" id="admin_username" value="<?php echo $res_admin_username; ?>"
                        autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="admin_email">Email</label>
                    <input type="email" name="admin_email" id="admin_email" value="<?php echo $res_admin_email; ?>"
                        autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="admin_mobile">Cellphone Number</label>
                    <input type="tel" name="admin_mobile" id="admin_mobile" value="<?php echo $res_admin_mobile; ?>"
                        autocomplete="off" pattern="09\d{9}" minlength="11" maxlength="11" placeholder="09" required>
                </div>

                <div class="field input">
                    <label for="admin_age">Age</label>
                    <input type="number" name="admin_age" id="admin_age" value="<?php echo $res_admin_age; ?>"
                        pattern="^(1[8-9]|[2-9][0-9]|100)$" required>
                </div>

                <div class="field input">
                    <label for="admin_password">New Password</label>
                    <input type="password" name="admin_password" id="admin_password"
                        value="<?php echo $res_admin_password; ?>" autocomplete="off" required>
                    <small id="password-message"></small>
                </div>

                <div class="field input">
                    <label for="confirm-password">Confirm New Password</label>
                    <input type="password" name="confirm-password" id="confirm-password"
                        value="<?php echo $res_admin_password; ?>" autocomplete="off" required>
                    <small id="confirm-password-message"></small>
                </div>

                <script>
                    document.getElementById("admin_email").addEventListener("input", function () {
                        this.value = this.value.toLowerCase();
                    });
                </script>

                <script>
                    document.getElementById("admin_age").addEventListener("input", function () {
                        var admin_age = parseInt(this.value);
                        if (isNaN(admin_age) || admin_age < 18 || admin_age > 100) {
                            this.setCustomValidity("Age must be between 18 and 100");
                        } else {
                            this.setCustomValidity("");
                        }
                    });
                </script>

                <script>
                    function validatePassword() {
                        var admin_password = document.getElementById("admin_password").value;
                        var confirmPassword = document.getElementById("confirm-password").value;
                        var passwordMessage = document.getElementById("password-message");
                        var confirmMessage = document.getElementById("confirm-password-message");

                        var pattern = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*()])[a-zA-Z\d!@#$%^&*()]{8,}$/;

                        if (!pattern.test(admin_password)) {
                            passwordMessage.textContent = "Password must contain at least one uppercase letter, one lowercase letter, one number, one special character, and be at least 8 characters long.";
                            passwordMessage.style.color = "red";
                        } else {
                            passwordMessage.textContent = "";
                        }

                        if (admin_password !== confirmPassword) {
                            confirmMessage.textContent = "Passwords do not match.";
                            confirmMessage.style.color = "red";
                        } else {
                            confirmMessage.textContent = "";
                        }
                    }
                    document.getElementById("admin_password").addEventListener("input", validatePassword);
                    document.getElementById("confirm-password").addEventListener("input", validatePassword);
                </script>

                <div class="field">
                    <input type="submit" class="btn" name="submit" value="Update" required>
                </div>
            </form>
        </div>
    <?php } ?>
    </div>
</body>

</html>