<?php
include 'connect.php';

if(isset($_POST['search'])) {
    $search = $_POST['search'];
    $query = "SELECT * FROM newparkingn WHERE car_number LIKE '%$search%'";
    $result = mysqli_query($conn, $query);

    if ($result->num_rows > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['name']}</td>
                    <td>{$row['phone_no']}</td>
                    <td>{$row['car_number']}</td>
                    <td>{$row['entry_date']}</td>
                    <td>{$row['entry_time']}</td>
                    <td>{$row['exit_date']}</td>
                    <td>{$row['exit_time']}</td>
                    <td><button class='delete-btn' data-id='{$row['id']}'>Delete</button></td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='9'>No records found</td></tr>";
    }
}
?>
