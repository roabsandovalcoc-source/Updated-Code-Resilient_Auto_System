<?php
// window_tinting_api.php

// 1. Clean Output
error_reporting(E_ALL); 
ini_set('display_errors', 0); // Hide HTML errors
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET');

try {
    // 2. Connect
    $conn = new mysqli("localhost", "root", "", "resilient_auto_db");
    if ($conn->connect_error) {
        throw new Exception("Database Connection Failed: " . $conn->connect_error);
    }

    $action = $_GET['action'] ?? '';

    // --- GET PRICE ---
    if ($action === 'get_price') {
        $s = strtoupper($_GET['series'] ?? '');
        $v = strtolower($_GET['vehicle'] ?? '');
        
        // Fetch price dynamically from database
        $stmt = $conn->prepare("SELECT sedan_price, suv_price, van_price FROM tint_prices WHERE series_name = ?");
        $stmt->bind_param("s", $s);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $priceMap = [
                'sedan' => (float)$row['sedan_price'],
                'suv' => (float)$row['suv_price'],
                'van' => (float)$row['van_price']
            ];
            if (isset($priceMap[$v])) {
                echo json_encode(['status' => 'success', 'price' => $priceMap[$v]]);
            } else {
                throw new Exception("Price not found for Vehicle: $v");
            }
        } else {
            throw new Exception("Price not found for Series: $s");
        }
        $stmt->close();
    } 
    // --- BOOK APPOINTMENT ---
    elseif ($action === 'book_appointment') {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        if (!$data) throw new Exception("No data received");

        // Prepare SQL
        $sql = "INSERT INTO bookings (client_name, phone, service_type, vehicle_type, price, booking_date, booking_time) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if (!$stmt) throw new Exception("SQL Error: " . $conn->error);

        // Clean Price (Remove commas)
        $cleanPrice = (float) str_replace(',', '', $data['price']);

        $stmt->bind_param("ssssdss", 
            $data['name'], 
            $data['phone'], 
            $data['series'], 
            $data['vehicle'], 
            $cleanPrice, 
            $data['date'], 
            $data['time']
        );

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Booking Saved!']);
        } else {
            throw new Exception("Save Failed: " . $stmt->error);
        }
        $stmt->close();
    } 
    else {
        throw new Exception("Invalid Action");
    }

} catch (Exception $e) {
    // Return ANY error as JSON so the frontend can read it
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

if (isset($conn)) $conn->close();
?>