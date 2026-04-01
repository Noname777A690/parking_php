<?php
include 'connect.php'; // Your DB connection

if (isset($_GET['car_number'])) {
    $car_number = $_GET['car_number'];

    // Fetch from DB using car_number
    $sql = "SELECT * FROM newparkingn WHERE car_number = '$car_number'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        $filename = "ticket_" . $car_number . ".txt";

        header('Content-Type: application/octet-stream');
        header("Content-Transfer-Encoding: Binary");
        header("Content-disposition: attachment; filename=\"$filename\"");

        echo "PARKING TICKET\n\n";
        echo "Owner Name: " . $row['owner_name'] . "\n";
        echo "Car Number: " . $row['car_number'] . "\n";
        echo "Phone: " . $row['phone_number'] . "\n";
        echo "Entry Date: " . $row['entry_date'] . "\n";
        echo "Entry Time: " . $row['entry_time'] . "\n";
        echo "Exit Date: " . $row['exit_date'] . "\n";
        echo "Exit Time: " . $row['exit_time'] . "\n";
        echo "\nThank you for using our parking service!";
    } else {
        echo "No ticket found for Car Number: $car_number";
    }
} else {
    echo "No car number provided.";
}
?>
