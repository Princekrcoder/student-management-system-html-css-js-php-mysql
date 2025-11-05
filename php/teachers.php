<?php
// teachers.php
header('Content-Type: application/json; charset=utf-8');
include __DIR__ . '/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

if ($method === 'GET' && $action === 'list') {
    $sql = "SELECT t.id, t.emp_no, t.name, t.email, t.login_id, u.email AS user_email, u.username
            FROM teachers t
            LEFT JOIN users u ON t.login_id = u.id
            ORDER BY t.id DESC";
    $res = $conn->query($sql);
    $data = [];
    while ($row = $res->fetch_assoc()) $data[] = $row;
    echo json_encode($data);
    exit;
}

if ($method === 'POST' && $action === 'add') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) { http_response_code(400); echo json_encode(['error'=>'Invalid input']); exit; }

    $name = trim($input['name'] ?? '');
    $emp_no = trim($input['emp_no'] ?? '');
    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';

    if (!$name || !$email || !$password) { http_response_code(400); echo json_encode(['error'=>'Name, email and password required']); exit; }

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'teacher')");
    $stmt->bind_param("sss", $name, $email, $hashed);
    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error'=>'Could not create user', 'db_error'=>$stmt->error]);
        exit;
    }
    $login_id = $stmt->insert_id;
    $stmt->close();

    $stmt2 = $conn->prepare("INSERT INTO teachers (login_id, emp_no, name, email) VALUES (?, ?, ?, ?)");
    $stmt2->bind_param("isss", $login_id, $emp_no, $name, $email);
    if (!$stmt2->execute()) {
        $conn->query("DELETE FROM users WHERE id = " . intval($login_id));
        http_response_code(500);
        echo json_encode(['error'=>'Could not create teacher', 'db_error'=>$stmt2->error]);
        exit;
    }
    $stmt2->close();

    echo json_encode(['success'=>true, 'teacher_id'=>$conn->insert_id]);
    exit;
}

if ($method === 'POST' && $action === 'delete') {
    $input = json_decode(file_get_contents('php://input'), true);
    $id = $input['id'] ?? $_POST['id'] ?? null;
    if (!$id) { http_response_code(400); echo json_encode(['error'=>'Missing id']); exit; }

    $stmt = $conn->prepare("SELECT login_id FROM teachers WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 0) { http_response_code(404); echo json_encode(['error'=>'Teacher not found']); exit; }
    $row = $res->fetch_assoc();
    $login_id = $row['login_id'];
    $stmt->close();

    $stmt2 = $conn->prepare("DELETE FROM teachers WHERE id = ?");
    $stmt2->bind_param("i", $id);
    $stmt2->execute();
    $stmt2->close();

    $stmt3 = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt3->bind_param("i", $login_id);
    $stmt3->execute();
    $stmt3->close();

    echo json_encode(['success'=>true]);
    exit;
}

http_response_code(400);
echo json_encode(['error'=>'Invalid request']);
