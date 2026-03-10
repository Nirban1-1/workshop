<?php
session_start();
require 'DBconnect.php';

// Redirect to login if admin is not logged in
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Check if user_id is passed
if (isset($_POST['user_id'])) {
    $user_id = $_POST['user_id'];

    // Validate the user_id to prevent SQL injection
    if (is_numeric($user_id)) {
        // Delete the user
        $sql = "DELETE FROM users WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);

        if ($stmt->execute()) {
            // Redirect to the users page after deletion
            header("Location: manage_users.php?msg=User deleted successfully");
            exit();
        } else {
            // Error deleting user
            echo "Error deleting user: " . $conn->error;
        }

        $stmt->close();
    } else {
        echo "Invalid user ID.";
    }
} else {
    echo "User ID is missing.";
}

$conn->close();
?>
