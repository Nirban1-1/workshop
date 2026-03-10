<?php include 'header.php'; ?>
<div class="form-container">
    <h2>Admin Login</h2>
    <form action="admin_login_action.php" method="POST">
        <div class="form-group">
            <label for="email">Admin Email:</label>
            <input type="email" name="email" id="email" placeholder="Enter your email" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" placeholder="Enter your password" required>
        </div>
        <button type="submit" class="btn">Login</button>
    </form>
</div>
<?php include 'footer.php'; ?>
