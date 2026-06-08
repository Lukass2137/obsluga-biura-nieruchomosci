<?php
require_once '../db.php';
require_once '../session.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Błąd autoryzacji.']);
    exit;
}

$old = $_POST['old_password'] ?? '';
$new = $_POST['new_password'] ?? '';

if (empty($old) || empty($new)) {
    echo json_encode(['success' => false, 'message' => 'Wypełnij wszystkie pola.']);
    exit;
}

$stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if ($user && password_verify($old, $user['password'])) {
    $hash = password_hash($new, PASSWORD_DEFAULT);
    $upd = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
    $upd->execute([$hash, $_SESSION['user_id']]);
    echo json_encode(['success' => true, 'message' => 'Hasło zostało zmienione.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Błędne aktualne hasło.']);
}
?>