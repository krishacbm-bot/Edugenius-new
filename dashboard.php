<?php
session_start();
include 'db.php';

if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM demo_requests ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
</head>

<body>

<h2>Edugenius Demo Requests</h2>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Product</th>
        <th>School</th>
        <th>Name</th>
        <th>Phone</th>
        <th>City</th>
        <th>Message</th>
        <th>City / State</th>
<th>Classrooms</th>
<th>board</th>
<th>Solution_interest</th>
<th>infrastructure</th>
<th>room_availability</th>
    </tr>

    <?php
    while($row = $result->fetch_assoc()) {
    ?>

    <tr>

        <td><?php echo $row['id']; ?></td>

        <td><?php echo $row['product_interest']; ?></td>

        <td><?php echo $row['school_name']; ?></td>

        <td><?php echo $row['person_name']; ?></td>

        <td><?php echo $row['phone']; ?></td>

        <td><?php echo $row['city']; ?></td>

        <td><?php echo $row['message']; ?></td>

        <td><?php echo $row['city']; ?></td>
<td><?php echo $row['classrooms']; ?></td>
<td><?php echo $row['board']; ?></td>
<td><?php echo $row['solution_interest']; ?></td>
<td><?php echo $row['infrastructure']; ?></td>
<td><?php echo $row['room_availability']; ?></td>




    </tr>

    <?php
    }
    ?>

</table>

</body>
</html>