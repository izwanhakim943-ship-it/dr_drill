<?php
include 'db.php';
$user_id = $_GET['user_id'];
$section = $_GET['sec'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Section <?php echo $section; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1>Section <?php echo $section; ?>: Application Test</h1></header>
    <form action="submit_response.php" method="POST" class="form-container">
        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
        <input type="hidden" name="section" value="<?php echo $section; ?>">
        <label>Application Accessible?</label>
        <select name="accessible" required>
            <option>Yes</option>
            <option>No</option>
        </select>
        <input type="submit" value="Submit" class="button">
    </form>
</body>
</html>