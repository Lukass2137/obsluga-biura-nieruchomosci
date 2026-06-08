<?php
// ajax/add_agent.php
require_once '../db.php';
require_once '../session.php';
header('Content-Type: application/json');

if (getUserRole() != 3) exit;

$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
$phone = preg_replace('/[^0-9]/', '', $_POST['phone']);
$pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("INSERT INTO users (role_id, email, phone, password) VALUES (2, ?, ?, ?)");
    $stmt->execute([$email, $phone, $pass]);
    echo json_encode(['success' => true, 'message' => 'Konto agenta zostało utworzone.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Ten adres email jest już zajęty.']);
}
?>