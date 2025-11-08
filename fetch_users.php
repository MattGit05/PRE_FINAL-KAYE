<?php
require 'db_connect.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $stmt = $pdo->query("SELECT id, name, email, created_at FROM users ORDER BY id DESC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($users ?: []);
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
