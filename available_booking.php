<?php
include 'header2.php';
require 'DBconnect.php';

if (isset($_GET['date'])) {

    $date = $_GET['date'];

    $sql = "
    SELECT 
        m.mechanic_id,
        m.mechanic_name,
        m.phone,
        m.mechanic_image,
        m.payment_per_slot,
        COALESCE(s.max_slots, m.max_daily_slots) AS total_slots,
        COUNT(a.appointment_id) AS booked_slots,
        (COALESCE(s.max_slots, m.max_daily_slots) - COUNT(a.appointment_id)) AS available_slots
    FROM mechanics m

    LEFT JOIN mechanic_shifts s
        ON m.mechanic_id = s.mechanic_id
        AND s.shift_date = ?

    LEFT JOIN appointments a
        ON m.mechanic_id = a.mechanic_id
        AND a.appointment_date = ?

    WHERE (s.status IS NULL OR s.status = 'available')

    GROUP BY m.mechanic_id
    HAVING available_slots > 0
    ";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die('SQL Error: ' . $conn->error);
    }

    $stmt->bind_param("ss", $date, $date);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        echo "<h2>Available Mechanics for " . htmlspecialchars($date) . "</h2>";
        echo "<div class='mechanic-grid'>";

        while ($mechanic = $result->fetch_assoc()) {

            $image = !empty($mechanic['mechanic_image']) 
                ? $mechanic['mechanic_image'] 
                : "uploads/mechanics/default.png";

            echo "
            <div class='mechanic'>
                <img src='{$image}' alt='Mechanic Image'>
                <h4>{$mechanic['mechanic_name']}</h4>
                <p><strong>Service Price:</strong> {$mechanic['payment_per_slot']} BDT</p>
                <p><strong>Total Slots:</strong> {$mechanic['total_slots']}</p>
                <p><strong>Available Slots:</strong> {$mechanic['available_slots']}</p>
                <p><strong>Phone:</strong> {$mechanic['phone']}</p>
                <a href='book_appointment.php?mechanic_id={$mechanic['mechanic_id']}&date={$date}' class='btn'>Book Appointment</a>
            </div>
            ";
        }

        echo "</div>";

    } else {
        echo "<p>No mechanics available for this date.</p>";
    }

    $stmt->close();

} else {
    echo "<p>Please select a date first.</p>";
}

$conn->close();
include 'footer.php';
?>