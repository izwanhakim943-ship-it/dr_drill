<?php
include 'db.php';
$user_id = $_GET['user_id'];
$stmt = $conn->prepare("SELECT name, branch FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>User Dashboard: <?php echo $user['name']; ?></title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body onload="updateUserProgress(<?php echo $user_id; ?>)">
    <header><h1>User: <?php echo $user['name']; ?> (<?php echo $user['branch']; ?>)</h1></header>
    <section class="form-links">
        <h2>Submit Forms</h2>
        <ul>
            <li><a href="form_section2.php?user_id=<?php echo $user_id; ?>" class="button">Section 2</a></li>
            <li><a href="form_section3.php?user_id=<?php echo $user_id; ?>&sec=3.1" class="button">Section 3.1</a></li>
            <li><a href="form_section3.php?user_id=<?php echo $user_id; ?>&sec=3.2" class="button">Section 3.2</a></li>
            <li><a href="form_section3.php?user_id=<?php echo $user_id; ?>&sec=3.3" class="button">Section 3.3</a></li>
            <li><a href="form_section3.php?user_id=<?php echo $user_id; ?>&sec=3.4" class="button">Section 3.4</a></li>
            <li><a href="form_section3.php?user_id=<?php echo $user_id; ?>&sec=3.5" class="button">Section 3.5</a></li>
            <li><a href="form_section3.php?user_id=<?php echo $user_id; ?>&sec=3.6" class="button">Section 3.6</a></li>
            <li><a href="form_section3.php?user_id=<?php echo $user_id; ?>&sec=3.7" class="button">Section 3.7</a></li>
            <li><a href="form_section3.php?user_id=<?php echo $user_id; ?>&sec=3.8" class="button">Section 3.8</a></li>
            <li><a href="form_section3.php?user_id=<?php echo $user_id; ?>&sec=3.9" class="button">Section 3.9</a></li>
            <li><a href="form_section3.php?user_id=<?php echo $user_id; ?>&sec=3.10" class="button">Section 3.10</a></li>
            <li><a href="form_section3.php?user_id=<?php echo $user_id; ?>&sec=3.11" class="button">Section 3.11</a></li>
            <li><a href="form_section4.php?user_id=<?php echo $user_id; ?>" class="button">Section 4</a></li>
        </ul>
    </section>
    <section>
        <h2>Your Progress</h2>
        <div id="user-progress" class="progress-bar">Loading...</div>
    </section>
    <a href="dashboard.php" class="button">Main Dashboard</a>
</body>
</html>