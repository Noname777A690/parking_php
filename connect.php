<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "storedata";

$conn = mysqli_connect("localhost", "root", "", "storedata");
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
mysqli_query($conn, "SET time_zone = 'GMT+05:30'"); // Adjust for your region
?>
