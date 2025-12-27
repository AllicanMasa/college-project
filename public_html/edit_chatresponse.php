<?php
$con = mysqli_connect("localhost", "id22114795_masa", "1122915Allican*", "id22114795_masadb");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_GET['id'])) {
        $chat_response_id = $_GET['id'];
        
        $response = $_POST['response'];
        $keyword = $_POST['keyword'];
        $status = $_POST['status'];

        $update_query = "UPDATE chat_response SET response = ?, keyword = ?, status = ? WHERE id = ?";
        $stmt = $con->prepare($update_query);
        $stmt->bind_param("ssii", $response, $keyword, $status, $chat_response_id);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            echo '<script>alert("Response updated successfully!");</script>';
            echo '<script>window.location.href = "admin_chatbot_inventory.php";</script>';
            exit();
        } else {
            echo '<script>alert("Error updating service: ' . $con->error . '");</script>';
        }

        $stmt->close();
    } else {
        echo '<script>alert("Error: Invalid request.");</script>';
    }
}

if (isset($_GET['id'])) {
    $chat_response_id = $_GET['id'];

    $query = "SELECT * FROM chat_response WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $chat_response_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $service = $result->fetch_assoc();
    } else {
        echo '<script>alert("Error: Service not found.");</script>';
    }

    $stmt->close();
}
?>

<h2>Edit Response</h2>
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $chat_response_id; ?>"
    enctype="multipart/form-data">

    <div class="form-group">
        <label for="response">Response:</label>
        <textarea id="response" name="response"><?php echo isset($service['Response']) ? $service['Response'] : ''; ?></textarea>
    </div>

    <div class="form-group">
        <label for="keyword">Keyword:</label>
        <input type="text" id="keyword" name="keyword" value="<?php echo isset($service['keyword']) ? $service['keyword'] : ''; ?>">
        <small><i>Use short words as much as possible.</i></small>
    </div>

    <div class="form-group">
        <label for="status">Status:</label>
        <select id="status" name="status">
            <option value="0" <?php echo isset($service['status']) && $service['status'] == 0 ? 'selected' : ''; ?>>Not Active</option>
            <option value="1" <?php echo isset($service['status']) && $service['status'] == 1 ? 'selected' : ''; ?>>Active</option>
        </select>
    </div>

    <input class="button" type="submit" value="Save">
</form>
