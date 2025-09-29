<!DOCTYPE html>
<html lang="en">
<head>
    <title>DR Drill 2024 Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body onload="updateDashboard()">
    <header>
        <h1>DR DRILL 2024 STATUS UPDATE</h1>
        <p>Note: Updated by Team leader only!! (e.g., KSIT JKR-Malcolm, ...)</p>
    </header>
    <div id="rto-timer" class="timer-container">
        <div id="rto-display">RTO Elapsed: Loading... | Remaining: Loading... | Section 5 Time: Loading...</div>
        <div id="rto-progress" class="progress-bar"></div>
    </div>
    <p id="debug-section5" class="debug">Section 5 Time (Raw): Loading...</p>
    <div style="overflow-x: auto;">
        <table id="dashboard-table" class="status-table">
            <thead>
                <tr>
                    <th>Branch</th> <!-- Left column header -->
                    <!-- Sections will be dynamically added as headers by script.js -->
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
    <div id="progress-bars" class="progress-section"></div>
    <div id="testers-progress" class="progress-section">
        <h2>Tester Progress (Individual)</h2>
        <table class="status-table">
            <thead><tr><th>Name</th><th>Branch</th><th>Progress</th></tr></thead>
            <tbody id="testers-tbody"></tbody>
        </table>
    </div>
    <nav>
        <a href="register.php" class="button">Register/Section 1</a>
        <a href="admin.php" class="button">Admin Login</a>
    </nav>
</body>
</html>