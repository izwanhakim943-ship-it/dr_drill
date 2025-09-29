<?php include 'db.php'; session_start(); if (!isset($_SESSION['admin_logged_in'])) { header("Location: admin.php"); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1>Admin Dashboard</h1></header>
    <?php
    $rto_status = $conn->query("SELECT * FROM rto_timer WHERE id=1")->fetch_assoc();
    $is_rto_active = $rto_status['start_time'] && !$rto_status['end_time'];
    $message = '';
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['action'])) {
            if ($_POST['action'] == 'Start RTO' && !$is_rto_active) {
                $stmt = $conn->prepare("UPDATE rto_timer SET start_time=NOW(), end_time=NULL, section5_time=NULL, target_duration=10800 WHERE id=1");
                $stmt->execute();
                $message = "<p class='success'>RTO Started! Redirecting to dashboard...</p>";
                echo "<script>setTimeout(function(){ window.location.href = 'dashboard.php'; }, 2000);</script>";
            } elseif ($_POST['action'] == 'Stop RTO' && $is_rto_active) {
                $stmt = $conn->prepare("UPDATE rto_timer SET end_time=NOW(), section5_time=NOW() WHERE id=1");
                $stmt->execute();
                $message = "<p class='success'>RTO Stopped! Redirecting to dashboard...</p>";
                echo "<script>setTimeout(function(){ window.location.href = 'dashboard.php'; }, 2000);</script>";
            }
        } elseif (isset($_POST['delete_user'])) {
            $user_id = $_POST['delete_user'];
            $stmt = $conn->prepare("DELETE FROM responses WHERE user_id=?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $message = "<p class='success'>User Deleted!</p>";
        }
    }
    echo $message;
    ?>
    <section>
        <h2>RTO Control</h2>
        <form method="POST">
            <?php if (!$is_rto_active) { ?>
                <input type="submit" name="action" value="Start RTO" class="button">
            <?php } else { ?>
                <input type="submit" name="action" value="Stop RTO" class="button">
            <?php } ?>
        </form>
    </section>
    <section>
        <h2>Manage Users</h2>
        <table class="status-table">
            <thead><tr><th>ID</th><th>Name</th><th>Branch</th><th>Action</th></tr></thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM users");
                while ($row = $result->fetch_assoc()) {
                    echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['branch']}</td><td><form method='POST'><input type='hidden' name='delete_user' value='{$row['id']}'><input type='submit' value='Delete' class='button delete' onclick='return confirm(\"Delete user?\")'></form></td></tr>";
                }
                ?>
            </tbody>
        </table>
    </section>
    <a href="dashboard.php" class="button">Main Dashboard</a> <a href="?logout" class="button">Logout</a>
    <?php if (isset($_GET['logout'])) { session_destroy(); header("Location: admin.php"); } ?>
</body>
</html>