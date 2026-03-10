<?php
session_start();
require 'DBconnect.php';
include 'header2.php';

// Redirect if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user']['user_id'];

// Fetch all appointments for this user
$sql = "SELECT a.appointment_id,
               a.appointment_date,
               a.service_type,
               c.car_license_no,
               c.car_model,
               m.mechanic_name,
               s.slot_time,
               m.payment_per_slot
        FROM appointments a
        JOIN cars c ON a.car_id = c.car_id
        JOIN mechanics m ON a.mechanic_id = m.mechanic_id
        JOIN appointment_slots s ON a.slot_id = s.slot_id
        WHERE a.user_id = ?
        ORDER BY a.appointment_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>My Appointments</title>

<style>

body{
font-family:Arial;
background:#f4f4f4;
padding:20px;
}

.container{
background:white;
padding:25px;
max-width:1000px;
margin:auto;
border-radius:8px;
box-shadow:0 2px 8px rgba(0,0,0,0.1);
}

h2{
text-align:center;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th,td{
padding:10px;
border-bottom:1px solid #ddd;
text-align:left;
}

th{
background:#007bff;
color:white;
}

.btn{
padding:6px 12px;
background:#28a745;
color:white;
text-decoration:none;
border-radius:4px;
}

.btn:hover{
background:#218838;
}

</style>
</head>

<body>

<div class="container">

<h2>My Appointments</h2>

<table>

<tr>
<th>ID</th>
<th>Car</th>
<th>Mechanic</th>
<th>Service</th>
<th>Date</th>
<th>Slot</th>
<th>Cost</th>
<th>Action</th>
</tr>

<?php
if ($result->num_rows > 0) {

while ($row = $result->fetch_assoc()) {

echo "<tr>";

echo "<td>".htmlspecialchars($row['appointment_id'])."</td>";

echo "<td>".htmlspecialchars($row['car_license_no'])." - ".htmlspecialchars($row['car_model'])."</td>";

echo "<td>".htmlspecialchars($row['mechanic_name'])."</td>";

echo "<td>".htmlspecialchars($row['service_type'])."</td>";

echo "<td>".htmlspecialchars($row['appointment_date'])."</td>";

echo "<td>".htmlspecialchars($row['slot_time'])."</td>";

echo "<td>".number_format($row['payment_per_slot'],2)." BDT</td>";

echo "<td>
<a class='btn' href='appointment_details.php?appointment_id=".$row['appointment_id']."'>
View
</a>
</td>";

echo "</tr>";

}

} else {

echo "<tr><td colspan='8'>No appointments found.</td></tr>";

}
?>

</table>

</div>

</body>
</html>

<?php include 'footer.php'; ?>