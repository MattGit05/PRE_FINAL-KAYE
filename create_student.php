<?php
require 'db_connect.php';

$data = json_decode(file_get_contents("php://input"), true);
$name = trim($data['name'] ?? '');
$age = trim($data['age'] ?? '');

if ($name === '' || $age === '' < 6) {
  http_response_code(400);
  echo json_encode(["error" => "Invalid input."]);
  exit;
}

$stmt = $pdo->prepare("SELECT id FROM students WHERE name = ?");
$stmt->execute([$name]);
if ($stmt->fetch()) {
  http_response_code(400);
  echo json_encode(["error" => "Email already exists."]);
  exit;
}


$stmt = $pdo->prepare("INSERT INTO users (name, age) VALUES (?, ?, )");
$stmt->execute([$name, $age]);

echo json_encode(["success" => true]);
