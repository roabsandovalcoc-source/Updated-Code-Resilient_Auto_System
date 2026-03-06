<?php
// api/handler.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');

include 'db.php';

// === AUTO-CREATE PAYROLL TABLE IF NOT EXISTS ===
$conn->query("CREATE TABLE IF NOT EXISTS payroll (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    daily_rate DECIMAL(10, 2) NOT NULL DEFAULT 500.00,
    days_worked INT NOT NULL DEFAULT 0,
    period_start DATE NOT NULL,
    period_end DATE NOT NULL,
    period_type ENUM('first', 'second') NOT NULL DEFAULT 'first',
    base_pay DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    bonuses DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    total_salary DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_emp_period (employee_id, period_start, period_end),
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
)");

// === AUTO-CREATE REPORTS_MONTHLY TABLE IF NOT EXISTS ===
$conn->query("CREATE TABLE IF NOT EXISTS reports_monthly (
    id INT AUTO_INCREMENT PRIMARY KEY,
    month INT NOT NULL,
    year INT NOT NULL,
    tint_jobs INT NOT NULL DEFAULT 0,
    upholstery_jobs INT NOT NULL DEFAULT 0,
    total_jobs INT NOT NULL DEFAULT 0,
    tint_revenue DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    upholstery_revenue DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    total_revenue DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_month_year (month, year)
)");

$action = $_GET['action'] ?? '';

// --- 1. BOOKING ENDPOINTS ---

if ($action === 'get_bookings') {
    // Fetch active bookings - ordered by nearest date/time first (priority scheduling)
    $sql = "SELECT * FROM bookings WHERE is_deleted = 0 ORDER BY booking_date ASC, booking_time ASC";
    $result = $conn->query($sql);
    $data = [];
    while ($row = $result->fetch_assoc()) {
        // Map database columns to React state keys
        $data[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'phone' => $row['phone'],
            'serviceType' => $row['service_type'],
            'vehicleType' => $row['vehicle_type'],
            'price' => (float)$row['price'],
            'details' => $row['details'],
            'date' => $row['booking_date'],
            'time' => $row['booking_time'],
            'status' => $row['status']
        ];
    }
    echo json_encode($data);
}

elseif ($action === 'get_deleted_bookings') {
    $sql = "SELECT * FROM bookings WHERE is_deleted = 1 ORDER BY created_at DESC";
    $result = $conn->query($sql);
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'serviceType' => $row['service_type'],
            'vehicleType' => $row['vehicle_type'],
            'price' => (float)$row['price'],
            'date' => $row['booking_date'],
            'deletedDate' => $row['created_at'] // Using created_at as timestamp for demo
        ];
    }
    echo json_encode($data);
}

elseif ($action === 'save_booking') {
    $input = json_decode(file_get_contents('php://input'), true);
    $stmt = $conn->prepare("INSERT INTO bookings (name, phone, service_type, vehicle_type, details, price, booking_date, booking_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssdss", $input['name'], $input['phone'], $input['serviceType'], $input['vehicleType'], $input['details'], $input['price'], $input['date'], $input['time']);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'bookingId' => $stmt->insert_id]);
    } else {
        echo json_encode(['status' => 'error', 'message' => $stmt->error]);
    }
}

elseif ($action === 'update_booking_status') {
    $input = json_decode(file_get_contents('php://input'), true);
    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $input['status'], $input['id']);
    $stmt->execute();
    echo json_encode(['status' => 'success']);
}

elseif ($action === 'delete_booking') { // Soft Delete
    $input = json_decode(file_get_contents('php://input'), true);
    $stmt = $conn->prepare("UPDATE bookings SET is_deleted = 1 WHERE id = ?");
    $stmt->bind_param("i", $input['id']);
    $stmt->execute();
    echo json_encode(['status' => 'success']);
}

// --- 2. EMPLOYEE ENDPOINTS ---

elseif ($action === 'get_employees') {
    $sql = "SELECT e.*, 
            (SELECT COALESCE(SUM(sale_amount), 0) FROM performance_sales WHERE employee_id = e.id) as total_sales 
            FROM employees e";
    $result = $conn->query($sql);
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'id' => (int)$row['id'],
            'name' => $row['name'],
            'role' => $row['role'],
            'dailyRate' => (float)$row['daily_rate'],
            'quota' => (float)$row['quota'],
            'sales' => (float)($row['total_sales'] ?? 0),
            'status' => $row['status'] ?? 'Active',
            'checkIn' => $row['check_in'] ?? null
        ];
    }
    echo json_encode($data);
}

