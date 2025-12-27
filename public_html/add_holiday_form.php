<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="shorcut icon" type="x-icon" href="images/websiteicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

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
        }

        button[type="submit"] {
            font-weight: 600;
            font-size: 0.7rem;
            text-align: center;
            color: #000;
            width: 100%;
            height: 2rem;
            background: transparent;
            border: 2px solid #000;
            border-radius: 10px;
        }

        button[type="submit"]:hover {
            background-color: #000;
            color: #fff;
        }
    </style>
</head>

<body>
    <h2>Add Holiday</h2>
   <form id="add-holiday-form" action="add_holiday.php" method="post">
    <label for="holidayname">Holiday Name:</label>
    <input type="text" id="holidayname" name="holidayname" required><br><br>

    <label for="date">Date:</label>
    <input type="date" id="date" name="date" required><br><br>

    <button type="submit">Add Holiday</button>
</form>

</body>

</html>














