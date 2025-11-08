<?php
require 'db_connect.php';

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? 0;

if (!$id) {
  http_response_code(400);
  echo json_encode(["error" => "Invalid ID."]);
  exit;
}

$stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
$stmt->execute([$id]);

echo json_encode(["success" => true]);
