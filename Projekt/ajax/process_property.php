<?php
require_once '../db.php';
require_once '../session.php';

header('Content-Type: application/json');


if (!isLoggedIn() || (getUserRole() != 2 && getUserRole() != 3)) {
    echo json_encode(['success' => false, 'message' => 'Brak uprawnień.']);
    exit;
}

$id = (int)$_POST['id'];
$action = $_POST['action'] ?? '';

if ($id <= 0 || empty($action)) {
    echo json_encode(['success' => false, 'message' => 'Przesłano błędne dane.']);
    exit;
}

try {
    if ($action === 'delete') {
        
        $stmtPhotos = $pdo->prepare("SELECT filename FROM property_photos WHERE property_id = ?");
        $stmtPhotos->execute([$id]);
        $photos = $stmtPhotos->fetchAll(PDO::FETCH_COLUMN);
        
        
        foreach ($photos as $photo) {
            $path = '../uploads/' . $photo;
            if (file_exists($path)) {
                unlink($path); 
            }
        }

        
        $stmt = $pdo->prepare("DELETE FROM properties WHERE id = ?");
        $stmt->execute([$id]);

        echo json_encode(['success' => true, 'message' => 'Oferta została usunięta.']);
    } else {
        // Akceptacja (2) lub Odrzucenie (3)
        $status_id = ($action === 'accept') ? 2 : 3;
        $stmt = $pdo->prepare("UPDATE properties SET status_id = ? WHERE id = ?");
        $stmt->execute([$status_id, $id]);

        echo json_encode(['success' => true, 'message' => 'Status został zaktualizowany.']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Błąd bazy danych: ' . $e->getMessage()]);
}
?>