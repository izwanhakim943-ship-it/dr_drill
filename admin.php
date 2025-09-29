<?php include 'db.php'; session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1>Admin Login</h1></header>
    <form method="POST" class="form-container">
        <input type="password" name="password" placeholder="Admin Password" required>
        <input type="submit" value="Login" class="button">
    </form>
<?php
$admin_pass = 'admin123';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['password'] == $admin_pass) {
    $_SESSION['admin_logged_in'] = true;
    header("Location: admin_dashboard.php");
    exit;
} else if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "<p class='error'>Invalid Password</p>";
}
?>
</body>
</html>