elseif ($action === 'add_employee') {
    $input = json_decode(file_get_contents('php://input'), true);
    $stmt = $conn->prepare("INSERT INTO employees (name, role, daily_rate) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $input['name'], $input['role'], $input['dailyRate']);
    $stmt->execute();
    echo json_encode(['status' => 'success']);
}

elseif ($action === 'add_sale') {
    $input = json_decode(file_get_contents('php://input'), true);
    // Get employee name for performance_sales
    $nameStmt = $conn->prepare("SELECT name FROM employees WHERE id = ?");
    $nameStmt->bind_param("i", $input['id']);
    $nameStmt->execute();
    $empName = $nameStmt->get_result()->fetch_assoc()['name'] ?? 'Unknown';

    $saleDate = date('Y-m-d');
    $stmt = $conn->prepare("INSERT INTO performance_sales (employee_id, employee_name, month_id, sale_amount, sale_date) VALUES (?, ?, 1, ?, ?)");
    $stmt->bind_param("isds", $input['id'], $empName, $input['amount'], $saleDate);
    $stmt->execute();
    echo json_encode(['status' => 'success']);
}

elseif ($action === 'update_quota') {
    $input = json_decode(file_get_contents('php://input'), true);
    $empId = (int)$input['id'];
    $newQuota = (float)$input['quota'];

    // 1. Update the employee's base quota in the employees table
    $stmt = $conn->prepare("UPDATE employees SET quota = ? WHERE id = ?");
    $stmt->bind_param("di", $newQuota, $empId);
    $stmt->execute();

    // 2. Update performance_targets for the current active month (if exists)
    $activeMonth = $conn->query("SELECT id FROM performance_months WHERE is_active = 1 LIMIT 1")->fetch_assoc();
    if ($activeMonth) {
        $monthId = (int)$activeMonth['id'];
        $checkTarget = $conn->prepare("SELECT id FROM performance_targets WHERE employee_id = ? AND month_id = ?");
        $checkTarget->bind_param("ii", $empId, $monthId);
        $checkTarget->execute();
        $existing = $checkTarget->get_result()->fetch_assoc();

        if ($existing) {
            $updateTarget = $conn->prepare("UPDATE performance_targets SET target_amount = ? WHERE employee_id = ? AND month_id = ?");
            $updateTarget->bind_param("dii", $newQuota, $empId, $monthId);
            $updateTarget->execute();
        } else {
            // Get employee name for insert
            $nameStmt = $conn->prepare("SELECT name FROM employees WHERE id = ?");
            $nameStmt->bind_param("i", $empId);
            $nameStmt->execute();
            $empName = $nameStmt->get_result()->fetch_assoc()['name'] ?? 'Unknown';
            $insertTarget = $conn->prepare("INSERT INTO performance_targets (employee_id, employee_name, month_id, target_amount, bonus_amount) VALUES (?, ?, ?, ?, 2000)");
            $insertTarget->bind_param("isid", $empId, $empName, $monthId, $newQuota);
            $insertTarget->execute();
        }
    }

    // 3. Recalculate payroll bonus for current period (quota change affects bonus eligibility)
    // Get total sales for this employee
    $salesStmt = $conn->prepare("SELECT COALESCE(SUM(sale_amount), 0) as total_sales FROM performance_sales WHERE employee_id = ?");
    $salesStmt->bind_param("i", $empId);
    $salesStmt->execute();
    $totalSales = (float)$salesStmt->get_result()->fetch_assoc()['total_sales'];

    $INCENTIVE_BONUS = 2000;
    $newBonus = ($totalSales >= $newQuota && $newQuota > 0) ? $INCENTIVE_BONUS : 0;

    // Update all payroll records for this employee where bonus may have changed
    $payrollRecords = $conn->prepare("SELECT id, base_pay FROM payroll WHERE employee_id = ?");
    $payrollRecords->bind_param("i", $empId);
    $payrollRecords->execute();
    $payrollResult = $payrollRecords->get_result();
    while ($pr = $payrollResult->fetch_assoc()) {
        $newTotal = (float)$pr['base_pay'] + $newBonus;
        $updatePayroll = $conn->prepare("UPDATE payroll SET bonuses = ?, total_salary = ? WHERE id = ?");
        $updatePayroll->bind_param("ddi", $newBonus, $newTotal, $pr['id']);
        $updatePayroll->execute();
    }

    echo json_encode(['status' => 'success', 'newQuota' => $newQuota, 'newBonus' => $newBonus]);
}

// --- 3. ATTENDANCE ENDPOINTS ---

elseif ($action === 'get_attendance') {
    $date = $_GET['date'] ?? date('Y-m-d');
    
    // First, get all employees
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
    
    // Build response with all employees (with or without attendance records)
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
            'notes' => $att ? $att['notes'] : '',
            'recorded' => $att ? true : false
        ];
    }
    echo json_encode($data);
}

elseif ($action === 'save_attendance') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Check if record exists for this employee + date
    $checkSql = "SELECT id FROM attendance WHERE emp_id = ? AND date = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("is", $input['empId'], $input['date']);
    $checkStmt->execute();
    $existing = $checkStmt->get_result()->fetch_assoc();
    
    if ($existing) {
        // UPDATE existing record
        $stmt = $conn->prepare("UPDATE attendance SET check_in = ?, check_out = ?, status = ?, hours_worked = ?, notes = ? WHERE emp_id = ? AND date = ?");
        $notes = $input['notes'] ?? '';
        $stmt->bind_param("sssisis", $input['checkIn'], $input['checkOut'], $input['status'], $input['hoursWorked'], $notes, $input['empId'], $input['date']);
    } else {
        // INSERT new record
        $stmt = $conn->prepare("INSERT INTO attendance (emp_id, date, check_in, check_out, status, hours_worked, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $notes = $input['notes'] ?? '';
        $stmt->bind_param("isssssi", $input['empId'], $input['date'], $input['checkIn'], $input['checkOut'], $input['status'], $input['hoursWorked'], $notes);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $stmt->error]);
    }
}

