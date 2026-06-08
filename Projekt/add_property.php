<?php
require_once 'db.php';
require_once 'header.php';
requireLogin();

$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="main-content">
    <section class="admin-card" style="max-width: 800px; margin: 0 auto;">
        <h1 class="section-title">Dodaj nowe ogłoszenie</h1>
        
        <div id="form-message" style="margin-bottom: 15px; font-weight: bold; text-align: center;"></div>
        
        <form id="addPropertyForm" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 15px;">
            <div class="form-group">
                <label style="font-weight: bold;">Tytuł</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            
            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                <div class="form-group" style="flex: 1;">
                    <label style="font-weight: bold;">Cena (PLN)</label>
                    <input type="number" name="price" class="form-control" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label style="font-weight: bold;">Kategoria</label>
                    <select name="category_id" class="form-control">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label style="font-weight: bold;">Lokalizacja</label>
                <input type="text" name="location" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label style="font-weight: bold;">Opis</label>
                <textarea name="description" class="form-control" rows="5" required></textarea>
            </div>

            <div class="form-group" style="background: #f8fafc; padding: 15px; border: 1px dashed #cbd5e1; border-radius: 8px;">
                <label style="font-weight: bold; display: block; margin-bottom: 10px;">Zdjęcia nieruchomości (możesz zaznaczyć kilka plików naraz)</label>
                <input type="file" name="photos[]" class="form-control" multiple accept="image/jpeg, image/png, image/webp" style="background: transparent; border: none; padding: 0;">
            </div>

            <button type="submit" id="submitBtn" class="btn btn-primary" style="padding: 12px; font-size: 16px; margin-top: 10px;">Dodaj ofertę</button>
        </form>
    </section>
</main>

<script src="js/add_property.js"></script>

<?php require_once 'footer.php'; ?>