<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

require 'DBconnect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $date = $_POST['shift_date'];
    $max_slots_arr = $_POST['max_slots'] ?? [];
    $status_arr = $_POST['status'] ?? [];

    foreach ($max_slots_arr as $mechanic_id => $max_slots) {

        $mechanic_id = (int)$mechanic_id;
        $max_slots = (int)$max_slots;
        $status = $status_arr[$mechanic_id] ?? 'available';

        $stmt = $conn->prepare("
            INSERT INTO mechanic_shifts (mechanic_id, shift_date, max_slots, status)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
            max_slots = VALUES(max_slots),
            status = VALUES(status)
        ");

        $stmt->bind_param("isis", $mechanic_id, $date, $max_slots, $status);
        $stmt->execute();
        $stmt->close();
    }

    $conn->close();

    header("Location: admin_dashboard.php?date={$date}&msg=Shifts updated successfully");
    exit();
}
?>