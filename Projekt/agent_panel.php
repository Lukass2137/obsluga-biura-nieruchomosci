<?php
require_once 'db.php';
require_once 'header.php';
requireRole(2);

// 1. Pobieramy oferty OCZEKUJĄCE (status = 1)
$stmtPending = $pdo->query("
    SELECT p.id, p.title, p.price, p.created_at, u.email, u.phone 
    FROM properties p 
    JOIN users u ON p.user_id = u.id 
    WHERE p.status_id = 1 
    ORDER BY p.created_at ASC
");
$pending = $stmtPending->fetchAll(PDO::FETCH_ASSOC);

// 2. Pobieramy oferty AKTYWNE (status = 2)
$stmtActive = $pdo->query("
    SELECT p.id, p.title, p.price, p.created_at, u.email, u.phone 
    FROM properties p 
    JOIN users u ON p.user_id = u.id 
    WHERE p.status_id = 2 
    ORDER BY p.created_at DESC
");
$active = $stmtActive->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .beautiful-panel { max-width: 1200px; margin: 40px auto; padding: 0 20px; display: flex; flex-direction: column; gap: 40px; }
    .beautiful-card { background: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0; overflow: hidden; }
    .beautiful-card-header { background: #f8fafc; padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
    .beautiful-card-header h2 { margin: 0; font-size: 1.25rem; color: #0f172a; font-weight: 600; }
    .badge-count { background: #3b82f6; color: white; padding: 4px 10px; border-radius: 20px; font-size: 0.85rem; font-weight: bold; }
    
    .beautiful-table { width: 100%; border-collapse: collapse; text-align: left; }
    .beautiful-table th { background-color: #f1f5f9; color: #475569; font-size: 0.75rem; text-transform: uppercase; padding: 16px 24px; font-weight: 600; border-bottom: 1px solid #e2e8f0; }
    .beautiful-table td { padding: 16px 24px; border-bottom: 1px solid #e2e8f0; color: #334155; font-size: 0.875rem; vertical-align: middle; }
    .beautiful-table tbody tr:hover { background-color: #f8fafc; }
    .beautiful-table tbody tr:last-child td { border-bottom: none; }
    
    .photo-gallery { display: flex; gap: 8px; flex-wrap: wrap; max-width: 180px; }
    .photo-thumb { width: 48px; height: 48px; object-fit: cover; border-radius: 6px; border: 1px solid #cbd5e1; transition: transform 0.2s ease; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
    .photo-thumb:hover { transform: scale(1.15); border-color: #3b82f6; }
    
    .btn-action { padding: 8px 14px; font-size: 0.85rem; font-weight: 500; border-radius: 6px; border: none; cursor: pointer; transition: background-color 0.2s ease; color: white; }
    .btn-accept { background-color: #10b981; } .btn-accept:hover { background-color: #059669; }
    .btn-reject { background-color: #ef4444; margin-left: 6px; } .btn-reject:hover { background-color: #dc2626; }
    .btn-delete { background-color: #475569; margin-left: 6px; } .btn-delete:hover { background-color: #334155; }
</style>

<div class="beautiful-panel">
    
    <div class="beautiful-card" style="border-left: 4px solid #f59e0b;">
        <div class="beautiful-card-header">
            <h2>Oczekujące na weryfikację</h2>
            <span class="badge-count" style="background: #f59e0b;"><?= count($pending) ?></span>
        </div>
        <div style="overflow-x: auto;">
            <table class="beautiful-table">
                <thead>
                    <tr>
                        <th>ID</th><th>Zdjęcia</th><th>Szczegóły oferty</th><th>Cena</th><th>Kontakt</th><th style="text-align: right;">Akcje</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pending)): ?>
                        <tr><td colspan="6" style="text-align: center; padding: 40px; color: #64748b;">Brak ofert oczekujących na weryfikację.</td></tr>
                    <?php else: ?>
                        <?php foreach ($pending as $p): 
                            $stmtPhotos = $pdo->prepare("SELECT filename FROM property_photos WHERE property_id = ?"); $stmtPhotos->execute([$p['id']]); $photos = $stmtPhotos->fetchAll(PDO::FETCH_COLUMN);
                        ?>
                        <tr>
                            <td style="font-weight: bold; color: #94a3b8;">#<?= $p['id'] ?></td>
                            <td>
                                <div class="photo-gallery">
                                    <?php foreach ($photos as $photo): ?>
                                        <a href="uploads/<?= htmlspecialchars($photo) ?>" target="_blank"><img src="uploads/<?= htmlspecialchars($photo) ?>" class="photo-thumb"></a>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td><strong style="color: #0f172a; font-size: 1rem;"><?= htmlspecialchars($p['title']) ?></strong><br><small style="color: #64748b;">Dodano: <?= date('d.m.Y', strtotime($p['created_at'])) ?></small></td>
                            <td style="font-weight: bold; color: #10b981;"><?= number_format($p['price'], 0, ',', ' ') ?> PLN</td>
                            <td>✉️ <?= htmlspecialchars($p['email']) ?><br>📞 <?= htmlspecialchars($p['phone']) ?></td>
                            <td style="text-align: right; white-space: nowrap;">
                                <button class="btn-action btn-accept action-btn" data-id="<?= $p['id'] ?>" data-action="accept">Zatwierdź</button>
                                <button class="btn-action btn-reject action-btn" data-id="<?= $p['id'] ?>" data-action="reject">Odrzuć</button>
                                <button class="btn-action btn-delete action-btn" data-id="<?= $p['id'] ?>" data-action="delete">Usuń</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="beautiful-card" style="border-left: 4px solid #10b981;">
        <div class="beautiful-card-header">
            <h2>Aktywne ogłoszenia (Widoczne na stronie)</h2>
            <span class="badge-count" style="background: #10b981;"><?= count($active) ?></span>
        </div>
        <div style="overflow-x: auto;">
            <table class="beautiful-table">
                <thead>
                    <tr>
                        <th>ID</th><th>Zdjęcia</th><th>Szczegóły oferty</th><th>Cena</th><th>Kontakt</th><th style="text-align: right;">Akcje</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($active)): ?>
                        <tr><td colspan="6" style="text-align: center; padding: 40px; color: #64748b;">Brak aktywnych ogłoszeń w systemie.</td></tr>
                    <?php else: ?>
                        <?php foreach ($active as $p): 
                            $stmtPhotos = $pdo->prepare("SELECT filename FROM property_photos WHERE property_id = ?"); $stmtPhotos->execute([$p['id']]); $photos = $stmtPhotos->fetchAll(PDO::FETCH_COLUMN);
                        ?>
                        <tr>
                            <td style="font-weight: bold; color: #94a3b8;">#<?= $p['id'] ?></td>
                            <td>
                                <div class="photo-gallery">
                                    <?php foreach ($photos as $photo): ?>
                                        <a href="uploads/<?= htmlspecialchars($photo) ?>" target="_blank"><img src="uploads/<?= htmlspecialchars($photo) ?>" class="photo-thumb"></a>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td><strong style="color: #0f172a; font-size: 1rem;"><a href="details.php?id=<?= $p['id'] ?>" target="_blank" style="color: #3b82f6; text-decoration: none;"><?= htmlspecialchars($p['title']) ?></a></strong><br><small style="color: #64748b;">Dodano: <?= date('d.m.Y', strtotime($p['created_at'])) ?></small></td>
                            <td style="font-weight: bold; color: #10b981;"><?= number_format($p['price'], 0, ',', ' ') ?> PLN</td>
                            <td>✉️ <?= htmlspecialchars($p['email']) ?><br>📞 <?= htmlspecialchars($p['phone']) ?></td>
                            <td style="text-align: right; white-space: nowrap;">
                                
                                <button class="btn-action btn-delete action-btn" data-id="<?= $p['id'] ?>" data-action="delete">Trwale Usuń</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>



<?php require_once 'footer.php'; ?>