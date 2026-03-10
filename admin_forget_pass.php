<?php
require 'DBconnect.php';

$email = 'admin@email.com';
$new_password = 'admin123';  // Your new password
$hashed = password_hash($new_password, PASSWORD_BCRYPT);

$sql = "UPDATE admins SET password = ? WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $hashed, $email);

if ($stmt->execute()) {
    echo "Password reset successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$conn->close();
?>