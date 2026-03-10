<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$admin = $_SESSION['admin'];
require 'DBconnect.php';
?>
<?php include 'header3.php'; ?>

<div class="admin-dashboard">
    <h2>Welcome, <?php echo htmlspecialchars($admin['name']); ?>!</h2>

    <ul>
        <li><a href="manage_users.php" class="admin-btn">Manage Users</a></li>
        <li><a href="add_admin.php" class="admin-btn">Add Admin</a></li>
        <li><a href="add_mechanic.php" class="admin-btn">Add Mechanics</a></li>
        <li><a href="admin_logout.php" class="admin-btn logout-btn">Logout</a></li>
    </ul>

    <hr style="margin: 2rem 0;">

    <h3>Mechanic Shift Control</h3>
    <form method="GET" action="">
        <div class="form-group">
            <label for="shift_date">Select Date:</label>
            <input type="date" id="shift_date" name="date" value="<?php echo isset($_GET['date']) ? $_GET['date'] : ''; ?>" required>
        </div>
        <button type="submit" class="btn">Show Shifts</button>
    </form>

    <?php
    if (isset($_GET['date'])) {
        $date = $_GET['date'];

        // Fetch all mechanics
        $sql_mech = "SELECT mechanic_id, mechanic_name, phone, mechanic_image, payment_per_slot FROM mechanics ORDER BY mechanic_name";
        $res_mech = $conn->query($sql_mech);

        if ($res_mech->num_rows > 0) {
            echo "<form method='POST' action='update_shift.php'>";
            echo "<input type='hidden' name='shift_date' value='{$date}'>";
            echo "<div class='mechanic-grid' style='margin-top:2rem;'>";

            while ($mech = $res_mech->fetch_assoc()) {
                $mechanic_id = $mech['mechanic_id'];

                // Fetch or create default shift
                // Fetch shift for this mechanic
$stmt_shift = $conn->prepare("SELECT * FROM mechanic_shifts WHERE mechanic_id=? AND shift_date=?");
$stmt_shift->bind_param("is", $mechanic_id, $date);
$stmt_shift->execute();
$shift_res = $stmt_shift->get_result();

if ($shift_res->num_rows == 0) {
    // Insert default shift if none exists
    $stmt_insert = $conn->prepare("INSERT INTO mechanic_shifts (mechanic_id, shift_date, max_slots, status) VALUES (?, ?, 4, 'available')");
    $stmt_insert->bind_param("is", $mechanic_id, $date);
    $stmt_insert->execute();
    $stmt_insert->close();

    // Reload shift after insert
    $stmt_shift->execute();
    $shift_res = $stmt_shift->get_result();
}

$shift = $shift_res->fetch_assoc();

                // Count booked appointments
                $stmt_appt = $conn->prepare("SELECT COUNT(*) AS booked FROM appointments WHERE mechanic_id=? AND appointment_date=?");
                $stmt_appt->bind_param("is", $mechanic_id, $date);
                $stmt_appt->execute();
                $booked = $stmt_appt->get_result()->fetch_assoc()['booked'];
                $available_slots = $shift['max_slots'] - $booked;

                $image = !empty($mech['mechanic_image']) ? $mech['mechanic_image'] : "uploads/mechanics/default.png";

                echo "
                <div class='mechanic'>
                    <img src='{$image}' alt='Mechanic Image'>
                    <h4>{$mech['mechanic_name']}</h4>
                    <p><strong>Phone:</strong> {$mech['phone']}</p>
                    <p><strong>Service Price:</strong> {$mech['payment_per_slot']} BDT</p>
                    <p><strong>Available Slots:</strong> {$available_slots}</p>

                    <div class='form-group'>
                        <label>Max Slots:</label>
                        <input type='number' name='max_slots[{$mechanic_id}]' value='{$shift['max_slots']}' min='1'>
                    </div>

                    <div class='form-group'>
                        <label>Status:</label>
                        <select name='status[{$mechanic_id}]'>
                            <option value='available' ".($shift['status']=='available'?'selected':'').">Available</option>
                            <option value='off' ".($shift['status']=='off'?'selected':'').">Off</option>
                        </select>
                    </div>
                </div>
                ";

                $stmt_shift->close();
                $stmt_appt->close();
            }

            echo "</div>"; // mechanic-grid
            echo "<button type='submit' class='btn' style='margin-top:20px;'>Save All Shifts</button>";
            echo "</form>";
        } else {
            echo "<p>No mechanics found.</p>";
        }
    }

    $conn->close();
    ?>
</div>

<?php include 'footer.php'; ?>