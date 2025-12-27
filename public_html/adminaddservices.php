<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="shorcut icon" type="x-icon" href="images/websiteicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>24K | Services</title>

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
    <h2>Add Services</h2>
    <form id="serviceForm" action="insert.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="image">Image:</label>
            <input type="file" name="image" accept="image/*" required>
        </div>
        <div class="form-group">
            <label for="placename">Place Name:</label>
            <textarea name="placename" rows="4" required></textarea>
        </div>
        <div class="form-group">
            <label for="details">Place Details:</label>
            <textarea name="details" rows="4" required></textarea>
        </div>
        <div class="form-group">
            <label for="packages">Package Details:</label>
            <textarea name="packages" rows="4" required></textarea>
        </div>
        <div class="form-group">
            <label for="prices">Prices:</label>
            <input type="text" name="prices" placeholder="Enter price"
                oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
        </div>
        <button type="submit">Submit</button>
    </form>

</body>

</html>