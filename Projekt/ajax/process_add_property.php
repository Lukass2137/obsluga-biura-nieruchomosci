<?php
require_once '../db.php';
require_once '../session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Brak autoryzacji.']);
    exit;
}

$title = trim($_POST['title'] ?? '');
$category_id = (int)($_POST['category_id'] ?? 0);
$location = trim($_POST['location'] ?? '');
$price = (float)($_POST['price'] ?? 0);
$description = trim($_POST['description'] ?? '');
$user_id = $_SESSION['user_id'];
$role_id = getUserRole();

$status_id = ($role_id == 2 || $role_id == 3) ? 2 : 1;

if (empty($title) || empty($location) || $price <= 0 || empty($description) || $category_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Wypełnij poprawnie wszystkie pola.']);
    exit;
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("INSERT INTO properties (user_id, category_id, status_id, title, description, price, location) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $category_id, $status_id, $title, $description, $price, $location]);
    $property_id = $pdo->lastInsertId();

    if (!empty($_FILES['photos']['name'][0])) {
        $upload_dir = '../uploads/';
        $allowed_types = ['jpg', 'jpeg', 'png', 'webp'];

        foreach ($_FILES['photos']['tmp_name'] as $key => $tmp_name) {
            $file_name = $_FILES['photos']['name'][$key];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (in_array($file_ext, $allowed_types) && $_FILES['photos']['error'][$key] === UPLOAD_ERR_OK) {
                $new_name = uniqid('img_', true) . '.' . $file_ext;
                $destination = $upload_dir . $new_name;

                if (move_uploaded_file($tmp_name, $destination)) {
                    $is_main = ($key === 0) ? 1 : 0;
                    $stmt_photo = $pdo->prepare("INSERT INTO property_photos (property_id, filename, is_main) VALUES (?, ?, ?)");
                    $stmt_photo->execute([$property_id, $new_name, $is_main]);
                }
            }
        }
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Oferta została dodana i oczekuje na akceptację agenta.']);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Błąd bazy danych: ' . $e->getMessage()]);
}
?>