<?php
include 'db.php';

// Set time zone to match Malaysia (Asia/Kuala_Lumpur)
date_default_timezone_set('Asia/Kuala_Lumpur');

// Auto-stop RTO if >3 hours
$rto = $conn->query("SELECT * FROM rto_timer WHERE id=1")->fetch_assoc();
if ($rto['start_time'] && !$rto['end_time']) {
    $start_time = strtotime($rto['start_time']);
    $current_time = time();
    $elapsed = $current_time - $start_time;
    if ($elapsed > $rto['target_duration']) {
        $conn->query("UPDATE rto_timer SET end_time=NOW(), section5_time=NOW() WHERE id=1");
        $rto = $conn->query("SELECT * FROM rto_timer WHERE id=1")->fetch_assoc(); // Refresh
    }
    $rto['start_timestamp'] = $start_time * 1000; // Milliseconds for JS
    $rto['target_duration_ms'] = $rto['target_duration'] * 1000;
} else {
    $rto['start_timestamp'] = 0;
    $rto['target_duration_ms'] = 10800 * 1000;
    $rto['section5_time'] = null;
}
$rto['section5_time'] = $rto['section5_time'] ? date('Y-m-d H:i:s', strtotime($rto['section5_time'])) : null;

// Branches
$branches = [
    'PID JKR',
    'JPKN Wilayah Pedalaman Bawah (Beaufort)',
    'JPKN Wilayah Pedalaman Atas (Keningau)',
    'JPKN Wilayah Pantai Barat Utara (Kota Marudu)',
    'JPKN Wilayah Sandakan',
    'JPKN Wilayah Tawau',
    'JPKN Wilayah Bandaraya'
];

// Data per branch
$data = [];
foreach ($branches as $branch) {
    $section_status = [];
    $sections = ['1', '2', '3.1', '3.2', '3.3', '3.4', '3.5', '3.6', '3.7', '3.8', '3.9', '3.10', '3.11', '4'];
    foreach ($sections as $sec) {
        $result = $conn->query("SELECT status, timestamp FROM responses r JOIN users u ON r.user_id = u.id WHERE u.branch='$branch' AND r.section='$sec' AND r.status='Completed' LIMIT 1");
        if ($row = $result->fetch_assoc()) {
            $section_status[$sec] = [
                'status' => $row['status'],
                'timestamp' => $row['timestamp'] ? date('Y-m-d H:i:s', strtotime($row['timestamp'])) : null
            ];
        } else {
            $section_status[$sec] = ['status' => 'Pending', 'timestamp' => null];
        }
    }
    $data[$branch] = $section_status;
    $completed = count(array_filter($section_status, fn($s) => $s['status'] == 'Completed'));
    $data[$branch]['progress'] = round(($completed / count($sections)) * 100);
}

// Testers progress (up to 10)
$testers = [];
$result = $conn->query("SELECT u.id, u.name, u.branch, COUNT(CASE WHEN r.status='Completed' THEN 1 END) as completed FROM users u LEFT JOIN responses r ON u.id = r.user_id GROUP BY u.id ORDER BY u.timestamp DESC LIMIT 10");
$total_sections = 14;
while ($row = $result->fetch_assoc()) {
    $progress = round(($row['completed'] / $total_sections) * 100);
    $testers[] = ['id' => $row['id'], 'name' => $row['name'], 'branch' => $row['branch'], 'progress' => $progress];
}

echo json_encode(['branches' => $branches, 'data' => $data, 'rto' => $rto, 'testers' => $testers]);
?>