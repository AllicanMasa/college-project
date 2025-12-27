<?php
$con = mysqli_connect("localhost", "id22114795_masa", "1122915Allican*", "id22114795_masadb");
$sql = mysqli_query($con, "SELECT reservations.*, users.email FROM reservations INNER JOIN users ON reservations.users_id = users.id");

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];
    mysqli_query($con, "UPDATE reservations SET status='$status' WHERE id='$id'");
    header("location:adminreservation.php");
    die();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shorcut icon" type="x-icon" href="images/websiteicon.png">
    <title>24K | Customer Reservation</title>

    <script src="https://aframe.io/releases/1.3.0/aframe.min.js"></script>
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

        .cancelled-status {
            color: #ff0000;
        }

        .accepted-status {
            color: #99ff66;
        }

        .pending-status {
            color: #ffff00;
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

        .extra-request {
            max-width: 150px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        #status {
            margin-left: 0.7rem;
            width: 10rem;
            height: 1.5rem;
            border-radius: 5px;
        }

        .table-filter {
            border: 1px solid #000;
            width: 4rem;
            height: 1.2rem;
            border-radius: 5px;
            color: #000;
            margin-left: 0.3rem;
            transform: translateY(0.1rem);
        }

        .search-container input[type=text] {
            background-color: transparent;
            padding: 10px;
            margin-top: 3rem;
            margin-left: 1.2rem;
            margin-bottom: -8rem;
            height: 1.8rem;
            width: 300px;
            font-size: 16px;
            border-radius: 5px;
            border: 1.6px solid #ccc;
            color: #fff;
            font-size: 0.7rem;
        }

        #searchInput:hover {
            background: white;
            color: black;
        }

        ::placeholder {
            color: #a6a6a6;
        }

        .masa {
            background-color: transparent;
            margin-left: 0.2rem;
            height: 1.8rem;
            width: 4rem;
            font-size: 0.7rem;
            border-radius: 20px;
            border: 1.6px solid #ccc;
            color: #fff;
            font-size: 0.7rem;
        }

        .masa:hover {
            background: white;
            color: black;
        }

        #dateInput {
            background-color: transparent;
            padding: 10px;
            margin-top: 1rem;
            margin-left: 1.2rem;
            height: 1.8rem;
            width: 14.3rem;
            font-size: 16px;
            border-radius: 5px;
            border: 1.6px solid #ccc;
            color: #fff;
            font-size: 0.7rem;
        }

        #dateInput:hover {
            background: white;
            color: black;
        }
    </style>
</head>

