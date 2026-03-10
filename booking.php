<?php include 'header2.php'; ?>

<div class="booking-container">
    <h2>Book Your Appointment</h2>

    <form action="available_booking.php" method="GET">
        <div class="form-group">
            <label for="date">Select a date:</label>
            <input type="date" name="date" id="date" required>
        </div>
        
        <button type="submit" class="btn">Check Availability</button>
    </form>
</div>

<?php include 'footer.php'; ?>
