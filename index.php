<?php
include 'connect.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // your form processing logic here

    // After processing, refresh the page:
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parking Management</title>
    <style>
        body { 
            font-family: Arial, sans-serif;
            font-size: large; 
            margin: 20px; 
            padding: 20px;
        }
        table {
            width: 100%; 
            border-collapse: collapse; 
            margin: auto; 
            border: 3px solid black;
        }
        th, td {
            padding: 10px; 
            border: 2px solid black;
            text-align: center; 
        }
        th { 
            background-color: rgba(4, 148, 4, 0.8); 
            font-weight: bold;
        }

        .container {
            text-align: center;
            margin: auto; 
            background: #fff;
            width: 450px;
            padding: 1.5rem;
            margin: 50px auto;
            border-radius: 10px;
            box-shadow: 0 20px 35px rgba(0,0,1,0.9);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .container:hover {
            transform: scale(1.05);
            box-shadow: 0 25px 40px rgba(0, 0, 1, 0.7);
        }

        form {
            display: flex; 
            flex-direction: column; 
            margin-top: 20px;
        }

        input, select { 
            margin: 5px 0; 
            padding: 8px; 
        }

        button {
            margin: 5px 0;
            padding: 8px;
            background-color: rgb(35, 199, 248);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: rgb(12, 250, 44);
        }

        .entry, .exit1 {
            color: white;
            font-weight: 900;
            text-align: center;
        }

        /* Background Video Styling */
        #bg-video {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1; /* Send behind content */
        }

        /* Ensure content stays visible */
        body {
            position: relative;
            z-index: 1;
            color: white;
            font-weight: bold;
        }

        .entry-box, .exit-box {
            background: rgba(0, 0, 0, 0.7); /* Dark semi-transparent background */
            color: white;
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

        .entry-box:hover, .exit-box:hover {
            transform: scale(1.05);
            box-shadow: 0 25px 40px rgba(0, 0, 1, 0.7);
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
        .parking_box{
            background: rgba(0, 0, 0, 0.7); /* Dark semi-transparent background */
            color: white;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            padding: 10px;
            border-radius: 10px;
            width: auto;
            margin: 20px auto;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            transition: transform 0.4s ease-in-out, box-shadow 0.4s ease-in-out;

        }
        .parking_box:hover{
    transform: scale(1.05);
    box-shadow: 0 25px 40px rgba(0, 0, 1, 0.7);
        }
        button.delete-btn {
background-color: rgb(255, 102, 0);
}

button.delete-btn:hover {
background-color: rgb(250, 32, 32);
}
    </style>
</head>
<body>
         <div class="navbar">
            <a href="front.php">HOME</a>
            <a href="ticketinfo.php">TICKET</a>
        </div>
      <div class="video-container">
        <!-- Background Video -->
        <video autoplay loop muted playsinline id="bg-video">
            <source src="videoplayback - Trim.mp4" type="video/mp4">
            Your browser does not support HTML5 video.
        </video>

        <!-- Entry Section -->
        <div class="entry-box">
            <div class="entry"><h2> ENTRY </h2></div>
            <div class="container">
                <?php
                if (isset($_SESSION['enter_success_message'])) {
                    echo "<p style='color: green;'>" . $_SESSION['enter_success_message'] . "</p>";
                    unset($_SESSION['enter_success_message']);
                }

                if (isset($_SESSION['enter_error_message'])) {
                    echo "<p style='color: red;'>" . $_SESSION['enter_error_message'] . "</p>";
                    unset($_SESSION['enter_error_message']);
                }
                ?>
                <form method="POST" action="create.php" onsubmit="return validatePhoneNumber()">
                    <input type="text" name="owner" placeholder="Car Owner Name" required>
                    <input type="text" name="car_number" placeholder="Car Number" required>
                    <select name="car_type">
                        <option value="2">2-Wheeler</option>
                        <option value="4">4-Wheeler</option>
                        <option value="6">6-Wheeler</option>
                    </select>
                    <input type="tell" id="phone" name="phone" placeholder="Phone Number" required>
                    <input type="date" name="entry_date" value="<?php echo date('Y-m-d'); ?>">
                    <input type="time" name="entry_time" value="<?php echo date('H:i:s'); ?>">
                    <button type="submit">Submit</button>
                </form>
            </div>
        </div>

        <!-- Exit Section -->
        <div class="exit-box">
            <div class="exit1"><h2> EXIT </h2></div>
            <div class="container">
                <?php
                if (isset($_SESSION['success_message'])) {
                    echo "<p style='color: green;'>" . $_SESSION['success_message'] . "</p>";
                    unset($_SESSION['success_message']);
                }

                if (isset($_SESSION['error_message'])) {
                    echo "<p style='color: red;'>" . $_SESSION['error_message'] . "</p>";
                    unset($_SESSION['error_message']);
                }
                ?>
                <form method="POST" action="exit.php">
                    <input type="text" name="ticket_number" placeholder="Ticket Number" required><br>
                    <input type="date" name="exit_date" value="<?php echo date('Y-m-d'); ?>"><br>
                    <input type="time" name="exit_time" value="<?php echo date('H:i:s'); ?>"><br>
                    <button type="submit">Submit</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Parking Records Section -->
    <div class="parking_box"> 
        <div class="parking">
            <h2>PARKING RECORDS</h2>
        </div>
        <div class="parkingrecords">
            <table>
                <tr>
                    <th>Name</th><th>Phone No</th><th>Car No</th><th>Entry Date</th><th>Entry Time</th>
                    <th>Exit Date</th><th>Exit Time</th><th>Action</th>
                </tr>
                <?php
                $query = "SELECT * FROM newparkingn"; 
                $result = mysqli_query($conn, $query);
                if (!$result) {
                    die("Query Failed: " . mysqli_error($conn));
                }
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$row['owner']}</td>
                        <td>{$row['phone']}</td>
                        <td>{$row['car_number']}</td>
                        <td>{$row['entry_date']}</td>
                        <td>{$row['entry_time']}</td>
                        <td>" . ($row['exit_date'] ? $row['exit_date'] : '---') . "</td>
                        <td>" . ($row['exit_time'] ? $row['exit_time'] : '---') . "</td>
                        <td>
 <form method='POST' action='delete.php'>
     <input type='hidden' name='car_number' value='{$row['car_number']}'>
     <button type='submit' class='delete-btn'>Delete</button>
                </form>
            </td>
                    </tr>";
                }

     ?>
      </table>
</div>
</div>
</body>
</html>
