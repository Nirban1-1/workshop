<?php include 'header.php'; ?>
<div class="form-container">
    <h2>Register</h2>
    <form action="register_action.php" method="POST">
        <div class="form-group">
            <label for="full_name">Full Name:</label>
            <input type="text" name="full_name" id="full_name" placeholder="Enter your full name" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" placeholder="Enter your email" required>
        </div>
        <div class="form-group">
            <label for="car_license_no">Car License No:</label>
            <input type="text" name="car_license_no" id="car_license_no" placeholder="Enter your car license number" required>
        </div>
         <div class="form-group">
            <label for="car_engine_no">Car Engine No:</label>
            <input type="text" name="car_engine_no" id="car_engine_no" placeholder="Enter your car engine number" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" placeholder="Enter your password" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password:</label>
            <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm your password" required>
        </div>
        <button type="submit" class="btn">Register</button>
    </form>
</div>
<?php include 'footer.php'; ?>
