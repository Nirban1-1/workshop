<?php 
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

require 'DBconnect.php';
include 'header2.php';

$user_id = $_SESSION['user']['user_id'];

// Initialize error variable
$error = "";

// Fetch user info
$sql_user = "SELECT full_name, email FROM users WHERE user_id = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if ($result_user->num_rows === 1) {
    $user = $result_user->fetch_assoc();
} else {
    die("User not found.");
}

// Fetch all cars of user
$sql_car = "SELECT car_id, car_license_no, car_engine_no, car_model, car_year, car_color 
            FROM cars WHERE user_id = ?";
$stmt_car = $conn->prepare($sql_car);
$stmt_car->bind_param("i", $user_id);
$stmt_car->execute();
$result_car = $stmt_car->get_result();
$cars = $result_car->fetch_all(MYSQLI_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);

    // Update user info
    $update_user_sql = "UPDATE users SET full_name = ?, email = ? WHERE user_id = ?";
    $stmt_update_user = $conn->prepare($update_user_sql);
    $stmt_update_user->bind_param("ssi", $full_name, $email, $user_id);
    $stmt_update_user->execute();

    // Insert new car if provided
    if (!empty($_POST['car_license_no']) && !empty($_POST['car_engine_no'])) {

        $car_license_no = trim($_POST['car_license_no']);
        $car_engine_no = trim($_POST['car_engine_no']);
        $car_model = trim($_POST['car_model']);
        $car_year = (int)$_POST['car_year'];
        $car_color = trim($_POST['car_color']);

        // Check duplicate license or engine number
        $check_sql = "SELECT car_id FROM cars WHERE car_license_no = ? OR car_engine_no = ?";
        $stmt_check = $conn->prepare($check_sql);
        $stmt_check->bind_param("ss", $car_license_no, $car_engine_no);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            $error = "❌ This car license or engine number already exists.";
        } else {
            $insert_car_sql = "INSERT INTO cars 
                (user_id, car_license_no, car_engine_no, car_model, car_year, car_color) 
                VALUES (?, ?, ?, ?, ?, ?)";
            $stmt_insert_car = $conn->prepare($insert_car_sql);
            $stmt_insert_car->bind_param(
                "isssis",
                $user_id,
                $car_license_no,
                $car_engine_no,
                $car_model,
                $car_year,
                $car_color
            );
            $stmt_insert_car->execute();
        }
    }

    $_SESSION['user']['full_name'] = $full_name;
    $_SESSION['user']['email'] = $email;

    // Only redirect if no error
    if (empty($error)) {
        header("Location: update_profile.php");
        exit();
    }
}

$stmt_user->close();
$stmt_car->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="styles.css">
<title>Update Profile</title>
</head>

<body>

<div class="container">

<h2>Update Profile</h2>

<!-- Display error if any -->
<?php if (!empty($error)): ?>
    <div style="color:red; font-weight:bold; margin-bottom: 10px;">
        <?php echo $error; ?>
    </div>
<?php endif; ?>

<form action="update_profile.php" method="post">

<h3>Client Info</h3>

<div class="form-group">
<label>Full Name</label>
<input type="text" name="full_name"
value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email"
value="<?php echo htmlspecialchars($user['email']); ?>" required>
</div>

<h3>Your Cars</h3>

<?php if(count($cars) > 0): ?>

<table border="1" cellpadding="8" width="100%">
<tr>
<th>License</th>
<th>Model</th>
<th>Year</th>
<th>Color</th>
</tr>

<?php foreach($cars as $c): ?>

<tr>
<td><?php echo htmlspecialchars($c['car_license_no']); ?></td>
<td><?php echo htmlspecialchars($c['car_model']); ?></td>
<td><?php echo htmlspecialchars($c['car_year']); ?></td>
<td><?php echo htmlspecialchars($c['car_color']); ?></td>
</tr>

<?php endforeach; ?>

</table>

<?php else: ?>

<p>No cars added yet.</p>

<?php endif; ?>

<h3>Add New Car</h3>

<div class="form-group">
<label>Car License No</label>
<input type="text" name="car_license_no">
</div>

<div class="form-group">
<label>Car Engine No</label>
<input type="text" name="car_engine_no">
</div>

<div class="form-group">
<label>Car Model</label>
<input type="text" name="car_model">
</div>

<div class="form-group">
<label>Car Year</label>
<input type="number" name="car_year">
</div>

<div class="form-group">
<label>Car Color</label>
<input type="text" name="car_color">
</div>

<button type="submit" class="btn">Save Changes</button>

</form>

</div>

</body>
</html>

<?php include 'footer.php'; ?>