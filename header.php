<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP and mySQL Project</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <header>
        <div class="logo-container">
            <img src="assets/images/carlogo.png" alt="Hotel Logo" class="logo" style="border:1px solid; border-radius: 10px;">
        </div>
        <h1 style="color: Black; font-family:'Courier New', Courier, monospace">The Workshop</h1>
    
        <div class="auth" style="position: absolute; right:0;">
            <a href="index.php" class="nav-btn">Login</a>
            <a href="register.php" class="nav-btn">Register</a>
        </div>
    
    </header>

    <nav>
        <a href="homepage.php" class="nav-btn">Home</a>
        <a href="index.php" class="nav-btn">Booking</a>      
        <a href="admin_login.php" class="nav-btn">Admin</a>
    </nav>
</body>
</html>

<!--INSERT INTO admins (name, email, password) 
VALUES ('Admin', 'admin@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -->
