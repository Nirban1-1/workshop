<?php
session_start(); // Must be the first line before any HTML output
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$user = $_SESSION['user']; // Fetch user details from the session

include 'header2.php'; // Includes the common header
?>



<div class="dashboard-container">
    <h2>Hello, <?php echo htmlspecialchars($user['full_name']); ?>! Welcome to our workshop.</h2>
    <p style="padding-left: 20px; padding-right: 20px; font-weight: normal; font-family: Courier, monospace; text-align: justify;">
            Emergency Car Repair Services: We understand that car troubles can happen at any time. 
            Our workshop offers 24/7 emergency repair services to get you back on the road quickly and safely. 
            Whether it's a flat tire, engine failure, or any other issue, 
            our skilled technicians are ready to assist you whenever you need us.
        </p>
    <!-- Feature Image Section -->
     <section class="call-to-action">
        <h3>Book Your Service Today</h3>
        <a href="booking.php" class="btn">Book Now</a>
    </section>

    <section class="image-gallery">
    <h3>Discover Our Workshop</h3>
    <div class="gallery-row">
        <div class="gallery-item">
            <img src="assets/images/workshop-1.jpg" alt="Workshop View">
        </div>
        <div class="gallery-item">
            <img src="assets/images/workshop-2.jpg" alt="Workshop">
        </div>
        <div class="gallery-item">
            <img src="assets/images/workshop-3.jpg" alt="Workshop Tools">
        </div>
    </div>
    </section>


    <section class="mechanics-types">
        <h3>Our Senior Mechanics</h3>

        <div class="mechanic-grid">
            
            <div class="mechanic">
                <img src="assets/images/man-1.jpg" alt="Senior Mechanic">
                <h4>Senior Mechanic</h4>
                <p>Experienced and skilled in all types of vehicle repairs.</p>
            </div>
            <div class="mechanic">
                <img src="assets/images/man-2.jpg" alt="Senior Mechanic">
                <h4>Senior Mechanic</h4>
                <p>Enthusiastic and eager to learn, providing reliable service.</p>
            </div>
            <div class="mechanic">
                <img src="assets/images/man-3.jpg" alt="Senior Mechanic">
                <h4>Senior Mechanic</h4>
                <p>Proficient in routine maintenance and standard repairs.</p>
            </div>
            <div class="mechanic">
                <img src="assets/images/man-4.jpg" alt="Senior Mechanic">
                <h4>Senior Mechanic</h4>
                <p>Proficient in routine maintenance and standard repairs.</p>
            </div>
            <div class="mechanic">
                <img src="assets/images/man-5.jpg" alt="Senior Mechanic">
                <h4>Senior Mechanic</h4>
                <p>Proficient in routine maintenance and standard repairs.</p>
            </div>
        </div>
    </section>

    <section class="features">
        <h3>Workshop Features</h3>
        <ul>
            <li>State-of-the-art Equipment</li>
            <li>Skilled Mechanics</li>
            <li>Quality Parts</li>
            <li>Free Wi-Fi</li>
            <li>Event Spaces</li>
        </ul>
    </section>

    
</div>

<?php include 'footer.php'; // Includes the common footer ?>
