<?php
// db.php
$host = "localhost";
$user = "root";
$pass = ""; // change if needed
$dbname = "college_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  http_response_code(500);
  die("DB Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
