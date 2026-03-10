<?php
require 'DBconnect.php';
include 'header2.php';

$result = $conn->query("SELECT * FROM mechanics");

echo "<div class='container'>";
echo "<h2>Mechanic Shift Control</h2>";

echo "<form method='POST' action='save_shift.php'>";

echo "<div class='form-group'>
<label>Select Date</label>
<input type='date' name='shift_date' required>
</div>";

echo "<table class='profile-details'>";
echo "<tr>
<th>Mechanic</th>
<th>Max Slots</th>
<th>Status</th>
</tr>";

while($row = $result->fetch_assoc()){

echo "<tr>

<td>{$row['mechanic_name']}
<input type='hidden' name='mechanic_id[]' value='{$row['mechanic_id']}'>
</td>

<td>
<input type='number' name='max_slots[]' value='{$row['max_daily_slots']}' min='0'>
</td>

<td>
<select name='status[]'>
<option value='available'>Available</option>
<option value='off'>Off Day</option>
</select>
</td>

</tr>";

}

echo "</table>";

echo "<button type='submit' class='btn'>Save Shift</button>";

echo "</form>";
echo "</div>";

include 'footer.php';
?>