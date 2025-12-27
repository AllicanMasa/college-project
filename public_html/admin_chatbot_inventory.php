<?php
$con = mysqli_connect("localhost", "id22114795_masa", "1122915Allican*", "id22114795_masadb");
$sql = mysqli_query($con, "SELECT * FROM chat_response");

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];
    mysqli_query($con, "UPDATE reservations SET status='$status' WHERE id='$id'");
    header("location:adminservices.php");
    die();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="shorcut icon" type="x-icon" href="images/websiteicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>24K | Manage Services</title>
    <?php include 'includes/adminnavigation.php'; ?>

    <style>
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }

        .container {
            width: 97%;
            margin: 3rem auto;
            overflow-x: auto;
            margin-top: 1rem;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            font-size: 0.7rem;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #fff;
            color: #000;
            font-weight: bold;
            text-align: center;
            width: 20rem;
        }

        tr:nth-child(even) {
            background-color: transparent;
            color: #fff;
        }

        tr {
            color: #fff;
        }

        tr:hover {
            background-color: rgba(255, 255, 255, 0.3);
            color: #fff;
        }

        select {
            font-size: 0.7rem;
            text-align: center;
            border-radius: 20px;
            color: #fff;
            height: 2rem;
            width: 4.5rem;
            background: transparent;
            border: 2px solid #fff;
        }

        button {
            margin-top: 0.5rem;
            font-size: 0.7rem;
            text-align: center;
            border-radius: 20px;
            color: #fff;
            width: 4.5rem;
            height: 2rem;
            background: transparent;
            border: 2px solid #fff;
        }

        option {
            color: #000;
            border-radius: 20px;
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

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 10% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            border-radius: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        #button-container {
            margin-left: 1.2rem;
            margin-top: 3rem;
            font-size: 0.7rem;
            text-align: center;
            border-radius: 20px;
            color: #fff;
            width: 6rem;
            height: 2rem;
            background: transparent;
            border: 1px solid #fff;
        }

        #button-container:hover {
            background: white;
            color: black;
        }

        .delete-btn {
            border-color: red;
            color: red;
            font-weight: 700;
        }
    </style>
</head>

<body>

    <button id="button-container" onclick="openModal(0)">Add Response</button>

    <div class="container">
        <table id="emp-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Response</th>
                    <th>Keyword</th>
                    <th>Status</th>
                    <th>Create Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $counter = 1;
                if (mysqli_num_rows($sql) > 0) {
                    while ($row = mysqli_fetch_array($sql)) { ?>
                        <tr>
                            <td><?php echo $counter++; ?></td>
                            <td><?php echo substr($row['Response'], 0, 50); ?>...</td>
                            <td><?php echo $row['keyword']; ?></td>
                            <td><?php echo ($row['status'] == '1') ? 'Active' : 'Not Active'; ?></td>
                            <td><?php echo date("F j, Y | g:i a", strtotime($row['createdate'])); ?></td>
                            <td>
                                <button class="edit-btn" onclick="openEditModal(<?php echo $row['id']; ?>)">Edit</button>
                                <button class="delete-btn" onclick="deleteResponse(<?php echo $row['id']; ?>)">Delete</button>
                            </td>
                        </tr>
                    <?php }
                } ?>
            </tbody>
        </table>
    </div>
    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div id="modal-content"></div>
        </div>

        <div id="myModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <div id="modal-content"></div>
            </div>
        </div>

        <script>
            function openEditModal(id) {
                var xhr = new XMLHttpRequest();
                xhr.onreadystatechange = function () {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        document.getElementById("modal-content").innerHTML = xhr.responseText;

                        document.getElementById("myModal").style.display = "block";
                    }
                };
                xhr.open("GET", "edit_response.php?id=" + id, true);
                xhr.send();
            }

            function closeModal() {
                document.getElementById("myModal").style.display = "none";
            }
        </script>

    </div>

    <br>

    <script>
        function openModal(id) {
            var xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById("modal-content").innerHTML = xhr.responseText;

                    document.getElementById("myModal").style.display = "block";
                }
            };
            xhr.open("GET", "addresponse.php?id=" + id, true);
            xhr.send();
        }

        function closeModal() {
            document.getElementById("myModal").style.display = "none";
        }
    </script>

    <script>
        function deleteResponse(id) {
            if (confirm("Are you sure you want to delete this response?")) {
                var xhr = new XMLHttpRequest();
                xhr.onreadystatechange = function () {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        window.location.reload();
                    }
                };
                xhr.open("GET", "delete_response.php?id=" + id, true);
                xhr.send();
            }
        }
    </script>

</body>

</html>