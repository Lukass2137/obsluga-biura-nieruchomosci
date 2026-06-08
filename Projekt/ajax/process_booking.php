<?php
require_once '../db.php';
require_once '../session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Zaloguj się, aby umówić spotkanie.']);
    exit;
}

$agent_id = (int)($_POST['agent_id'] ?? 0);
$meeting_date = $_POST['meeting_date'] ?? '';
$meeting_time = $_POST['meeting_time'] ?? '';
$user_id = $_SESSION['user_id'];

if ($agent_id <= 0 || empty($meeting_date) || empty($meeting_time)) {
    echo json_encode(['success' => false, 'message' => 'Wypełnij wszystkie pola formularza.']);
    exit;
}

$datetime_string = $meeting_date . ' ' . $meeting_time . ':00';

$stmtCheck = $pdo->prepare("SELECT id FROM meetings WHERE agent_id = ? AND meeting_date = ? AND status != 'anulowane'");
$stmtCheck->execute([$agent_id, $datetime_string]);

if ($stmtCheck->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Ten termin u wybranego agenta jest już zajęty. Wybierz inną godzinę.']);
    exit;
}

$stmtInsert = $pdo->prepare("INSERT INTO meetings (user_id, agent_id, meeting_date) VALUES (?, ?, ?)");
if ($stmtInsert->execute([$user_id, $agent_id, $datetime_string])) {
    echo json_encode(['success' => true, 'message' => 'Spotkanie zostało pomyślnie zarezerwowane!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Wystąpił błąd podczas rezerwacji.']);
}
?>