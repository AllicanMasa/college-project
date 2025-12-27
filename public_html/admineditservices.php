<?php
$con = mysqli_connect("localhost", "id22114795_masa", "1122915Allican*", "id22114795_masadb");

if (isset($_GET['id'])) {
    $service_id = $_GET['id'];

    $query = "SELECT * FROM services WHERE id = $service_id";
    $result = mysqli_query($con, $query);

    if ($result) {
        $service = mysqli_fetch_assoc($result);
    } else {
        echo '<script>alert("Error: ' . mysqli_error($con) . '");</script>';
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $place_name = $_POST['place_name'];
    $details = $_POST['details'];
    $packages = $_POST['packages'];
    $prices = $_POST['prices'];

    if ($_FILES['image']['name']) {
        $file_name = $_FILES['image']['name'];
        $file_temp = $_FILES['image']['tmp_name'];
        $file_type = $_FILES['image']['type'];

        $upload_directory = "uploads/";
        $target_path = $upload_directory . $file_name;
        move_uploaded_file($file_temp, $target_path);

        $update_query = "UPDATE services SET image_path = '$target_path', placename = '$place_name', details = '$details', packages = '$packages', prices = '$prices' WHERE id = $service_id";
    } else {
        $update_query = "UPDATE services SET placename = '$place_name', details = '$details', packages = '$packages', prices = '$prices' WHERE id = $service_id";
    }

    $update_result = mysqli_query($con, $update_query);

    if ($update_result) {
        echo '<script>alert("Service updated successfully!");</script>';
        echo '<script>window.location.href = "adminservices.php";</script>';
        exit();
    } else {
        echo '<script>alert("Error updating service: ' . mysqli_error($con) . '");</script>';
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Service</title>

    <style>
        h2 {
            text-align: left;
            font-size: 2rem;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        input[type="file"],
        textarea,
        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #000;
            border-radius: 10px;
            resize: none;
            margin-bottom: 1rem;
        }

        .button[type="submit"] {
            font-weight: 600;
            font-size: 0.7rem;
            text-align: center;
            color: #fff;
            width: 100%;
            height: 2rem;
            background: #000;
            border-radius: 10px;
            border: 0px;
        }

        .button[type="submit"]:hover {
            background-color: #bfbfbf;
            color: #000;
        }

        .preview-image {
            max-width: 300px;
            margin-top: 10px;
        }

        #preview {
            margin-left: 33%;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <h2>Edit Service</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $service_id; ?>"
        enctype="multipart/form-data">

        <div class="form-group">
            <label for="image">Image:</label>
            <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(event)">
            <img id="preview" class="preview-image" src="<?php echo $service['image_path']; ?>" alt="Preview Image">
        </div>

        <div class="form-group">
            <label for="place_name">Place Name:</label>
            <input type="text" id="place_name" name="place_name" value="<?php echo $service['placename']; ?>">
        </div>

        <div>
            <label for="details">Place Details:</label>
            <input type="text" id="details" name="details" value="<?php echo $service['details']; ?>"><br>
        </div>

        <div>
            <label for="packages">Package Details:</label>
            <input type="text" id="packages" name="packages" value="<?php echo $service['packages']; ?>"><br>
        </div>

        <div>
            <label for="prices">Price:</label>
            <input type="text" id="prices" name="prices" value="<?php echo $service['prices']; ?>">
        </div>

        <input class="button" type="submit" value="Update">
    </form>

    <script>
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function () {
                var output = document.getElementById('preview');
                output.src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</body>

</html>

<?php
mysqli_close($con);
?>