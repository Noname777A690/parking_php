<?php
include 'connect.php'; // Ensure this file correctly connects to your database

$search_query = "";
if (isset($_POST['search'])) {
    $search_query = $_POST['car_number'];
    $sql = "SELECT * FROM newparkingn WHERE car_number LIKE '%$search_query%'";
} else {
    $sql = "SELECT * FROM newparkingn"; // Fetch all records by default
}

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error executing query: " . mysqli_error($conn)); // Display SQL error
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Parking Data View</title>
    <style>
        /* General Styling */
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            color: white;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Background Video Styling */
        .video-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        #bg-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Navbar Styling */
        .navbar {
            background: rgba(0, 0, 0, 0.8);
            padding: 15px 0;
            text-align: center;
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
            transform: scale(1.2);
            background: #4CAF50;
            border-radius: 5px;
        }

        body {
            padding-top: 60px;
        }

        /* Search Bar Styling */
        .search-container {
            margin: 20px auto;
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .search-container input {
            width: 80%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 5px;
            outline: none;
        }

        .search-container button {
            padding: 10px;
            background: #4CAF50;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            margin-left: 10px;
        }

        .search-container button img {
            width: 20px;
            height: 20px;
        }

        /* Table Styling */
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.8);
            transition: transform 0.3s ease-in-out;
            color: black;
        }

        table:hover {
            transform: scale(1.05);
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #4CAF50;
            color: white;
        }

        tr:hover {
            background: rgba(133, 252, 202, 0.8);
            color: red;
            cursor: pointer;
            font-weight: 700;
        }
        .search-container {
    margin: 20px auto;
    width: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
}

.search-container form {
    display: flex;
    width: 100%;
    overflow: hidden;
}

.search-container input {
    width: 100%;
    padding: 10px;
    font-size: 16px;
    border: none;
    outline: none;
}

.search-container button {
    padding: 10px 15px;
    background:rgb(2, 162, 255);
    border: none;
    cursor: pointer;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
}

.search-container button i {
    font-size: 18px;
}
.search-container button:hover{
    background-color: rgb(40, 78, 247);
    

}

    </style>
</head>
<body>

<div class="video-container">
    <video autoplay loop muted playsinline id="bg-video">
        <source src="4059360-uhd_3840_2160_25fps.mp4" type="video/mp4">
        Your browser does not support HTML5 video.
    </video>
</div>
<div class="navbar">
    <a href="index.php">Parking</a>
    <a href="contact.php">Contact</a>
    <a href="about.php">About</a>
</div>

<!-- Search Bar -->
<div class="search-container">
    <form method="POST">
        <input type="text" name="car_number" placeholder="Enter Car Number" value="<?php echo htmlspecialchars($search_query); ?>">
        <button type="submit" name="search">
        <i class="fa-brands fa-searchengin"></i>
        </button>
    </form>
</div>

<div>
    <h2>RECORDS</h2>
    <table>
        <tr>
            <th>Car Owner Name</th>
            <th>Car Number</th>
            <th>Phone Number</th>
            <th>Entry Time</th>
            <th>Entry Date</th>
            <th>Exit Time</th>
            <th>Exit Date</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>".$row['owner']."</td>
                        <td>".$row['car_number']."</td>
                        <td>".$row['phone']."</td>
                        <td>".$row['entry_time']."</td>
                        <td>".$row['entry_date']."</td>
                        <td>".$row['exit_time']."</td>
                        <td>".$row['exit_date']."</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No data available</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
