<?php
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $car_number = $_POST['car_number'];

    // Delete query
    $query = "DELETE FROM newparkingn WHERE car_number='$car_number'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Record deleted successfully!'); window.location.href='index.php';</script>";
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>