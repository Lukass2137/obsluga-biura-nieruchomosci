<?php
// ajax/delete_user.php
require_once '../db.php';
require_once '../session.php';
header('Content-Type: application/json');

if (getUserRole() != 3) exit;

$id = (int)$_POST['id'];
$pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
echo json_encode(['success' => true]);
?>