<?php
// subjects.php
header('Content-Type: application/json; charset=utf-8');
include __DIR__ . '/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

if ($method === 'GET' && $action === 'list') {
    $sql = "SELECT * FROM subjects ORDER BY id DESC";
    $res = $conn->query($sql);
    $data = [];
    while ($row = $res->fetch_assoc()) $data[] = $row;
    echo json_encode($data);
    exit;
}

if ($method === 'POST' && $action === 'add') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) { http_response_code(400); echo json_encode(['error'=>'Invalid input']); exit; }

    $subject = trim($input['subject_name'] ?? '');
    if (!$subject) { http_response_code(400); echo json_encode(['error'=>'Subject name required']); exit; }

    $stmt = $conn->prepare("INSERT INTO subjects (subject_name) VALUES (?)");
    $stmt->bind_param("s", $subject);
    if ($stmt->execute()) {
        echo json_encode(['success'=>true, 'id'=>$conn->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(['error'=>'DB Insert Failed']);
    }
    $stmt->close();
    exit;
}

if ($method === 'POST' && $action === 'delete') {
    $input = json_decode(file_get_contents('php://input'), true);
    $id = $input['id'] ?? $_POST['id'] ?? null;
    if (!$id) { http_response_code(400); echo json_encode(['error'=>'Missing id']); exit; }

    $stmt = $conn->prepare("DELETE FROM subjects WHERE id = ?");
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    echo json_encode(['success'=>$ok]);
    $stmt->close();
    exit;
}

http_response_code(400);
echo json_encode(['error'=>'Invalid request']);