elseif ($action === 'update_attendance') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Check if record exists
    $checkSql = "SELECT id FROM attendance WHERE emp_id = ? AND date = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("is", $input['empId'], $input['date']);
    $checkStmt->execute();
    $existing = $checkStmt->get_result()->fetch_assoc();
    
    if ($existing) {
        $stmt = $conn->prepare("UPDATE attendance SET check_in = ?, check_out = ?, status = ?, hours_worked = ? WHERE id = ?");
        $stmt->bind_param("sssii", $input['checkIn'], $input['checkOut'], $input['status'], $input['hoursWorked'], $existing['id']);
    } else {
        $stmt = $conn->prepare("INSERT INTO attendance (emp_id, date, check_in, check_out, status, hours_worked) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssi", $input['empId'], $input['date'], $input['checkIn'], $input['checkOut'], $input['status'], $input['hoursWorked']);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $stmt->error]);
    }
}

elseif ($action === 'get_attendance_range') {
    // Get attendance for a date range (weekly/monthly views)
    $startDate = $_GET['start'] ?? date('Y-m-01');
    $endDate = $_GET['end'] ?? date('Y-m-t');
    
    // First, get all employees
    $empSql = "SELECT id, name, role, daily_rate FROM employees";
    $empResult = $conn->query($empSql);
    $employees = [];
    while ($row = $empResult->fetch_assoc()) {
        $employees[$row['id']] = $row;
    }
    
    // Get all attendance records in the date range
    $sql = "SELECT a.*, e.name, e.role, e.daily_rate 
            FROM attendance a 
            JOIN employees e ON a.emp_id = e.id 
            WHERE a.date BETWEEN ? AND ?
            ORDER BY a.date DESC, e.name ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $startDate, $endDate);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Build a map of existing attendance records keyed by empId-date
    $attendanceMap = [];
    while ($row = $result->fetch_assoc()) {
        $key = $row['emp_id'] . '-' . $row['date'];
        $attendanceMap[$key] = $row;
    }
    
    // Generate records for ALL employees on ALL dates in range (including Absent defaults)
    $data = [];
    $current = new DateTime($startDate);
    $end = new DateTime($endDate);
    $end->modify('+1 day'); // Include end date
    
    while ($current < $end) {
        $dateStr = $current->format('Y-m-d');
        foreach ($employees as $empId => $emp) {
            $key = $empId . '-' . $dateStr;
            if (isset($attendanceMap[$key])) {
                $row = $attendanceMap[$key];
                $data[] = [
                    'id' => $row['id'],
                    'empId' => (int)$row['emp_id'],
                    'empName' => $row['name'],
                    'empRole' => $row['role'],
                    'dailyRate' => (float)$row['daily_rate'],
                    'date' => $row['date'],
                    'checkIn' => $row['check_in'] ?? '--',
                    'checkOut' => $row['check_out'] ?? '--',
                    'status' => $row['status'] ?? 'Absent',
                    'hoursWorked' => (int)$row['hours_worked'],
                    'recorded' => true
                ];
            } else {
                // Unset placeholder for missing employee/date combinations
                $data[] = [
                    'id' => "{$empId}-{$dateStr}",
                    'empId' => (int)$empId,
                    'empName' => $emp['name'],
                    'empRole' => $emp['role'],
                    'dailyRate' => (float)$emp['daily_rate'],
                    'date' => $dateStr,
                    'checkIn' => '--',
                    'checkOut' => '--',
                    'status' => 'Unset',
                    'hoursWorked' => 0,
                    'recorded' => false
                ];
            }
        }
        $current->modify('+1 day');
    }
    echo json_encode($data);
}


elseif ($action === 'restore_booking') {
    $input = json_decode(file_get_contents('php://input'), true);
    $stmt = $conn->prepare("UPDATE bookings SET is_deleted = 0 WHERE id = ?");
    $stmt->bind_param("i", $input['id']);
    $stmt->execute();
    echo json_encode(['status' => 'success']);
}

elseif ($action === 'permanently_delete_booking') {
    $input = json_decode(file_get_contents('php://input'), true);
    $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ?");
    $stmt->bind_param("i", $input['id']);
    $stmt->execute();
    echo json_encode(['status' => 'success']);
}
// --- 4. PAYROLL & REPORTS ENDPOINTS ---

