<?php
include 'db_config.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    $empId = $data['empId'];
    $date = $data['date'];
    $checkIn = $data['checkIn'] ?? '--';
    $checkOut = $data['checkOut'] ?? '--';
    $status = $data['status'] ?? 'Absent';
    $hoursWorked = $data['hoursWorked'] ?? 0;
    $notes = $data['notes'] ?? '';
    
    // Check if record exists for this employee + date
    $check = $conn->prepare("SELECT id FROM attendance WHERE emp_id = ? AND date = ?");
    $check->bind_param("is", $empId, $date);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // UPDATE existing record
        $stmt = $conn->prepare("UPDATE attendance SET check_in=?, check_out=?, status=?, hours_worked=?, notes=? WHERE emp_id=? AND date=?");
        $stmt->bind_param("sssisss", $checkIn, $checkOut, $status, $hoursWorked, $notes, $empId, $date);
    } else {
        // INSERT new record
        $stmt = $conn->prepare("INSERT INTO attendance (emp_id, date, check_in, check_out, status, hours_worked, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssss", $empId, $date, $checkIn, $checkOut, $status, $hoursWorked, $notes);
    }
    
    if($stmt->execute()) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "No data received"]);
}
?>