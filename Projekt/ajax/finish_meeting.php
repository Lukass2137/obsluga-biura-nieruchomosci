<?php
require_once '../db.php';
require_once '../session.php';

if (getUserRole() == 1) exit;

$id = (int)$_POST['id'];
$stmt = $pdo->prepare("DELETE FROM meetings WHERE id = ?");
$stmt->execute([$id]);
echo json_encode(['success' => true]);
?>