<?php
require_once '../db.php';

$phrase = trim($_GET['phrase'] ?? '');
$category_id = (int)($_GET['category_id'] ?? 0);
$location = trim($_GET['location'] ?? '');
$max_price = (float)($_GET['max_price'] ?? 0);

$query = "
    SELECT p.id, p.title, p.price, p.location, c.name as category, ph.filename 
    FROM properties p
    JOIN categories c ON p.category_id = c.id
    LEFT JOIN property_photos ph ON p.id = ph.property_id AND ph.is_main = 1
    WHERE p.status_id = 2
";

$params = [];

if ($phrase !== '') {
    $query .= " AND (p.title LIKE ? OR p.description LIKE ?)";
    $params[] = "%$phrase%";
    $params[] = "%$phrase%";
}

if ($category_id > 0) {
    $query .= " AND p.category_id = ?";
    $params[] = $category_id;
}

if ($location !== '') {
    $query .= " AND p.location LIKE ?";
    $params[] = "%$location%";
}

if ($max_price > 0) {
    $query .= " AND p.price <= ?";
    $params[] = $max_price;
}

$query .= " ORDER BY p.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($properties)) {
    echo "<p style='grid-column: 1/-1; text-align: center; padding: 3rem; color: #64748b;'>Brak ofert spełniających podane kryteria wyszukiwania.</p>";
    exit;
}

foreach ($properties as $prop): 
?>
    <article class="property-card">
        <div class="card-media">
            <span class="card-badge"><?= htmlspecialchars($prop['category']) ?></span>
            <?php if ($prop['filename']): ?>
                <img src="uploads/<?= htmlspecialchars($prop['filename']) ?>" alt="Zdjęcie nieruchomości" class="property-img">
            <?php else: ?>
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #94a3b8; background-color: #f1f5f9;">Brak zdjęcia</div>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <div class="property-price"><?= number_format($prop['price'], 0, ',', ' ') ?> PLN</div>
            <a href="details.php?id=<?= $prop['id'] ?>" class="property-title"><?= htmlspecialchars($prop['title']) ?></a>
            <div class="property-location">📍 <?= htmlspecialchars($prop['location']) ?></div>
            <div class="card-footer">
                <a href="details.php?id=<?= $prop['id'] ?>" class="btn btn-primary" style="width: 100%;">Zobacz szczegóły</a>
            </div>
        </div>
    </article>
<?php 
endforeach; 
?>