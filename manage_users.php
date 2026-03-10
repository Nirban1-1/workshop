<?php
session_start();
require 'DBconnect.php';

// Redirect to login if admin is not logged in
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$admin = $_SESSION['admin'];

// Fetch all users
$sql = "SELECT * FROM users";
$result = $conn->query($sql);

?>

<?php include 'header3.php'; ?>

<div class="admin-dashboard">
    <h2>Manage Users</h2>
    
    <?php if ($result->num_rows > 0): ?>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Name</th>
                  
                    <th>Email</th>
               
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['user_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                     
                        <td>
                            <!-- Delete Button -->
                            <form method="POST" action="delete_user.php" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this user?')" style="background-color: #ff0000; color: white; padding: 5px 10px; border: none; border-radius: 5px;">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No users found.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

<?php
$conn->close();
?>