elseif ($action === 'get_payroll_data') {
    // Calculate payroll based on Attendance + Sales, then persist to payroll table
    $start = $_GET['start'] ?? date('Y-m-01');
    $end = $_GET['end'] ?? date('Y-m-t');

    // Sanitize date inputs
    $start = $conn->real_escape_string($start);
    $end = $conn->real_escape_string($end);

    // Determine period type from dates
    $dayOfStart = (int)date('d', strtotime($start));
    $periodType = ($dayOfStart <= 1) ? 'first' : 'second';

    $sql = "SELECT e.id, e.name, e.role, e.daily_rate, e.quota,
            (SELECT COUNT(*) FROM attendance WHERE emp_id = e.id AND status IN ('Present','Late') AND date BETWEEN '$start' AND '$end') as days_worked,
            (SELECT COALESCE(SUM(sale_amount), 0) FROM performance_sales WHERE employee_id = e.id) as total_sales
            FROM employees e";

    $result = $conn->query($sql);
    $data = [];
    $INCENTIVE_BONUS = 2000; // Bonus for meeting quota

    while ($row = $result->fetch_assoc()) {
        $basePay = $row['days_worked'] * $row['daily_rate'];
        // Bonus: awarded if employee's total sales meet or exceed their quota
        $bonus = ($row['total_sales'] >= $row['quota'] && $row['quota'] > 0) ? $INCENTIVE_BONUS : 0;
        $totalSalary = $basePay + $bonus;

        // Persist/update each employee's payroll record in the database
        $empId = (int)$row['id'];
        $dailyRate = (float)$row['daily_rate'];
        $daysWorked = (int)$row['days_worked'];
        $basePayVal = (float)$basePay;
        $bonusVal = (float)$bonus;
        $totalVal = (float)$totalSalary;

        $upsertStmt = $conn->prepare(
            "INSERT INTO payroll (employee_id, daily_rate, days_worked, period_start, period_end, period_type, base_pay, bonuses, total_salary)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
                daily_rate = VALUES(daily_rate),
                days_worked = VALUES(days_worked),
                period_type = VALUES(period_type),
                base_pay = VALUES(base_pay),
                bonuses = VALUES(bonuses),
                total_salary = VALUES(total_salary)"
        );
        $upsertStmt->bind_param("idisssddd", $empId, $dailyRate, $daysWorked, $start, $end, $periodType, $basePayVal, $bonusVal, $totalVal);
        $upsertStmt->execute();
        $upsertStmt->close();

        $data[] = [
            'id' => (int)$row['id'],
            'name' => $row['name'],
            'role' => $row['role'],
            'dailyRate' => (float)$row['daily_rate'],
            'daysWorked' => (int)$row['days_worked'],
            'basePay' => (float)$basePay,
            'bonus' => (float)$bonus,
            'quota' => (float)$row['quota'],
            'totalSales' => (float)$row['total_sales'],
            'grossPay' => (float)$totalSalary,
            'totalSalary' => (float)$totalSalary,
            'periodStart' => $start,
            'periodEnd' => $end,
            'periodType' => $periodType
        ];
    }
    echo json_encode($data);
}

elseif ($action === 'save_payroll') {
    // Save/update a single employee's payroll record (for manual edits like bonus changes)
    $input = json_decode(file_get_contents('php://input'), true);

    $stmt = $conn->prepare(
        "INSERT INTO payroll (employee_id, daily_rate, days_worked, period_start, period_end, period_type, base_pay, bonuses, total_salary)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE
            daily_rate = VALUES(daily_rate),
            days_worked = VALUES(days_worked),
            period_type = VALUES(period_type),
            base_pay = VALUES(base_pay),
            bonuses = VALUES(bonuses),
            total_salary = VALUES(total_salary)"
    );

    $empId = (int)$input['employeeId'];
    $dailyRate = (float)$input['dailyRate'];
    $daysWorked = (int)$input['daysWorked'];
    $periodStart = $input['periodStart'];
    $periodEnd = $input['periodEnd'];
    $periodType = $input['periodType'];
    $basePay = (float)$input['basePay'];
    $bonus = (float)($input['bonus'] ?? 0);
    $totalSalary = (float)$input['totalSalary'];

    $stmt->bind_param("idisssddd", $empId, $dailyRate, $daysWorked, $periodStart, $periodEnd, $periodType, $basePay, $bonus, $totalSalary);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Payroll record saved']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $stmt->error]);
    }
}

elseif ($action === 'get_stored_payroll') {
    // Get persisted payroll records for a specific period
    $start = $_GET['start'] ?? date('Y-m-01');
    $end = $_GET['end'] ?? date('Y-m-t');

    $stmt = $conn->prepare(
        "SELECT p.*, e.name, e.role, e.quota
         FROM payroll p
         JOIN employees e ON p.employee_id = e.id
         WHERE p.period_start = ? AND p.period_end = ?
         ORDER BY e.name ASC"
    );
    $stmt->bind_param("ss", $start, $end);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'id' => (int)$row['employee_id'],
            'payrollId' => (int)$row['id'],
            'name' => $row['name'],
            'role' => $row['role'],
            'dailyRate' => (float)$row['daily_rate'],
            'daysWorked' => (int)$row['days_worked'],
            'basePay' => (float)$row['base_pay'],
            'bonus' => (float)$row['bonuses'],
            'totalSalary' => (float)$row['total_salary'],
            'quota' => (float)$row['quota'],
            'periodStart' => $row['period_start'],
            'periodEnd' => $row['period_end'],
            'periodType' => $row['period_type'],
            'generatedAt' => $row['generated_at'],
            'updatedAt' => $row['updated_at']
        ];
    }
    echo json_encode($data);
}

