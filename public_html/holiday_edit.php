<?php
$con = mysqli_connect("localhost", "id22114795_masa", "1122915Allican*", "id22114795_masadb");

if (isset($_GET['id'])) {
    $holiday_id = $_GET['id'];

    $query = "SELECT * FROM holiday WHERE id = $holiday_id";
    $result = mysqli_query($con, $query);

    if ($result) {
        $service = mysqli_fetch_assoc($result);
    } else {
        echo "Error: " . mysqli_error($con);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $holidayname = mysqli_real_escape_string($con, $_POST['holidayname']);
    $date = $_POST['date'];
    $status = $_POST['status'];



    $update_query = "UPDATE holiday SET holidayname = '$holidayname', date = '$date', status = '$status' WHERE id = $holiday_id";
    $update_result = mysqli_query($con, $update_query);

    if ($update_result) {
        echo '<script>alert("Response updated successfully!");</script>';
        echo '<script>window.location.href = "holiday.php";</script>';
        exit();
    } else {
        echo '<script>alert("Error updating holiday: ' . mysqli_error($con) . '");</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Response</title>

    <style>
        h2 {
            text-align: left;
            font-size: 2rem;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
        }

        .form-group {
            margin-bottom: 10px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        textarea,
        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #000;
            border-radius: 10px;
            resize: none;
        }

        #response {
            height: 10rem;
        }

        .button[type="submit"] {
            font-weight: 600;
            font-size: 0.7rem;
            text-align: center;
            margin-top: 1.5rem;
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

        small {
            color: red;
        }

        select {
            width: 100%;
            height: 3rem;
            padding: 10px;
            border: 1px solid #000;
            border-radius: 10px;
            background-color: #fff;
            color: #000;
            font-size: 16px;
            cursor: pointer;
        }

        select option {
            background-color: #fff;
            color: #000;
        }

        select:focus {
            outline: none;
            border-color: #666;
            box-shadow: 0 0 5px #666;
        }
    </style>
</head>

<body>
    <h2>Edit Holiday</h2>
    <div id="error-message"></div>
    <form id="edit-form" method="post"
        action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $holiday_id; ?>"
        enctype="multipart/form-data">

        <div class="form-group">
            <label for="holidayname">Title:</label>
            <textarea type="text" id="holidayname" name="holidayname"><?php echo $service['holidayname']; ?></textarea>
        </div>

        <div>
            <label for="date">Date:</label>
            <input type="date" id="date" name="date" value="<?php echo $service['date']; ?>">
            <br>
        </div>

        <div>
            <label for="status">Status:</label>
            <select name="status">
                <option value="0" <?php if ($service['status'] == '0')
                    echo 'selected'; ?>>Not Active</option>
                <option value="1" <?php if ($service['status'] == '1')
                    echo 'selected'; ?>>Active</option>
            </select>

        </div>

        </div>

        <input class="button" type="submit" value="Save">
    </form>

    <script>
        document.getElementById('edit-form').addEventListener('submit', function (event) {
            var holidayname = document.getElementById('holidayname').value;
            var date = document.getElementById('date').value;

            // Check if response and keyword are not empty
            if (holidayname.trim() === '' || date.trim() === '') {
                // Prevent form submission
                event.preventDefault();
                // Display error message
                document.getElementById('error-message').innerText = 'Please fill in all fields.';
            } else {
                // Clear error message if fields are valid
                document.getElementById('error-message').innerText = '';
            }
        });
    </script>

</body>

</html>

<?php
mysqli_close($con);
?>