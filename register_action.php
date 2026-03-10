<?php
require 'DBconnect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect form data
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $car_license_no = $_POST['car_license_no'];
    $car_engine_no = $_POST['car_engine_no'];

    // Validate password match
    if ($password !== $confirm_password) {
        die("Passwords do not match. <a href='register.php'>Try again</a>");
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Check if email already exists
    $sql_check = "SELECT * FROM users WHERE email = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        die("Email already registered. <a href='register.php'>Try again</a>");
    }

    // Insert new user
    $sql_insert_user = "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)";
    $stmt_user = $conn->prepare($sql_insert_user);
    $stmt_user->bind_param("sss", $full_name, $email, $hashed_password);

    if ($stmt_user->execute()) {
        // Get the new user_id
        $user_id = $stmt_user->insert_id;

        // Insert car info
        $sql_insert_car = "INSERT INTO cars (user_id, car_license_no, car_engine_no) VALUES (?, ?, ?)";
        $stmt_car = $conn->prepare($sql_insert_car);
        $stmt_car->bind_param("iss", $user_id, $car_license_no, $car_engine_no);
        if ($stmt_car->execute()) {
            echo "Registration successful! <a href='index.php'>Login here</a>";
        } else {
            echo "User registered but failed to save car info: " . $stmt_car->error;
        }

        $stmt_car->close();
    } else {
        echo "Error registering user: " . $stmt_user->error;
    }

    $stmt_user->close();
}

$conn->close();
?>