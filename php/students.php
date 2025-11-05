<?php
// students.php
header('Content-Type: application/json; charset=utf-8');
include __DIR__ . '/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

if ($method === 'GET' && $action === 'list') {
    // return all students (join with users to get email/username)
 $sql = "SELECT s.id, s.roll_no, s.name,
               s.class AS class_name,
               s.section AS section_name,
               s.email, s.login_id,
               u.email AS user_email, u.username AS username
        FROM students s
        LEFT JOIN users u ON s.login_id = u.id
        ORDER BY s.id DESC";

    $res = $conn->query($sql);
    $data = [];
    while ($row = $res->fetch_assoc()) $data[] = $row;
    echo json_encode($data);
    exit;
}

if ($method === 'POST' && $action === 'add') {
    // Expect JSON body
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) { http_response_code(400); echo json_encode(['error'=>'Invalid input']); exit; }

    $name = trim($input['name'] ?? '');
    $roll = trim($input['roll_no'] ?? '');
    $email = trim($input['email'] ?? '');
    $class = trim($input['class'] ?? '');
    $section = trim($input['section'] ?? '');
    $password = $input['password'] ?? '';

    if (!$name || !$email || !$password) { http_response_code(400); echo json_encode(['error'=>'Name, email and password required']); exit; }

    // 1) create user
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'student')");
    $stmt->bind_param("sss", $name, $email, $hashed);
    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error'=>'Could not create user', 'db_error'=>$stmt->error]);
        exit;
    }
    $login_id = $stmt->insert_id;
    $stmt->close();

    // 2) create student record
    $stmt2 = $conn->prepare("INSERT INTO students (login_id, roll_no, name, class, section, email) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt2->bind_param("isssss", $login_id, $roll, $name, $class, $section, $email);
    if (!$stmt2->execute()) {
        // rollback user if student insert fails
        $conn->query("DELETE FROM users WHERE id = " . intval($login_id));
        http_response_code(500);
        echo json_encode(['error'=>'Could not create student', 'db_error'=>$stmt2->error]);
        exit;
    }
    $stmt2->close();

    echo json_encode(['success'=>true, 'student_id'=>$conn->insert_id]);
    exit;
}

if ($method === 'POST' && $action === 'delete') {
    // expects form data or JSON with id
    $input = json_decode(file_get_contents('php://input'), true);
    $id = $input['id'] ?? $_POST['id'] ?? null;
    if (!$id) { http_response_code(400); echo json_encode(['error'=>'Missing id']); exit; }

    // fetch login_id first
    $stmt = $conn->prepare("SELECT login_id FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 0) { http_response_code(404); echo json_encode(['error'=>'Student not found']); exit; }
    $row = $res->fetch_assoc();
    $login_id = $row['login_id'];
    $stmt->close();

    // delete student row (users will be cascade deleted if needed, but safer to delete user explicitly)
    $stmt2 = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt2->bind_param("i", $id);
    $stmt2->execute();
    $stmt2->close();

    // delete user login record
    $stmt3 = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt3->bind_param("i", $login_id);
    $stmt3->execute();
    $stmt3->close();

    echo json_encode(['success'=>true]);
    exit;
}

// default
http_response_code(400);
echo json_encode(['error'=>'Invalid request']);
