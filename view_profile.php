<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

require 'DBconnect.php'; // Database connection

$user_id = $_SESSION['user']['user_id']; // Fetch user_id from the session

// Fetch user details
$sql_user = "SELECT full_name, email FROM users WHERE user_id = ?";
$stmt_user = $conn->prepare($sql_user);
if (!$stmt_user) die("SQL Error (User): " . $conn->error);

$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if ($result_user->num_rows > 0) {
    $user = $result_user->fetch_assoc();
} else {
    echo "User not found. Session User ID: $user_id";
    exit();
}

// Fetch all cars for this user
$sql_car = "SELECT car_id, car_license_no, car_engine_no, car_model, car_year, car_color 
            FROM cars WHERE user_id = ?";
$stmt_car = $conn->prepare($sql_car);
if (!$stmt_car) die("SQL Error (Car): " . $conn->error);

$stmt_car->bind_param("i", $user_id);
$stmt_car->execute();
$result_car = $stmt_car->get_result();
$cars = $result_car->fetch_all(MYSQLI_ASSOC); // Array of cars

$stmt_user->close();
$stmt_car->close();
$conn->close();

include 'header2.php'; // Common header
?>

<div class="profile-details">
    <h2>Your Profile</h2>
    <table class="profile-details">
        <tr>
            <th>Full Name:</th>
            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
        </tr>
        <tr>
            <th>Email:</th>
            <td><?php echo htmlspecialchars($user['email']); ?></td>
        </tr>
    </table>

    <h3>Your Cars</h3>

    <?php if (count($cars) > 0): ?>
        <table class="profile-details">
            <tr>
                <th>License No</th>
                <th>Engine No</th>
                <th>Model</th>
                <th>Year</th>
                <th>Color</th>
            </tr>
            <?php foreach($cars as $car): ?>
            <tr>
                <td><?php echo htmlspecialchars($car['car_license_no']); ?></td>
                <td><?php echo htmlspecialchars($car['car_engine_no']); ?></td>
                <td><?php echo htmlspecialchars($car['car_model']); ?></td>
                <td><?php echo htmlspecialchars($car['car_year']); ?></td>
                <td><?php echo htmlspecialchars($car['car_color']); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No cars registered yet.</p>
    <?php endif; ?>

    <div class="profile-actions">
        <a href="update_profile.php" class="btn">Update Profile / Add Car</a>
        <a href="view_appointment.php" class="btn">View Appointments</a>
    </div>
</div>

<?php include 'footer.php'; ?>