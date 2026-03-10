<?php include 'header.php'; ?>
<div class="form-container">
    <h2>Login</h2>
    <p>Access your account by logging in below:</p>
    <form action="login.php" method="POST" class="form-container">
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>
    </div>
    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>
    </div>
    <div class="form-group">
        <button type="submit" class="btn">Log In</button>
    </div>
</form>

</div>
<?php include 'footer.php'; ?>
