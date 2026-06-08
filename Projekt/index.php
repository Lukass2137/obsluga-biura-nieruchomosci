<?php
require_once 'db.php';
require_once 'header.php';

$stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="hero-section">
    <div class="hero-container">
        <h1 class="hero-title">Znajdź swoje miejsce na ziemi z DobryKwadrat</h1>
        <p class="hero-subtitle">Najlepsze, zweryfikowane oferty nieruchomości w całym kraju. Bezpieczeństwo i pewność transakcji.</p>
    </div>
</section>

<main class="main-content">
    <section class="search-section">
        <form id="searchForm" class="search-form">
            <div class="form-group">
                <label>Słowo kluczowe</label>
                <input type="text" name="phrase" class="form-control" placeholder="np. luksusowy apartament">
            </div>
            <div class="form-group">
                <label>Typ nieruchomości</label>
                <select name="category_id" class="form-control">
                    <option value="0">Wszystkie typy</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Lokalizacja</label>
                <input type="text" name="location" class="form-control" placeholder="np. Warszawa Śródmieście">
            </div>
            <div class="form-group">
                <label>Maksymalna cena</label>
                <input type="number" name="max_price" class="form-control" placeholder="Dowolna cena">
            </div>
        </form>
    </section>

    <section>
        <h2 class="section-title">Najnowsze ogłoszenia</h2>
        <div id="results" class="property-grid"></div>
    </section>
</main>

<script src="js/search.js"></script>

<?php require_once 'footer.php'; ?>