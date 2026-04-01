<?php
include 'connect.php';

// Handle search
$search = '';
if (isset($_POST['search'])) {
    $search = $_POST['car_number'];
    $query = "SELECT * FROM newparkingn WHERE car_number LIKE '%$search%'";
} else {
    $query = "SELECT * FROM newparkingn";
}

$result = mysqli_query($conn, $query);

// Handle delete all
if (isset($_POST['delete_all'])) {
    mysqli_query($conn, "DELETE FROM newparkingn");
    header("Location: ticketinfo.php");
    exit;
}

// Handle delete individual
if (isset($_GET['delete'])) {
    $car_number = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM newparkingn WHERE car_number = '$car_number'");
    header("Location: ticketinfo.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ticket Info</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            padding: 20px;
        }

        .container {
            width: 90%;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #444;
            padding: 10px;
            text-align: center;
        }

        form {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        input[type="text"] {
            width: 70%;
            padding: 8px;
        }

        button {
            padding: 8px 16px;
            cursor: pointer;
        }

        .danger {
            background-color: red;
            color: white;
            border: none;
        }

        .delete-link {
            color:orange;
            text-decoration: none;
        }

        .delete-link:hover {
            text-decoration: none;
            color:red;
            font-weight: bold;
        }
        .navbar {
            background: rgba(0, 0, 0, 0.8);
            padding:auto;
            text-align:left;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        .navbar a {
            text-decoration: none;
            color: white;
            font-size: 18px;
            padding: 10px 20px;
            display: inline-block;
            transition: transform 0.3s ease-in-out, background 0.3s;
        }

        .navbar a:hover {
            transform: scale(1.0);
            background:rgb(3, 148, 245);
            border-radius:5px;
        }
    </style>
</head>
<body>
<div class="navbar">
            <a href="index.php">HOME</a>
        </div>
<div class="container">
    <h2>Recorded Tickets</h2>

    <!-- Search Form -->
    <form method="post">
        <input type="text" name="car_number" placeholder="Search by Car Number" value="<?= htmlspecialchars($search) ?>">
        <button type="submit" name="search">Search</button>
        <button type="submit" name="delete_all" class="danger" onclick="return confirm('Are you sure you want to delete all tickets?')">Delete All</button>
    </form>

    <!-- Tickets Table -->
    <table>
        <thead>
            <tr>
                <th>Ticket Number</th>
                <th>Owner</th>
                <th>Car Number</th>
                <th>Car Type</th>
                <th>Phone</th>
                <th>Entry Date</th>
                <th>Entry Time</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['ticket_number'] ?></td>
                    <td><?= $row['owner'] ?></td>
                    <td><?= $row['car_number'] ?></td>
                    <td><?= $row['car_type'] ?></td>
                    <td><?= $row['phone'] ?></td>
                    <td><?= $row['entry_date'] ?></td>
                    <td><?= $row['entry_time'] ?></td>
                    <td>
                        <a class="delete-link" href="ticketinfo.php?delete=<?= $row['car_number'] ?>" onclick="return confirm('Delete this ticket?')">Delete</a>
                    </td>
                    
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="8">No tickets found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
