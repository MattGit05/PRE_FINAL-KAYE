<?php
require 'db_connect.php';

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? 0;
$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

if (!$id || $name === '' || $email === '') {
  http_response_code(400);
  echo json_encode(["error" => "Invalid input."]);
  exit;
}

// Check if email already exists (for another user)
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
$stmt->execute([$email, $id]);
if ($stmt->fetch()) {
  http_response_code(400);
  echo json_encode(["error" => "Email already exists."]);
  exit;
}

if ($password) {
  $hash = password_hash($password, PASSWORD_DEFAULT);
  $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, password=? WHERE id=?");
  $stmt->execute([$name, $email, $hash, $id]);
} else {
  $stmt = $pdo->prepare("UPDATE users SET name=?, email=? WHERE id=?");
  $stmt->execute([$name, $email, $id]);
}

echo json_encode(["success" => true]);
