<?php
// php/classes.php
header('Content-Type: application/json; charset=utf-8');

// ✅ Allow CORS for JS Fetch (optional but helpful)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ✅ Load DB connection
require_once __DIR__ . '/../db_connect.php';

// ======================
// Helper Functions
// ======================
function jsonResponse($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// ======================
// 🎯 API SWITCH HANDLER
// ======================
switch ($action) {

    // ======================================================
    // 📋 LIST ALL CLASSES
    // ======================================================
    case 'list':
        if ($method !== 'GET') {
            jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $sql = "SELECT id, class_name, section_name FROM classes ORDER BY id DESC";
        $result = $conn->query($sql);

        if (!$result) {
            jsonResponse(['error' => 'Database query failed: ' . $conn->error], 500);
        }

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        jsonResponse(['success' => true, 'data' => $data]);
        break;

    // ======================================================
    // ➕ ADD A NEW CLASS
    // ======================================================
    case 'add':
        if ($method !== 'POST') {
            jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $class_name = trim($input['class_name'] ?? '');
        $section_name = trim($input['section_name'] ?? '');

        if ($class_name === '' || $section_name === '') {
            jsonResponse(['error' => 'Both class name and section are required'], 400);
        }

        // Check duplicate
        $check = $conn->prepare("SELECT id FROM classes WHERE class_name = ? AND section_name = ?");
        $check->bind_param("ss", $class_name, $section_name);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            jsonResponse(['error' => 'This class-section already exists'], 409);
        }
        $check->close();

        // Insert new class
        $stmt = $conn->prepare("INSERT INTO classes (class_name, section_name) VALUES (?, ?)");
        $stmt->bind_param("ss", $class_name, $section_name);

        if ($stmt->execute()) {
            jsonResponse([
                'success' => true,
                'message' => 'Class added successfully',
                'id' => $conn->insert_id
            ]);
        } else {
            jsonResponse(['error' => 'Insert failed: ' . $conn->error], 500);
        }

        $stmt->close();
        break;

    // ======================================================
    // 🗑️ DELETE CLASS
    // ======================================================
    case 'delete':
        if ($method !== 'POST') {
            jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $id = intval($input['id'] ?? 0);

        if ($id <= 0) {
            jsonResponse(['error' => 'Invalid class ID'], 400);
        }

        // Check if class exists
        $check = $conn->prepare("SELECT id FROM classes WHERE id = ?");
        $check->bind_param("i", $id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows === 0) {
            jsonResponse(['error' => 'Class not found'], 404);
        }
        $check->close();

        // Delete the class
        $stmt = $conn->prepare("DELETE FROM classes WHERE id = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();

        if ($ok) {
            jsonResponse(['success' => true, 'message' => 'Class deleted successfully']);
        } else {
            jsonResponse(['error' => 'Delete failed: ' . $conn->error], 500);
        }

        $stmt->close();
        break;

    // ======================================================
    // 🚫 DEFAULT: INVALID ACTION
    // ======================================================
    default:
        jsonResponse(['error' => 'Invalid or missing action'], 400);
        break;
}

$conn->close();
?>
