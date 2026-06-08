<?php
require_once '../db.php';
require_once '../session.php';

header('Content-Type: application/json');

if (!isLoggedIn() || (getUserRole() != 2 && getUserRole() != 3)) {
    echo json_encode(['success' => false, 'message' => 'Brak uprawnień.']);
    exit;
}

$property_id = (int)($_POST['property_id'] ?? 0);
$new_status = (int)($_POST['new_status'] ?? 0);

if ($property_id > 0 && in_array($new_status, [2, 3, 4])) {
    $stmt = $pdo->prepare("UPDATE properties SET status_id = ? WHERE id = ?");
    if ($stmt->execute([$new_status, $property_id])) {
        echo json_encode(['success' => true, 'message' => 'Status oferty został zaktualizowany.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Wystąpił błąd podczas aktualizacji bazy danych.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Przesłano nieprawidłowe dane.']);
}
?>