elseif ($action === 'update_payroll_bonus') {
    // Update bonus for a specific employee in a specific period
    $input = json_decode(file_get_contents('php://input'), true);
    $empId = (int)$input['employeeId'];
    $periodStart = $input['periodStart'];
    $periodEnd = $input['periodEnd'];
    $bonus = (float)$input['bonus'];

    // First get the current record to recalculate total
    $getStmt = $conn->prepare("SELECT base_pay FROM payroll WHERE employee_id = ? AND period_start = ? AND period_end = ?");
    $getStmt->bind_param("iss", $empId, $periodStart, $periodEnd);
    $getStmt->execute();
    $current = $getStmt->get_result()->fetch_assoc();

    if ($current) {
        $newTotal = (float)$current['base_pay'] + $bonus;
        $updateStmt = $conn->prepare("UPDATE payroll SET bonuses = ?, total_salary = ? WHERE employee_id = ? AND period_start = ? AND period_end = ?");
        $updateStmt->bind_param("ddiss", $bonus, $newTotal, $empId, $periodStart, $periodEnd);
        $updateStmt->execute();
        echo json_encode(['status' => 'success', 'newTotal' => $newTotal]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No payroll record found for this period']);
    }
}

elseif ($action === 'pay_employee') {
    $input = json_decode(file_get_contents('php://input'), true);
    $empId = (int)$input['id'];
    $amount = (float)$input['amount'];
    $start = $input['periodStart'] ?? date('Y-m-01');
    $end = $input['periodEnd'] ?? date('Y-m-t');
    $periodType = $input['periodType'] ?? 'first';

    // Get employee daily rate
    $empStmt = $conn->prepare("SELECT daily_rate FROM employees WHERE id = ?");
    $empStmt->bind_param("i", $empId);
    $empStmt->execute();
    $emp = $empStmt->get_result()->fetch_assoc();
    $dailyRate = $emp ? (float)$emp['daily_rate'] : 500.00;

    $stmt = $conn->prepare(
        "INSERT INTO payroll (employee_id, daily_rate, days_worked, period_start, period_end, period_type, base_pay, bonuses, total_salary)
         VALUES (?, ?, 0, ?, ?, ?, ?, 0, ?)
         ON DUPLICATE KEY UPDATE total_salary = VALUES(total_salary), base_pay = VALUES(base_pay)"
    );
    $stmt->bind_param("idsssdd", $empId, $dailyRate, $start, $end, $periodType, $amount, $amount);
    $stmt->execute();
    echo json_encode(['status' => 'success']);
}

elseif ($action === 'get_reports_stats') {
    // Recalculate monthly reports from completed bookings and sync to reports_monthly table
    $sql = "SELECT 
                MONTH(booking_date) as m, 
                YEAR(booking_date) as y,
                SUM(CASE WHEN service_type = 'tint' THEN 1 ELSE 0 END) as tint_jobs,
                SUM(CASE WHEN service_type = 'upholstery' THEN 1 ELSE 0 END) as upholstery_jobs,
                COUNT(*) as total_jobs,
                SUM(CASE WHEN service_type = 'tint' THEN price ELSE 0 END) as tint_revenue,
                SUM(CASE WHEN service_type = 'upholstery' THEN price ELSE 0 END) as upholstery_revenue,
                SUM(price) as total_revenue
            FROM bookings 
            WHERE status = 'Completed' AND is_deleted = 0
            GROUP BY YEAR(booking_date), MONTH(booking_date)
            ORDER BY YEAR(booking_date) ASC, MONTH(booking_date) ASC";
    $result = $conn->query($sql);

    // Upsert each month into reports_monthly
    $upsertStmt = $conn->prepare(
        "INSERT INTO reports_monthly (month, year, tint_jobs, upholstery_jobs, total_jobs, tint_revenue, upholstery_revenue, total_revenue)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE 
            tint_jobs = VALUES(tint_jobs),
            upholstery_jobs = VALUES(upholstery_jobs),
            total_jobs = VALUES(total_jobs),
            tint_revenue = VALUES(tint_revenue),
            upholstery_revenue = VALUES(upholstery_revenue),
            total_revenue = VALUES(total_revenue)"
    );

    $monthNames = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    $monthlyData = [];
    $overallTintJobs = 0;
    $overallUpholsteryJobs = 0;
    $overallTotalJobs = 0;
    $overallTotalRevenue = 0;

    while ($row = $result->fetch_assoc()) {
        $m = (int)$row['m'];
        $y = (int)$row['y'];
        $tj = (int)$row['tint_jobs'];
        $uj = (int)$row['upholstery_jobs'];
        $ttj = (int)$row['total_jobs'];
        $tr = (float)$row['tint_revenue'];
        $ur = (float)$row['upholstery_revenue'];
        $ttr = (float)$row['total_revenue'];

        // Persist to DB
        $upsertStmt->bind_param("iiiiiddd", $m, $y, $tj, $uj, $ttj, $tr, $ur, $ttr);
        $upsertStmt->execute();

        // Build response
        $monthlyData[] = [
            'month' => $monthNames[$m] . ' ' . $y,
            'monthNum' => $m,
            'year' => $y,
            'tint' => $tr,
            'upholstery' => $ur,
            'total' => $ttr,
            'tintJobs' => $tj,
            'upholsteryJobs' => $uj,
            'totalJobs' => $ttj
        ];

        $overallTintJobs += $tj;
        $overallUpholsteryJobs += $uj;
        $overallTotalJobs += $ttj;
        $overallTotalRevenue += $ttr;
    }

    echo json_encode([
        'monthly' => $monthlyData,
        'summary' => [
            'tint' => $overallTintJobs,
            'upholstery' => $overallUpholsteryJobs,
            'total' => $overallTotalJobs,
            'revenue' => $overallTotalRevenue
        ]
    ]);
}

elseif ($action === 'get_stored_reports') {
    // Retrieve persisted reports from database (no recalculation)
    $sql = "SELECT * FROM reports_monthly ORDER BY year ASC, month ASC";
    $result = $conn->query($sql);
    $monthNames = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    $monthlyData = [];
    $overallTintJobs = 0;
    $overallUpholsteryJobs = 0;
    $overallTotalJobs = 0;
    $overallTotalRevenue = 0;

    while ($row = $result->fetch_assoc()) {
        $m = (int)$row['month'];
        $y = (int)$row['year'];
        $monthlyData[] = [
            'month' => $monthNames[$m] . ' ' . $y,
            'monthNum' => $m,
            'year' => $y,
            'tint' => (float)$row['tint_revenue'],
            'upholstery' => (float)$row['upholstery_revenue'],
            'total' => (float)$row['total_revenue'],
            'tintJobs' => (int)$row['tint_jobs'],
            'upholsteryJobs' => (int)$row['upholstery_jobs'],
            'totalJobs' => (int)$row['total_jobs']
        ];
        $overallTintJobs += (int)$row['tint_jobs'];
        $overallUpholsteryJobs += (int)$row['upholstery_jobs'];
        $overallTotalJobs += (int)$row['total_jobs'];
        $overallTotalRevenue += (float)$row['total_revenue'];
    }

    echo json_encode([
        'monthly' => $monthlyData,
        'summary' => [
            'tint' => $overallTintJobs,
            'upholstery' => $overallUpholsteryJobs,
            'total' => $overallTotalJobs,
            'revenue' => $overallTotalRevenue
        ]
    ]);
}

// --- 5. PERFORMANCE ENDPOINTS ---

elseif ($action === 'get_performance_months') {
    $sql = "SELECT * FROM performance_months ORDER BY year DESC, month DESC";
    $result = $conn->query($sql);
    $data = [];
    $monthNames = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'id' => (int)$row['id'],
            'month' => (int)$row['month'],
            'year' => (int)$row['year'],
            'label' => $monthNames[(int)$row['month']] . ' ' . $row['year'],
            'isActive' => (bool)(int)$row['is_active'],
            'archivedDate' => $row['archived_date']
        ];
    }
    echo json_encode($data);
}

