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
    <?php
    include 'edit_chatresponse.php';
    ?>
</body>

</html>