<body>

    <div class="search-container">
        <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search anything...">
    </div>

    <div class="search-container">
        <input type="date" id="dateInput" onchange="filterByDate()" placeholder="Select date">
        <button class="masa" onclick="resetTable()">Reset</button>
    </div>

    <div class="container">
        <table id="emp-table">
            <thead>
                <tr>
                    <th col-index=1>#</th>
                    <th col-index=2>Type</th>
                    <th col-index=3>Name</th>
                    <th col-index=4>Email</th>
                    <th col-index=5>Package</th>
                    <th col-index=6>Date</th>
                    <th col-index=7>Time</th>
                    <th col-index=8>Total</th>
                    <th col-index=9>Status
                        <br>
                        <select class="table-filter" id="status-filter" onchange="filterByStatus()">
                            <option value="all">All</option>
                            <option value="Cancelled">Cancelled</option>
                            <option value="Pending">Pending</option>
                            <option value="Accepted">Accepted</option>
                        </select>
                    </th>
                    <th col-index=10>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $counter = 1;
                if (mysqli_num_rows($sql) > 0) {
                    while ($row = mysqli_fetch_array($sql)) { ?>
                        <tr>
                            <td><?php echo $counter++; ?></td>
                            <td><?php echo $row['type']; ?></td>
                            <td><?php echo $row['firstname']; ?>         <?php echo $row['lastname']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['package']; ?></td>
                            <td><?php echo $row['reserve_date']; ?></td>
                            <td><?php echo date("h:i A", strtotime($row['reserve_time'])); ?></td>
                            <td><?php echo $row['total']; ?></td>
                            <td><?php
                            if ($row['status'] == 'Pending') {
                                echo '<span class="pending-status">Pending</span>';
                            }
                            if ($row['status'] == 'Accepted') {
                                echo '<span class="accepted-status">Accepted</span>';
                            }
                            if ($row['status'] == 'Cancelled') {
                                echo '<span class="cancelled-status">Cancelled</span>';
                            }
                            ?></td>
                            <td>
                                <select
                                    onchange="status_update(this.options[this.selectedIndex].value,'<?php echo $row['id'] ?>')">
                                    <option value="Pending" <?php if ($row['status'] == 'Pending')
                                        echo 'selected'; ?>>Pending
                                    </option>
                                    <option value="Accepted" <?php if ($row['status'] == 'Accepted')
                                        echo 'selected'; ?>>Accept
                                    </option>
                                    <option value="Cancelled" <?php if ($row['status'] == 'Cancelled')
                                        echo 'selected'; ?>>Cancel
                                    </option>
                                </select>
                                <button onclick="openModal(<?php echo $row['id']; ?>)">Details</button>

                            </td>
                        </tr>
                    </tbody>
                <?php }
                } ?>
        </table>
    </div>
    <br>
    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div id="modal-content"></div>
        </div>
    </div>

    <script>
        function searchTable() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById("searchInput");
            filter = input.value.toUpperCase();
            table = document.getElementById("emp-table");
            tr = table.getElementsByTagName("tr");
            for (i = 0; i < tr.length; i++) {
                td = tr[i].getElementsByTagName("td");
                for (var j = 0; j < td.length; j++) {
                    if (td[j]) {
                        txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            tr[i].style.display = "";
                            break;
                        } else {
                            tr[i].style.display = "none";
                        }
                    }
                }
            }
        }

        function status_update(value, id) {
            let url = "http://24kresortreservastion.000webhostapp.com/adminreservation.php";
            window.location.href = url + "?id=" + id + "&status=" + value;
        }
    </script>

    <script>
        function filterByDate() {
            var inputDate = document.getElementById("dateInput").value;
            var table = document.getElementById("emp-table");
            var rows = table.getElementsByTagName("tr");

            for (var i = 0; i < rows.length; i++) {
                var dateCell = rows[i].getElementsByTagName("td")[5]; // Date column index
                if (dateCell) {
                    var cellDate = new Date(dateCell.textContent);
                    var selectedDate = new Date(inputDate);

                    if (isNaN(cellDate.getTime())) {
                        rows[i].style.display = ""; // Show rows without date cells
                    } else if (cellDate.toDateString() === selectedDate.toDateString()) {
                        rows[i].style.display = ""; // Show rows with matching dates
                    } else {
                        rows[i].style.display = "none"; // Hide rows with non-matching dates
                    }
                }
            }
        }
    </script>

    <script>
        function resetTable() {
            var table = document.getElementById("emp-table");
            var rows = table.getElementsByTagName("tr");

            // Loop through all rows except the header row
            for (var i = 1; i < rows.length; i++) {
                rows[i].style.display = ""; // Display all rows
            }
        }
    </script>


    <script>
        function filterByStatus() {
            var statusFilter = document.getElementById("status-filter").value;
            var rows = document.querySelectorAll("#emp-table tbody tr");

            rows.forEach(function (row) {
                var statusCell = row.querySelector("td:nth-child(9)");
                var status = statusCell.textContent.trim();

                if (statusFilter === "all" || status === statusFilter) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        }

        function status_update(value, id) {
            let url = "http://24kresortreservastion.000webhostapp.com/adminreservation.php";
            window.location.href = url + "?id=" + id + "&status=" + value;
        }
    </script>

    <script>
        window.onload = () => {
            console.log(document.querySelector("#emp-table > tbody > td:nth-child(9) ").innerHTML)
        };

        getUniqueValuesFromColumn()

    </script>

    <script type="text/javascript">
        function status_update(value, id) {
            let url = "http://24kresortreservastion.000webhostapp.com/adminreservation.php";
            window.location.href = url + "?id=" + id + "&status=" + value;
        }
    </script>

    <script>
        function openModal(id) {
            // Send an AJAX request to fetch reservation details
            var xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    // Update the modal content with the response from the server
                    document.getElementById("modal-content").innerHTML = xhr.responseText;

                    // Display the modal
                    document.getElementById("myModal").style.display = "block";
                }
            };
            xhr.open("GET", "get_reservation_details.php?id=" + id, true);
            xhr.send();
        }

        function closeModal() {
            // Hide the modal
            document.getElementById("myModal").style.display = "none";
        }
    </script>


</body>

</html>