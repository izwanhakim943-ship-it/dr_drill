<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $branch = $_POST['branch'];
    $role = $_POST['role'];
    $phone = $_POST['phone'];
    $ready = $_POST['ready'];

    // Insert user with prepared statement
    $stmt = $conn->prepare("INSERT INTO users (name, branch, role, phone) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $branch, $role, $phone);
    if ($stmt->execute()) {
        $user_id = $conn->insert_id;

        // Initialize responses for all sections
        $sections = ['1', '2', '3.1', '3.2', '3.3', '3.4', '3.5', '3.6', '3.7', '3.8', '3.9', '3.10', '3.11', '4'];
        $stmt2 = $conn->prepare("INSERT INTO responses (user_id, section, data, status) VALUES (?, ?, '{}', 'Pending')");
        foreach ($sections as $sec) {
            $stmt2->bind_param("is", $user_id, $sec);
            $stmt2->execute();
        }

        // Update Section 1 response
        $data = json_encode(['ready' => $ready]);
        $status = 'Completed';
        $stmt3 = $conn->prepare("UPDATE responses SET data=?, status=?, timestamp=NOW() WHERE user_id=? AND section='1'");
        $stmt3->bind_param("ssi", $data, $status, $user_id);
        $stmt3->execute();

        echo "<p class='success'>Submitted! Your ID: $user_id. <a href='user_dashboard.php?user_id=$user_id' class='button'>Go to Your Dashboard</a> | <a href='dashboard.php' class='button'>Main Dashboard</a></p>";
    } else {
        echo "<p class='error'>Error: " . $conn->error . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Section 1: Registration & Pre-Downtime</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1>Full-scale DR Simulation Drill 2024 - Section 1</h1></header>
    <form method="POST" class="form-container">
        <label>Name:*</label><input type="text" name="name" required>
        <label>Branch / KSIT:*</label>
        <select name="branch" required>
            <option>PID JKR</option>
            <option>JPKN Wilayah Pedalaman Bawah (Beaufort)</option>
            <option>JPKN Wilayah Pedalaman Atas (Keningau)</option>
            <option>JPKN Wilayah Pantai Barat Utara (Kota Marudu)</option>
            <option>JPKN Wilayah Sandakan</option>
            <option>JPKN Wilayah Tawau</option>
            <option>JPKN Wilayah Bandaraya</option>
        </select>
        <label>Roles / Responsibilities:*</label><input type="text" name="role" required>
        <label>Handphone Number:*</label><input type="text" name="phone" required>
        <label>1.1 Notebook / workstation/ internet connection ready?*</label>
        <select name="ready" required><option>Yes</option><option>No</option></select>
        <input type="submit" value="Submit Section 1" class="button">
    </form>
</body>
</html>