elseif ($action === 'get_performance') {
    $monthId = (int)($_GET['month_id'] ?? 0);
    if (!$monthId) {
        echo json_encode(['status' => 'error', 'message' => 'No month_id provided']);
        $conn->close();
        exit;
    }
    
    $monthStmt = $conn->prepare("SELECT * FROM performance_months WHERE id = ?");
    $monthStmt->bind_param("i", $monthId);
    $monthStmt->execute();
    $monthRow = $monthStmt->get_result()->fetch_assoc();
    
    if (!$monthRow) {
        echo json_encode(['status' => 'error', 'message' => 'Month not found']);
        $conn->close();
        exit;
    }
    
    $monthNames = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    
    $sql = "SELECT e.id, e.name, e.role,
            COALESCE(pt.target_amount, e.quota) as target_amount,
            COALESCE(pt.bonus_amount, 2000) as bonus_amount,
            COALESCE((SELECT SUM(ps.sale_amount) FROM performance_sales ps WHERE ps.employee_id = e.id AND ps.month_id = ?), 0) as total_sales
            FROM employees e
            LEFT JOIN performance_targets pt ON pt.employee_id = e.id AND pt.month_id = ?
            ORDER BY e.id ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $monthId, $monthId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $employees = [];
    $totalSales = 0;
    $totalTarget = 0;
    $quotaAchieved = 0;
    
    while ($row = $result->fetch_assoc()) {
        $sales = (float)$row['total_sales'];
        $target = (float)$row['target_amount'];
        $totalSales += $sales;
        $totalTarget += $target;
        if ($sales >= $target) $quotaAchieved++;
        
        $employees[] = [
            'id' => (int)$row['id'],
            'name' => $row['name'],
            'role' => $row['role'],
            'totalSales' => $sales,
            'target' => $target,
            'bonusAmount' => (float)$row['bonus_amount'],
            'progress' => $target > 0 ? round(($sales / $target) * 100, 1) : 0,
            'isAchieved' => $sales >= $target
        ];
    }
    
    echo json_encode([
        'status' => 'success',
        'month' => [
            'id' => (int)$monthRow['id'],
            'month' => (int)$monthRow['month'],
            'year' => (int)$monthRow['year'],
            'label' => $monthNames[(int)$monthRow['month']] . ' ' . $monthRow['year'],
            'isActive' => (bool)(int)$monthRow['is_active'],
            'archivedDate' => $monthRow['archived_date']
        ],
        'employees' => $employees,
        'summary' => [
            'totalEmployees' => count($employees),
            'quotaAchieved' => $quotaAchieved,
            'totalSales' => $totalSales,
            'totalTarget' => $totalTarget
        ]
    ]);
}

