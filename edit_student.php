<?php
// edit_student.php
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id'], $data['name'], $data['age'])) {
    echo json_encode(['success' => false, 'message' => 'ID, name, and age are required']);
    exit;
}

$id = intval($data['id']);
$name = trim($data['name']);
$age = intval($data['age']);

if ($id <= 0 || $name === '' || $age <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid data provided']);
    exit;
}

$conn = new mysqli("localhost", "root", "", "user_management");
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$stmt = $conn->prepare("UPDATE students SET name = ?, age = ? WHERE id = ?");
$stmt->bind_param("sii", $name, $age, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'student' => ['id' => $id, 'name' => $name, 'age' => $age]]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update student']);
}

$stmt->close();
$conn->close();
?>
