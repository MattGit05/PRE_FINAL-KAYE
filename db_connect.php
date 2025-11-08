<?php
$host = '127.0.0.1';
$db   = 'user_management';
$user = 'root';   // Default for XAMPP
$pass = '';       // Default password (empty)
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
  $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
  exit('Database connection failed: ' . $e->getMessage());
}