elseif ($action === 'add_performance_sale') {
    $input = json_decode(file_get_contents('php://input'), true);
    $empId = (int)$input['employeeId'];
    $monthId = (int)$input['monthId'];
    $amount = (float)$input['amount'];
    $notes = $input['notes'] ?? '';
    $saleDate = date('Y-m-d');
    
    // Look up employee name
    $nameStmt = $conn->prepare("SELECT name FROM employees WHERE id = ?");
    $nameStmt->bind_param("i", $empId);
    $nameStmt->execute();
    $empName = $nameStmt->get_result()->fetch_assoc()['name'] ?? 'Unknown';
    
    $stmt = $conn->prepare("INSERT INTO performance_sales (employee_id, employee_name, month_id, sale_amount, sale_date, notes) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isidss", $empId, $empName, $monthId, $amount, $saleDate, $notes);
    
    if ($stmt->execute()) {
        // performance_sales already has the record, no duplicate insert needed
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $stmt->error]);
    }
}

elseif ($action === 'create_performance_month') {
    $input = json_decode(file_get_contents('php://input'), true);
    $newMonth = (int)$input['month'];
    $newYear = (int)$input['year'];
    
    // Archive current active month
    $conn->query("UPDATE performance_months SET is_active = 0, archived_date = CURDATE() WHERE is_active = 1");
    
    // Get the last archived month's ID for copying targets
    $lastMonth = $conn->query("SELECT id FROM performance_months WHERE is_active = 0 ORDER BY year DESC, month DESC LIMIT 1")->fetch_assoc();
    $lastMonthId = $lastMonth ? (int)$lastMonth['id'] : 0;
    
    // Create new month
    $stmt = $conn->prepare("INSERT INTO performance_months (month, year, is_active) VALUES (?, ?, 1)");
    $stmt->bind_param("ii", $newMonth, $newYear);
    
    if ($stmt->execute()) {
        $newMonthId = $stmt->insert_id;
        
        // Copy targets from previous month for each employee (including name)
        if ($lastMonthId > 0) {
            $copySql = "INSERT INTO performance_targets (employee_id, employee_name, month_id, target_amount, bonus_amount)
                        SELECT pt.employee_id, pt.employee_name, ?, pt.target_amount, pt.bonus_amount
                        FROM performance_targets pt WHERE pt.month_id = ?";
            $copyStmt = $conn->prepare($copySql);
            $copyStmt->bind_param("ii", $newMonthId, $lastMonthId);
            $copyStmt->execute();
        } else {
            // No previous month - use employee quotas as default targets
            $defaultSql = "INSERT INTO performance_targets (employee_id, employee_name, month_id, target_amount, bonus_amount)
                           SELECT id, name, ?, quota, 2000 FROM employees";
            $defaultStmt = $conn->prepare($defaultSql);
            $defaultStmt->bind_param("i", $newMonthId);
            $defaultStmt->execute();
        }
        
        echo json_encode(['status' => 'success', 'monthId' => $newMonthId]);
    } else {
        echo json_encode(['status' => 'error', 'message' => $stmt->error]);
    }
}

