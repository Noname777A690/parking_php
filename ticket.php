<?php
include 'connect.php';

if (isset($_GET['ticket'])) {
    $ticket = $_GET['ticket'];
    $result = mysqli_query($conn, "SELECT * FROM newparkingn WHERE ticket_number = '$ticket'");
    $data = mysqli_fetch_assoc($result);
} else {
    echo "Ticket not found.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Parking Ticket</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
       .pt {
        text-align: center;
        color: yellow;
        font-weight: bold;
        font-family: Arial, Helvetica, sans-serif;
    }

    .tc {
        text-align: center;
        color: white;
        font-weight: bold;
        font-family: Arial, Helvetica, sans-serif;
    }

    .tcontainer {
        background: rgba(58, 57, 57, 0.7);
        text-align: center;
        font-size: 24px;
        font-weight: bold;
        padding: 10px;
        border-radius: 10px;
        width: 500px;
        margin: 20px auto;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        transition: transform 0.4s ease-in-out, box-shadow 0.4s ease-in-out;
    }

    .ticket-buttons {
        margin-top: 20px;
    }

    .ticket-buttons button {
        font-size: 20px;
        padding: 12px 20px;
        margin: 10px;
        border: none;
        border-radius: 8px;
        background-color: #007BFF;
        color: white;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .ticket-buttons button:hover {
        background-color: #0056b3;
    }

    </style>
</head>
<body>
    <div class=tcontainer>
    <div class=pt><h2>Parking Ticket</h2></div>
    <div class=tc>
    <p>Ticket Number: <?= $data['ticket_number'] ?></p>
    <p>Owner Name: <?= $data['owner'] ?></p>
    <p>Car Number: <?= $data['car_number'] ?></p>
    <p>Car Type: <?= $data['car_type'] ?></p>
    <p>Phone: <?= $data['phone'] ?></p>
    <p>Entry Date:<?= $data['entry_date'] ?></p>
    <p>Entry Time: <?= $data['entry_time'] ?></p>
    <div class="ticket-buttons">
    <button onclick="window.print()">
        <i class="fa-solid fa-file-arrow-down"></i> Print Ticket
    </button>
    <button onclick="window.location.href='index.php'">
        <i class="fa-solid fa-backward"></i> Back
    </button>
</div>
</div>
</div>
</body>
</html>
