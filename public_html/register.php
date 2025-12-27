<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shorcut icon" type="x-icon" href="images/websiteicon.png">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <title>24K Resort | Register</title>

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
            height: 100vh;
            background-attachment: fixed;
            margin-bottom: 10%;
        }

        .container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 90vh;
            padding-top: 20px;
        }

        .box {
            height: calc(100vh 90px);
            display: flex;
            flex-direction: column;
            padding: 25px 25px;
            border-radius: 20px;
            background-color: transparent;
            backdrop-filter: blur(50px);
            box-shadow: -6px -6px 10px rgba(252, 252, 252, 0.1),
                6px 6px 10px rgba(0, 0, 0, 0.1);
            color: #f3f2f2;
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
            margin-bottom: 10px;
            flex-direction: column;
            color: #f3f2f2;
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

        .links {
            margin-bottom: 15px;
            text-align: center;
            color: #f3f2f2;
        }

        .message {
            color: #f3f2f2;
        }

        #showPasswordCheckbox {
            height: 15px;
            transform: translateY(1.8px);
            width: 15px;
            margin-left: 64%;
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

        #preview {
            display: none;
            height: 9rem;
            width: 9rem;
            margin-top: 10px;
            border-radius: 50%;
            overflow: hidden;
            margin-left: 32%;
            border: 0.5rem solid #fff;
            margin-bottom: 0.7rem;
        }

        .custom-file-upload {
            display: inline-block;
            padding: 7px 20px;
            cursor: pointer;
            background-color: #74959A;
            color: #fff;
            border-radius: 10px;
            border: 0;
            text-align: center;
        }

        .custom-file-upload:hover {
            background-color: #fff;
            color: #342d2d;
        }

        .custom-file-upload ion-icon {
            font-size: 1.3rem;
            transform: translateY(3px);
        }

        #profile-picture {
            display: none;
        }
    </style>

</head>

<body>
    <div class="container">
        <div class="box form-box">

            <?php
            include ("php/config.php");

            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $username = $_POST["username"];
                $email = $_POST["email"];
                $cpnumber = $_POST["cpnumber"];
                $age = $_POST["age"];
                $password = $_POST["password"];

                // Hash the password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Check if profile picture is uploaded
                if (isset($_FILES['profile-picture']) && $_FILES['profile-picture']['error'] === UPLOAD_ERR_OK) {
                    $fileTmpPath = $_FILES['profile-picture']['tmp_name'];
                    $fileName = $_FILES['profile-picture']['name'];
                    $fileSize = $_FILES['profile-picture']['size'];
                    $fileType = $_FILES['profile-picture']['type'];

                    $uploadDirectory = 'uploads/';
                    $destPath = $uploadDirectory . $fileName;

                    // Move uploaded file to destination directory
                    if (move_uploaded_file($fileTmpPath, $destPath)) {
                        // Insert user data into the database
                        $insertQuery = "INSERT INTO users (username, email, cpnumber, age, password, image_path) VALUES ('$username', '$email', '$cpnumber', '$age', '$hashed_password', '$destPath')";
                        if (mysqli_query($con, $insertQuery)) {
                            echo "<div class='message'>
                                    <p>Registered Successfully!</p>
                                  </div> <br>";
                            echo "<a href='login.php'><button class='btn'>Back</button>";
                        } else {
                            echo "Error inserting user data into the database: " . mysqli_error($con);
                        }
                    } else {
                        echo "Error uploading the file.";
                    }
                } else {
                    echo "No file uploaded.";
                }
            } else {
                ?>
                <header>Sign Up</header>
                <form method="post" enctype="multipart/form-data">
                    <div class="field input">
                        <label for="profile-picture">Profile Picture</label>
                        <img id="preview" src="#" alt="Preview" style="display: none; max-width: 100%; margin-top: 10px;">
                        <input type="file" name="profile-picture" id="profile-picture" accept="image/*"
                            onchange="previewImage(event)" style="display: none;">

                        <label for="profile-picture" class="custom-file-upload">
                            <ion-icon name="image-outline"></ion-icon> Upload Profile Picture
                        </label>
                    </div>

                    <div class="field input">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" required>
                    </div>

                    <div class="field input">
                        <label for="username">Username</label>
                        <input type="text" name="username" id="username" required>
                    </div>

                    <div class="field input">
                        <label for="cpnumber">Cellphone Number</label>
                        <input type="tel" name="cpnumber" id="cpnumber" pattern="09\d{9}" minlength="11" maxlength="11"
                            placeholder="09" required>
                    </div>

                    <div class="field input">
                        <label for="age">Age</label>
                        <input type="number" name="age" id="age" pattern="^(1[8-9]|[2-9][0-9]|100)$" required>
                    </div>

                    <div class="field input">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" required>
                        <small id="password-message"></small>
                    </div>

                    <input type="checkbox" id="showPasswordCheckbox"> Show Password

                    <div class="field input">
                        <label for="confirm-password">Confirm Password</label>
                        <input type="password" name="confirm-password" id="confirm-password" required>
                        <small id="confirm-password-message"></small>
                    </div>

                    <div class="field">
                        <input type="submit" class="btn" name="submit" value="Register" required>
                    </div>

                    <div class="links">
                        Already have an account? <a href="login.php">Login now!</a>
                    </div>
                </form>
            <?php } ?>
        </div>
    </div>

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
        document.getElementById("email").addEventListener("input", function () {
            this.value = this.value.toLowerCase();

        });
    </script>

    <script>
        document.getElementById("age").addEventListener("input", function () {
            var age = parseInt(this.value);
            if (isNaN(age) || age < 18 || age > 100) {
                this.setCustomValidity("Age must be between 18 and 100");
            } else {
                this.setCustomValidity("");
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

    <script>
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function () {
                var preview = document.getElementById('preview');
                preview.src = reader.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</body>

</html>