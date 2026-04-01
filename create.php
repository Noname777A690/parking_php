<?php
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $owner = $_POST['owner'];
    $car_number = $_POST['car_number'];
    $car_type = $_POST['car_type'];
    $phone = $_POST['phone'];

    // Set timezone & capture system time
    date_default_timezone_set("Asia/Kolkata");
    $entry_date = date("Y-m-d");
    $entry_time = date("H:i:s");

    // Generate unique ticket number
    $ticket_number = uniqid("TKT");

    // Insert into database
    $sql = "INSERT INTO newparkingn (ticket_number, owner, car_number, car_type, phone, entry_date, entry_time) 
            VALUES ('$ticket_number', '$owner', '$car_number', '$car_type', '$phone', '$entry_date', '$entry_time')";

    if (mysqli_query($conn, $sql)) {
        header("Location: ticket.php?ticket=$ticket_number");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
