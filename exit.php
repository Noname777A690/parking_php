<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "storedata");

$success = false;
$error = false;

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ticket_number = $_POST['ticket_number'];

    // Automatically set exit date and time
    date_default_timezone_set("Asia/Kolkata"); // Set to your timezone
    $exit_date = date("Y-m-d");
    $exit_time = date("H:i:s");

    // Check if ticket number exists
    $check_sql = "SELECT * FROM newparkingn WHERE ticket_number = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("s", $ticket_number);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Update exit time and date
        $update_sql = "UPDATE newparkingn SET exit_date = ?, exit_time = ? WHERE ticket_number = ?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("sss", $exit_date, $exit_time, $ticket_number);
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            $success = true;
        } else {
            $error = true;
        }
    } else {
        $error = true;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Car Exit</title>
    <script>
        function showSuccessAndRedirect() {
            alert("Car Exit Successfully!");
            window.location.href = "index.php";
        }
        function showError() {
            alert("Ticket no is incorrect or database problem.");
        }
    </script>
</head>
<body>
    <h2>Car Exit</h2>
    <form method="POST">
        <label>Ticket Number:</label>
        <input type="text" name="ticket_number" required><br><br>
        <button type="submit">Submit</button>
    </form>

    <?php
    if ($success) {
        echo "<script>showSuccessAndRedirect();</script>";
    } elseif ($error) {
        echo "<script>showError();</script>";
    }
    ?>
</body>
</html>
