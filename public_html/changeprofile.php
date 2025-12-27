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
    <link rel="shortcut icon" type="x-icon" href="images/websiteicon.png">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <title>24K Resort | Manage Profile</title>
    <?php include 'includes/navbar.php'; ?>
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
        }

        .box {
            max-width: 80%;
            height: calc(100vh 90px);
            margin: 0 auto;
            background-color: transparent;
            backdrop-filter: blur(5px);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            padding: 15px;
            border-radius: 20px;
            box-shadow: -6px -6px 10px rgba(252, 252, 252, 0.1),
                        6px 6px 10px rgba(0, 0, 0, 0.1);
            margin-top: 1rem;
        }

        .form-box {
            width: 450px;
            text-align: left;
            padding: 20px;
        }

        .form-box header {
            font-size: 25px;
            color: #fff;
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
            width: 100%;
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

        .btn:hover {
            background-color: #fff;
            color: #000;
        }

        .links {
            margin-bottom: 15px;
            text-align: center;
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

        #profile-preview {
            display: none;
            height: 15rem;
            width: 15rem;
            margin-top: 10px;
            border-radius: 50%;
            overflow: hidden;
            margin-left: 33%;
            border: 0.5rem solid #fff;
            margin-bottom: 1rem;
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
    <div class="box form-box">
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $username = $_POST['username'];
            $cpnumber = $_POST['cpnumber'];
            $age = $_POST['age'];

            $id = $_SESSION['id'];

            if (isset($_FILES['profile-picture']) && $_FILES['profile-picture']['error'] === UPLOAD_ERR_OK) {
                $file_name = $_FILES['profile-picture']['name'];
                $file_temp = $_FILES['profile-picture']['tmp_name'];
                $file_type = $_FILES['profile-picture']['type'];

                $upload_directory = "uploads/";
                $target_path = $upload_directory . $file_name;

                if (move_uploaded_file($file_temp, $target_path)) {
                    $update_query = "UPDATE users SET image_path = '$target_path', username='$username', cpnumber='$cpnumber', age='$age' WHERE id = $id";
                } else {
                    echo "Error uploading file.";
                    exit;
                }
            } else {
                $update_query = "UPDATE users SET username='$username', cpnumber='$cpnumber', age='$age' WHERE id = $id";
            }

            $update_result = mysqli_query($con, $update_query);

            if ($update_result) {
                echo "<div class='message'>
            <p>Profile updated successfully!</p>
            </div> <br>";
                echo "<a href='changeprofile.php'><button class='btn'>Back</button>";
            }
        } else {
            $id = $_SESSION["id"];
            $query = mysqli_query($con, "SELECT * FROM users WHERE id=$id");
            while ($result = mysqli_fetch_assoc($query)) {
                $res_username = $result['username'];
                $res_cpnumber = $result['cpnumber'];
                $res_age = $result['age'];
                $res_image_path = $result['image_path'];
            }
            ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post"
                enctype="multipart/form-data">

                <div class="field input">
                    <label for="profile-picture">Profile Picture</label>
                    <img id="profile-preview" src="<?php echo $res_image_path; ?>" alt="Profile Picture"
                        style="display: block; width: 9rem; height: 9rem; border-radius: 50%;">

                    <input type="file" name="profile-picture" id="profile-picture" accept="image/*"
                        onchange="previewImage(event)">

                    <label for="profile-picture" class="custom-file-upload">
                        <ion-icon name="image-outline"></ion-icon> Change Profile Picture
                    </label>
                </div>

                <div class="field input">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" value="<?php echo $res_username; ?>" autocomplete="off"
                        required>
                </div>

                <div class="field input">
                    <label for="cpnumber">Cellphone Number</label>
                    <input type="tel" name="cpnumber" id="cpnumber" value="<?php echo $res_cpnumber; ?>" autocomplete="off"
                        pattern="09\d{9}" minlength="11" maxlength="11" placeholder="09" required>
                </div>

                <div class="field input">
                    <label for="age">Age</label>
                    <input type="number" name="age" id="age" value="<?php echo $res_age; ?>" autocomplete="off"
                        pattern="^(1[8-9]|[2-9][0-9]|100)$" required>
                </div>

                <input type="submit" class="btn" name="submit" value="Save">

                <div class="links">
                    <a href="forgotpassword.php">Change your password?</a>
                </div>
            </form>
        </div>
    <?php } ?>
    </div>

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
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function () {
                var preview = document.getElementById('profile-preview');
                preview.src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>

    <br>
</body>

</html>