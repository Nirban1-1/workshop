<?php
session_start();
require 'DBconnect.php';

// Redirect if not logged in as admin
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$admin = $_SESSION['admin'];
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $mechanic_name = $_POST['mechanic_name'];
    $phone = $_POST['phone'];
    $max_daily_slots = $_POST['max_daily_slots'];
    $payment_per_slot = $_POST['payment_per_slot'];
    $daily_slot_salary = $_POST['daily_slot_salary'];

    $image_path = '';

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $target_dir = "uploads/mechanics/";

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $target_file = $target_dir . time() . "_" . basename($_FILES['image']['name']);
        $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $allowed_types = ['jpg','jpeg','png','gif'];

        if (in_array($image_file_type, $allowed_types)) {

            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image_path = $target_file;
            } else {
                $message = "Error uploading image.";
            }

        } else {
            $message = "Only JPG, JPEG, PNG, GIF files allowed.";
        }
    }

    // Insert mechanic
    if ($message == '') {

        $sql = "INSERT INTO mechanics 
        (mechanic_name, phone, mechanic_image, max_daily_slots, payment_per_slot, daily_slot_salary)
        VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssidd", 
            $mechanic_name,
            $phone,
            $image_path,
            $max_daily_slots,
            $payment_per_slot,
            $daily_slot_salary
        );

        if ($stmt->execute()) {
            $message = "Mechanic added successfully!";
        } else {
            $message = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

$conn->close();
?>

<?php include 'header3.php'; ?>

<div class="form-container">

<h2>Add New Mechanic</h2>
<p>Admins can add mechanics to the system.</p>

<?php if ($message): ?>
<div class="alert"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<form action="" method="POST" enctype="multipart/form-data">

<div class="form-group">
<label>Mechanic Name</label>
<input type="text" name="mechanic_name" required>
</div>

<div class="form-group">
<label>Phone</label>
<input type="text" name="phone">
</div>

<div class="form-group">
<label>Max Daily Slots</label>
<input type="number" name="max_daily_slots" value="4">
</div>

<div class="form-group">
<label>Payment Per Slot</label>
<input type="number" name="payment_per_slot" value="500">
</div>

<div class="form-group">
<label>Daily Slot Salary</label>
<input type="number" name="daily_slot_salary" value="200">
</div>

<div class="form-group">
<label>Mechanic Image</label>
<input type="file" name="image" accept="image/*">
</div>

<button type="submit" class="btn">Add Mechanic</button>

</form>

</div>

<?php include 'footer.php'; ?>