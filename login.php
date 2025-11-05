<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = md5(trim($_POST['password'])); // MD5 just for demo

    $sql = "SELECT * FROM users WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // ✅ Redirect based on role
        if ($user['role'] == 'admin') {
            header("Location: admin-dashboard/index.php");
        } elseif ($user['role'] == 'teacher') {
            header("Location: teacher-dashboard/index.php");
        } else {
            header("Location: student-dashboard/index.php");
        }
        exit;
    } else {
        echo "<script>alert('Invalid username or password!'); window.location='index.php';</script>";
    }
}
?>
