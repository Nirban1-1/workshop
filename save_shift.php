<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

require 'DBconnect.php';

$date = $_POST['shift_date'];
$mechanic_id = $_POST['mechanic_id'];
$max_slots = $_POST['max_slots'];
$status = $_POST['status'];

// Validate inputs
if ($mechanic_id && $date) {
    // Check if shift already exists
    $stmt_check = $conn->prepare("SELECT shift_id FROM mechanic_shifts WHERE mechanic_id=? AND shift_date=?");
    $stmt_check->bind_param("is", $mechanic_id, $date);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        // Update existing shift
        $stmt = $conn->prepare("UPDATE mechanic_shifts SET max_slots=?, status=? WHERE mechanic_id=? AND shift_date=?");
        $stmt->bind_param("issi", $max_slots, $status, $mechanic_id, $date);
        $stmt->execute();
        $stmt->close();
    } else {
        // Insert new shift
        $stmt = $conn->prepare("INSERT INTO mechanic_shifts (mechanic_id, shift_date, max_slots, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isis", $mechanic_id, $date, $max_slots, $status);
        $stmt->execute();
        $stmt->close();
    }

    $stmt_check->close();

    echo "<script>
    alert('Shift saved successfully');
    window.location='admin_dashboard.php?date={$date}';
    </script>";
} else {
    echo "Invalid input!";
}

$conn->close();
?>