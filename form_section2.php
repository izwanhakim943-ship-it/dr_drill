<?php include 'db.php'; $user_id = $_GET['user_id']; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Section 2</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1>Section 2: Verify Pre-Downtime</h1></header>
    <form action="submit_response.php" method="POST" class="form-container">
        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
        <input type="hidden" name="section" value="2">
        <!-- Fields as before -->
        <input type="submit" value="Submit" class="button">
    </form>
</body>
</html>