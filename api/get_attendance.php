<?php
include 'db_config.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$date = $_GET['date'] ?? date('Y-m-d');

// First get all employees
$empSql = "SELECT id, name, role, daily_rate FROM employees";
$empResult = $conn->query($empSql);
$employees = [];
while ($row = $empResult->fetch_assoc()) {
    $employees[$row['id']] = $row;
}

// Get attendance records for the date
$attSql = "SELECT * FROM attendance WHERE date = ?";
$stmt = $conn->prepare($attSql);
$stmt->bind_param("s", $date);
$stmt->execute();
$attResult = $stmt->get_result();
$attendanceMap = [];
while ($row = $attResult->fetch_assoc()) {
    $attendanceMap[$row['emp_id']] = $row;
}

// Build response with all employees
$data = [];
foreach ($employees as $empId => $emp) {
    $att = isset($attendanceMap[$empId]) ? $attendanceMap[$empId] : null;
    $data[] = [
        'id' => $att ? $att['id'] : "{$empId}-{$date}",
        'empId' => (int)$empId,
        'empName' => $emp['name'],
        'empRole' => $emp['role'],
        'dailyRate' => (float)$emp['daily_rate'],
        'date' => $date,
        'checkIn' => $att ? $att['check_in'] : '--',
        'checkOut' => $att ? $att['check_out'] : '--',
        'status' => $att ? $att['status'] : 'Absent',
        'hoursWorked' => $att ? (int)$att['hours_worked'] : 0,
        'notes' => $att ? $att['notes'] : ''
    ];
}
echo json_encode($data);
?>