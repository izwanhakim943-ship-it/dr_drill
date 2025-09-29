<?php
include 'db.php';
$user_id = $_GET['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Section 4: DRC Sandakan Deactivated</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1>Section 4: DRC Sandakan Deactivated</h1></header>
    <form action="submit_response.php" method="POST" class="form-container">
        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
        <input type="hidden" name="section" value="4">
        <label>Deactivation Confirmed?</label>
        <select name="deactivated" required>
            <option>Yes</option>
            <option>No</option>
        </select>
        <input type="submit" value="Submit" class="button">
    </form>
</body>
</html>