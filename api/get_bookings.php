<?php
include 'db_config.php';

header('Content-Type: application/json');

$result = $conn->query("SELECT * FROM bookings WHERE is_deleted = 0 ORDER BY booking_date ASC, booking_time ASC");

$bookings = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $bookings[] = [
            'id' => (int)$row['id'],
            'name' => $row['name'],
            'phone' => $row['phone'],
            'serviceType' => $row['service_type'],
            'vehicleType' => $row['vehicle_type'],
            'details' => $row['details'],
            'price' => (float)$row['price'],
            'date' => $row['booking_date'],
            'time' => $row['booking_time'],
            'status' => $row['status'] ?? 'Pending'
        ];
    }
}

echo json_encode($bookings);
$conn->close();
?>