elseif ($action === 'get_performance_history') {
    $monthNames = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    
    $sql = "SELECT * FROM performance_months WHERE is_active = 0 ORDER BY year DESC, month DESC";
    $result = $conn->query($sql);
    $history = [];
    
    while ($monthRow = $result->fetch_assoc()) {
        $mId = (int)$monthRow['id'];
        
        $empSql = "SELECT e.id, e.name,
                   COALESCE(pt.target_amount, e.quota) as target_amount,
                   COALESCE(pt.bonus_amount, 2000) as bonus_amount,
                   COALESCE((SELECT SUM(ps.sale_amount) FROM performance_sales ps WHERE ps.employee_id = e.id AND ps.month_id = ?), 0) as total_sales
                   FROM employees e
                   LEFT JOIN performance_targets pt ON pt.employee_id = e.id AND pt.month_id = ?
                   ORDER BY e.id ASC";
        $empStmt = $conn->prepare($empSql);
        $empStmt->bind_param("ii", $mId, $mId);
        $empStmt->execute();
        $empResult = $empStmt->get_result();
        
        $employees = [];
        $achieved = 0;
        $totalIncentives = 0;
        
        while ($empRow = $empResult->fetch_assoc()) {
            $sales = (float)$empRow['total_sales'];
            $target = (float)$empRow['target_amount'];
            $bonus = (float)$empRow['bonus_amount'];
            $isAchieved = $sales >= $target;
            if ($isAchieved) { $achieved++; $totalIncentives += $bonus; }
            
            $employees[] = [
                'id' => (int)$empRow['id'],
                'name' => $empRow['name'],
                'totalSales' => $sales,
                'target' => $target,
                'isAchieved' => $isAchieved
            ];
        }
        
        $history[] = [
            'id' => $mId,
            'label' => $monthNames[(int)$monthRow['month']] . ' ' . $monthRow['year'],
            'archivedDate' => $monthRow['archived_date'],
            'employees' => $employees,
            'achieved' => $achieved,
            'totalEmployees' => count($employees),
            'totalIncentives' => $totalIncentives
        ];
    }
    
    echo json_encode($history);
}

// =====================================================
// --- PRICING MANAGEMENT ENDPOINTS ---
// =====================================================

// --- GET ALL TINT PRICES ---
elseif ($action === 'get_tint_prices') {
    $sql = "SELECT * FROM tint_prices ORDER BY id ASC";
    $result = $conn->query($sql);
    $data = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $data[] = [
                'id' => (int)$row['id'],
                'seriesName' => $row['series_name'],
                'description' => $row['description'],
                'sedanPrice' => (float)$row['sedan_price'],
                'suvPrice' => (float)$row['suv_price'],
                'vanPrice' => (float)$row['van_price'],
                'updatedAt' => $row['updated_at']
            ];
        }
    }
    echo json_encode(['status' => 'success', 'data' => $data]);
}

// --- UPDATE TINT PRICE ---
elseif ($action === 'update_tint_price') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || !isset($input['id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Missing data']);
        $conn->close();
        exit;
    }
    $stmt = $conn->prepare("UPDATE tint_prices SET sedan_price = ?, suv_price = ?, van_price = ?, description = ? WHERE id = ?");
    $stmt->bind_param("dddsi", $input['sedanPrice'], $input['suvPrice'], $input['vanPrice'], $input['description'], $input['id']);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Tint price updated']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $stmt->error]);
    }
}

// --- GET ALL UPHOLSTERY PRICES ---
elseif ($action === 'get_upholstery_prices') {
    $sql = "SELECT * FROM upholstery_prices ORDER BY id ASC";
    $result = $conn->query($sql);
    $data = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $data[] = [
                'id' => (int)$row['id'],
                'designName' => $row['design_name'],
                'description' => $row['description'],
                'sedanPrice' => (float)$row['sedan_price'],
                'suvPrice' => (float)$row['suv_price'],
                'vanPrice' => (float)$row['van_price'],
                'updatedAt' => $row['updated_at']
            ];
        }
    }
    echo json_encode(['status' => 'success', 'data' => $data]);
}

// --- UPDATE UPHOLSTERY PRICE ---
elseif ($action === 'update_upholstery_price') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || !isset($input['id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Missing data']);
        $conn->close();
        exit;
    }
    $stmt = $conn->prepare("UPDATE upholstery_prices SET sedan_price = ?, suv_price = ?, van_price = ?, description = ? WHERE id = ?");
    $stmt->bind_param("dddsi", $input['sedanPrice'], $input['suvPrice'], $input['vanPrice'], $input['description'], $input['id']);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Upholstery price updated']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $stmt->error]);
    }
}

// --- GET ALL PRICES (for customer portal) ---
elseif ($action === 'get_all_prices') {
    $tintData = [];
    $result = $conn->query("SELECT * FROM tint_prices ORDER BY id ASC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $tintData[] = [
                'seriesName' => $row['series_name'],
                'description' => $row['description'],
                'sedan' => (float)$row['sedan_price'],
                'suv' => (float)$row['suv_price'],
                'van' => (float)$row['van_price']
            ];
        }
    }
    
    $upholsteryData = [];
    $result2 = $conn->query("SELECT * FROM upholstery_prices ORDER BY id ASC");
    if ($result2) {
        while ($row = $result2->fetch_assoc()) {
            $upholsteryData[] = [
                'designName' => $row['design_name'],
                'description' => $row['description'],
                'sedan' => (float)$row['sedan_price'],
                'suv' => (float)$row['suv_price'],
                'van' => (float)$row['van_price']
            ];
        }
    }
    
    echo json_encode(['status' => 'success', 'tint' => $tintData, 'upholstery' => $upholsteryData]);
}

$conn->close();
?>
