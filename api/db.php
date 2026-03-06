<?php
// api/db.php
error_reporting(0);
mysqli_report(MYSQLI_REPORT_OFF);
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "resilient_auto_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}
?>