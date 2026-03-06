<?php
include 'db_config.php';

header('Content-Type: application/json');

// Get the JSON data from the React frontend
$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    $status = 'Pending';
    $stmt = $conn->prepare("INSERT INTO bookings (name, phone, service_type, vehicle_type, details, price, booking_date, booking_time, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssdsss", 
        $data['name'], 
        $data['phone'], 
        $data['serviceType'], 
        $data['vehicleType'], 
        $data['details'], 
        $data['price'], 
        $data['date'], 
        $data['time'],
        $status
    );

    if ($stmt->execute()) {
        $bookingId = $conn->insert_id;
        echo json_encode([
            "status" => "success", 
            "message" => "Booking saved!",
            "bookingId" => $bookingId
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    $stmt->close();
}
$conn->close();
?>