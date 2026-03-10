<?php
session_start();
require 'DBconnect.php';
include 'header2.php';

// Make sure user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['user_id'];
$car_id = isset($_GET['car_id']) ? $_GET['car_id'] : '';
$mechanic_id = isset($_GET['mechanic_id']) ? $_GET['mechanic_id'] : '';
$date = isset($_GET['date']) ? $_GET['date'] : '';

if ($car_id == '' || $mechanic_id == '' || $date == '') {
    echo "<p>Error: Missing car, mechanic, or date info.</p>";
    exit();
}

// Fetch user info
$sql_user = "SELECT full_name, email FROM users WHERE user_id = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
$user = $result_user->fetch_assoc();

// Fetch car info
$sql_car = "SELECT car_model, car_license_no FROM cars WHERE car_id = ?";
$stmt_car = $conn->prepare($sql_car);
$stmt_car->bind_param("i", $car_id);
$stmt_car->execute();
$result_car = $stmt_car->get_result();
$car = $result_car->fetch_assoc();

// Fetch mechanic info
$sql_mech = "SELECT mechanic_name, payment_per_slot FROM mechanics WHERE mechanic_id = ?";
$stmt_mech = $conn->prepare($sql_mech);
$stmt_mech->bind_param("i", $mechanic_id);
$stmt_mech->execute();
$result_mech = $stmt_mech->get_result();
$mechanic = $result_mech->fetch_assoc();

// Handle confirm button
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
    $service_type = $_POST['service_type'];

    // Check mechanic slot availability
    $sql_slots = "
        SELECT m.max_daily_slots, COUNT(a.appointment_id) AS booked
        FROM mechanics m
        LEFT JOIN appointments a
            ON m.mechanic_id = a.mechanic_id
            AND a.appointment_date = ?
        WHERE m.mechanic_id = ?";
    $stmt_slots = $conn->prepare($sql_slots);
    $stmt_slots->bind_param("si", $date, $mechanic_id);
    $stmt_slots->execute();
    $result_slots = $stmt_slots->get_result();
    $data = $result_slots->fetch_assoc();

    if ($data['booked'] >= $data['max_daily_slots']) {
        echo "<p>No slots available for this mechanic on this date.</p>";
    } else {
        $sql_insert = "INSERT INTO appointments (user_id, car_id, mechanic_id, appointment_date, service_type) 
                       VALUES (?, ?, ?, ?, ?)";
        $stmt_insert = $conn->prepare($sql_insert);
        $stmt_insert->bind_param("iiiss", $user_id, $car_id, $mechanic_id, $date, $service_type);

        if ($stmt_insert->execute()) {
            echo "<h3>Appointment confirmed successfully!</h3>";
            echo "<a href='dashboard.php'>Back to Dashboard</a>";
            exit();
        } else {
            echo "<p>Error confirming appointment: " . $stmt_insert->error . "</p>";
        }
    }
}
?>

<h2>Confirm Appointment</h2>
<div>
    <p><strong>User Name:</strong> <?php echo htmlspecialchars($user['full_name']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <hr>
    <p><strong>Car Model:</strong> <?php echo htmlspecialchars($car['car_model']); ?></p>
    <p><strong>Car License No:</strong> <?php echo htmlspecialchars($car['car_license_no']); ?></p>
    <hr>
    <p><strong>Mechanic:</strong> <?php echo htmlspecialchars($mechanic['mechanic_name']); ?></p>
    <p><strong>Service Cost:</strong> <?php echo htmlspecialchars($mechanic['payment_per_slot']); ?> BDT</p>
    <p><strong>Appointment Date:</strong> <?php echo htmlspecialchars($date); ?></p>
</div>

<form method="POST">
    <label for="service_type">Select Service Type:</label>
    <select name="service_type" id="service_type" required>
        <option value="Regular">Regular Service</option>
        <option value="Urgent">Urgent Service</option>
    </select>
    <br><br>

    <input type="hidden" name="car_id" value="<?php echo $car_id; ?>">
    <input type="hidden" name="mechanic_id" value="<?php echo $mechanic_id; ?>">
    <input type="hidden" name="date" value="<?php echo $date; ?>">
    <button type="submit" name="confirm" class="btn">Confirm Appointment</button>
</form>