<?php 
session_start();
require 'DBconnect.php';
include 'header2.php';

if (!isset($_SESSION['user'])) {
    echo "<p>Please <a href='login.php'>log in</a> to book an appointment.</p>";
    include 'footer.php';
    exit();
}

$user_id = $_SESSION['user']['user_id'];

// Initialize messages
$error = "";
$success = "";

// GET request: show booking form
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['mechanic_id']) && isset($_GET['date'])) {

    $mechanic_id = $_GET['mechanic_id'];
    $date = $_GET['date'];

    $sql = "SELECT mechanic_id, mechanic_name, payment_per_slot 
            FROM mechanics 
            WHERE mechanic_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $mechanic_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $mechanic = $result->fetch_assoc();
        $service_cost = $mechanic['payment_per_slot'];

        // available cars
        $sql_cars = "SELECT car_id, car_license_no, car_model
                     FROM cars
                     WHERE user_id = ?
                     AND car_id NOT IN (
                        SELECT car_id
                        FROM appointments
                        WHERE appointment_date = ?
                     )";

        $stmt_cars = $conn->prepare($sql_cars);
        $stmt_cars->bind_param("is", $user_id, $date);
        $stmt_cars->execute();
        $result_cars = $stmt_cars->get_result();
        $cars = $result_cars->fetch_all(MYSQLI_ASSOC);

        // available slots
        $sql_slots = "SELECT slot_id, slot_time
                      FROM appointment_slots
                      WHERE slot_id NOT IN (
                            SELECT slot_id
                            FROM appointments
                            WHERE mechanic_id = ?
                            AND appointment_date = ?
                      )";

        $stmt_slots = $conn->prepare($sql_slots);
        $stmt_slots->bind_param("is", $mechanic_id, $date);
        $stmt_slots->execute();
        $result_slots = $stmt_slots->get_result();
        $slots = $result_slots->fetch_all(MYSQLI_ASSOC);

        // Display form
        echo "
        <div style='max-width:800px;margin:20px auto;font-family:Arial'>
            <div style='background:#f9f9f9;padding:20px;border:1px solid #ddd;border-radius:8px;'>

                <h2>Confirm Appointment</h2>

                <p><strong>Mechanic:</strong> {$mechanic['mechanic_name']}</p>
                <p><strong>Service Cost:</strong> <span id='price'>{$service_cost}</span> BDT</p>
                <p><strong>Date:</strong> {$date}</p>

                <form method='POST' action='book_appointment.php'>

                    <label>Select Car:</label><br><br>
                    <select name='car_id' required>";
        if (count($cars) > 0) {
            foreach ($cars as $car) {
                echo "<option value='{$car['car_id']}'>{$car['car_license_no']} - {$car['car_model']}</option>";
            }
        } else {
            echo "<option disabled>No available cars on this date (already booked)</option>";
        }

        echo "</select><br><br>

              <label>Select Service Type:</label><br><br>
              <select name='service_type' id='service_type' onchange='updatePrice()'>
                  <option value='Regular'>Regular Service</option>
                  <option value='Urgent'>Urgent Service</option>
              </select><br><br>

              <label>Select Slot:</label><br><br>
              <select name='slot_id' required>";
        if (count($slots) > 0) {
            foreach ($slots as $slot) {
                echo "<option value='{$slot['slot_id']}'>{$slot['slot_time']}</option>";
            }
        } else {
            echo "<option disabled>No slots available</option>";
        }

        echo "</select><br><br>

              <input type='hidden' name='mechanic_id' value='{$mechanic_id}'>
              <input type='hidden' name='date' value='{$date}'>

              <button type='submit' class='btn'>Confirm Appointment</button>

              </form>
            </div>
        </div>

<script>
function updatePrice(){
    let serviceType = document.getElementById('service_type').value;
    let basePrice = {$service_cost};
    let price = basePrice;
    if(serviceType === 'Urgent'){ price = basePrice + 500; }
    document.getElementById('price').innerText = price;
}
</script>
";
    }
}

// POST request: book appointment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['mechanic_id'], $_POST['date'], $_POST['car_id'], $_POST['service_type'], $_POST['slot_id'])) {

        $mechanic_id = $_POST['mechanic_id'];
        $date = $_POST['date'];
        $car_id = $_POST['car_id'];
        $service_type = $_POST['service_type'];
        $slot_id = $_POST['slot_id'];

        // get base mechanic price
        $sql_price = "SELECT payment_per_slot FROM mechanics WHERE mechanic_id=?";
        $stmt_price = $conn->prepare($sql_price);
        $stmt_price->bind_param("i", $mechanic_id);
        $stmt_price->execute();
        $result_price = $stmt_price->get_result();
        $row = $result_price->fetch_assoc();
        $service_cost = $row['payment_per_slot'];

        if ($service_type == "Urgent") {
            $service_cost += 500;
        }

        // check car booking
        $sql_check_car = "SELECT appointment_id
                          FROM appointments
                          WHERE car_id = ? AND appointment_date = ?";
        $stmt_check_car = $conn->prepare($sql_check_car);
        $stmt_check_car->bind_param("is", $car_id, $date);
        $stmt_check_car->execute();
        $result_check_car = $stmt_check_car->get_result();

        if ($result_check_car->num_rows > 0) {
            $error = "❌ This car already has an appointment on this date.";
        } else {
            // check slot
            $sql_check_slot = "SELECT appointment_id
                               FROM appointments
                               WHERE mechanic_id = ?
                               AND appointment_date = ?
                               AND slot_id = ?";
            $stmt_check_slot = $conn->prepare($sql_check_slot);
            $stmt_check_slot->bind_param("isi", $mechanic_id, $date, $slot_id);
            $stmt_check_slot->execute();
            $result_check_slot = $stmt_check_slot->get_result();

            if ($result_check_slot->num_rows > 0) {
                $error = "❌ This slot is already booked.";
            } else {
                $sql_book = "INSERT INTO appointments
                (user_id, car_id, mechanic_id, slot_id, appointment_date, service_type, service_cost)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt_book = $conn->prepare($sql_book);
                $stmt_book->bind_param("iiiissi", $user_id, $car_id, $mechanic_id, $slot_id, $date, $service_type, $service_cost);

                if ($stmt_book->execute()) {
                    $success = "✅ Appointment booked successfully!";
                } else {
                    $error = "❌ Error: " . $stmt_book->error;
                }
            }
        }
    }
}

// Display messages
if (!empty($error)) {
    echo "<div style='color:red;font-weight:bold;margin:20px 0;'>$error</div>";
}
if (!empty($success)) {
    echo "<div style='color:green;font-weight:bold;margin:20px 0;'>$success</div>";
}

// Include view_appointment.php to show appointments
include 'all_appointments.php';
include 'footer.php';
?>