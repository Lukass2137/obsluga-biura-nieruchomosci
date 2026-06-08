<?php
require_once 'db.php';
require_once 'header.php';

$id = (int)($_GET['id'] ?? 0);

if ($id === 0) {
    echo "<main class='main-content'><div class='admin-card' style='padding: 40px; text-align: center;'><h1>Nie znaleziono oferty.</h1><a href='index.php' class='btn btn-primary' style='margin-top: 20px;'>Wróć do strony głównej</a></div></main>";
    require_once 'footer.php';
    exit;
}

$stmt = $pdo->prepare("
    SELECT p.*, c.name as category 
    FROM properties p
    JOIN categories c ON p.category_id = c.id
    WHERE p.id = ? AND p.status_id = 2
");
$stmt->execute([$id]);
$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$property) {
    echo "<main class='main-content'><div class='admin-card' style='padding: 40px; text-align: center;'><h1>Oferta nie istnieje lub nie została jeszcze zaakceptowana.</h1><a href='index.php' class='btn btn-primary' style='margin-top: 20px;'>Wróć do strony głównej</a></div></main>";
    require_once 'footer.php';
    exit;
}

$stmtPhotos = $pdo->prepare("SELECT filename FROM property_photos WHERE property_id = ? ORDER BY is_main DESC");
$stmtPhotos->execute([$id]);
$photos = $stmtPhotos->fetchAll(PDO::FETCH_COLUMN);

$stmtAgents = $pdo->query("SELECT id, email FROM users WHERE role_id = 2");
$agents = $stmtAgents->fetchAll(PDO::FETCH_ASSOC);

$times = ['09:00', '09:45', '10:30', '11:15', '12:00', '12:45', '13:30', '14:15', '15:00', '15:45', '16:30'];
?>

<style>
    /* Nowoczesna, czysta oprawa wizualna dla karty szczegółów */
    .details-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        font-family: Arial, sans-serif;
    }

    .details-main {
        flex: 2;
        min-width: 300px;
    }

    .details-sidebar {
        flex: 1;
        min-width: 300px;
    }

    .main-image-box {
        width: 100%;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
        margin-bottom: 15px;
        background: #f1f5f9;
    }

    .main-image {
        width: 100%;
        height: auto;
        max-height: 500px;
        object-fit: cover;
        display: block;
    }

    .no-image-box {
        width: 100%;
        height: 350px;
        background: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: #64748b;
        font-weight: 600;
        font-size: 1.1rem;
    }

    .thumbs-gallery {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        padding-bottom: 8px;
    }

    .thumb-image {
        height: 80px;
        width: 120px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #e2e8f0;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
    }

    .thumb-image:hover {
        transform: scale(1.04);
        border-color: #3498db;
    }

    .property-header {
        margin-top: 25px;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 20px;
    }

    .property-title {
        font-size: 2.25rem;
        color: #0f172a;
        font-weight: 700;
        margin-bottom: 12px;
        line-height: 1.25;
    }

    .property-price {
        font-size: 1.85rem;
        color: #10b981;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .meta-info {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 15px;
    }

    .meta-item {
        background: #f8fafc;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.9rem;
        color: #475569;
        border: 1px solid #e2e8f0;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .meta-item strong {
        color: #0f172a;
    }

    .property-description {
        margin-top: 30px;
        background: #ffffff;
        padding: 30px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }

    .property-description h3 {
        font-size: 1.25rem;
        color: #0f172a;
        margin-bottom: 15px;
        font-weight: 600;
    }

    .property-description p {
        color: #334155;
        line-height: 1.8;
        font-size: 1rem;
    }

    /* Karta Panelu Rezerwacji (Sidebar) */
    .sidebar-card {
        background: #ffffff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.02);
        border: 1px solid #e2e8f0;
        position: sticky;
        top: 30px;
    }

    .sidebar-card h3 {
        font-size: 1.25rem;
        color: #0f172a;
        font-weight: 600;
        margin-bottom: 20px;
        border-bottom: 2px solid #f1f5f9;
        padding-bottom: 12px;
    }

    .sidebar-card label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 6px;
        margin-top: 16px;
    }

    .sidebar-card .form-control {
        width: 100%;
        background-color: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 0.9rem;
        color: #0f172a;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }

    .sidebar-card .form-control:focus {
        background-color: #ffffff;
        border-color: #3498db;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.15);
        outline: none;
    }

    .sidebar-card .btn-submit {
        width: 100%;
        background-color: #3498db;
        color: white;
        padding: 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        border: none;
        cursor: pointer;
        margin-top: 25px;
        transition: background-color 0.2s ease;
    }

    .sidebar-card .btn-submit:hover {
        background-color: #2980b9;
    }

    .sidebar-card .btn-login {
        display: block;
        text-align: center;
        background-color: #3498db;
        color: white;
        padding: 12px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        margin-top: 15px;
        transition: background-color 0.2s ease;
    }

    .sidebar-card .btn-login:hover {
        background-color: #2980b9;
    }
</style>

<div class="details-container">
    <div class="details-main">
        <?php if (!empty($photos)): ?>
            <div class="main-image-box">
    <img src="uploads/<?= htmlspecialchars($photos[0]) ?>" alt="Zdjęcie główne" class="main-image" id="main-image">
</div>
            <?php if (count($photos) > 1): ?>
                <div class="thumbs-gallery">
                    <?php for ($i = 1; $i < count($photos); $i++): ?>
                        <img src="uploads/<?= htmlspecialchars($photos[$i]) ?>" alt="Zdjęcie nieruchomości" class="thumb-image">
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="no-image-box">
                🏠 Brak zdjęć dla tego ogłoszenia
            </div>
        <?php endif; ?>

        <div class="property-header">
            <h1 class="property-title"><?= htmlspecialchars($property['title']) ?></h1>
            <div class="property-price">
                <?= number_format($property['price'], 0, ',', ' ') ?> PLN
            </div>
            
            <div class="meta-info">
                <div class="meta-item">📍 <strong>Lokalizacja:</strong> <?= htmlspecialchars($property['location']) ?></div>
                <div class="meta-item">🏠 <strong>Kategoria:</strong> <?= htmlspecialchars($property['category']) ?></div>
            </div>
        </div>
        
        <div class="property-description">
            <h3>Opis nieruchomości</h3>
            <p><?= nl2br(htmlspecialchars($property['description'])) ?></p>
        </div>
    </div>

    <div class="details-sidebar">
        <div class="sidebar-card">
            <h3>Umów spotkanie z agentem</h3>
            
            <?php if (isLoggedIn()): ?>
                <div id="booking-message" style="margin-bottom: 1rem; font-weight: bold; text-align: center;"></div>
                
                <form id="bookingForm" style="box-shadow: none; padding: 0; margin: 0;">
                    <label>Wybierz agenta:</label>
                    <select name="agent_id" class="form-control" required>
                        <?php foreach ($agents as $agent): ?>
                            <option value="<?= $agent['id'] ?>"><?= htmlspecialchars($agent['email']) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label>Wybierz datę:</label>
                    <input type="date" name="meeting_date" class="form-control" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>

                    <label>Wybierz godzinę:</label>
                    <select name="meeting_time" class="form-control" required>
                        <?php foreach ($times as $time): ?>
                            <option value="<?= $time ?>"><?= $time ?></option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit" class="btn-submit" id="bookBtn">Zarezerwuj termin</button>
                </form>
            <?php else: ?>
                <p style="margin-top: 1rem; color: #dc2626; font-size: 0.9rem; line-height: 1.5; text-align: center;">
                    Zaloguj się, aby odblokować możliwość bezpośredniego umawiania spotkań z naszymi agentami.
                </p>
                <a href="login.php" class="btn-login">Przejdź do logowania</a>
            <?php endif; ?>
        </div>
    </div>
</div>
<script>
/**
 * Interaktywna Galeria DobryKwadrat
 * Zmienia główne zdjęcie po kliknięciu miniatury.
 */
document.addEventListener("DOMContentLoaded", () => {
    // 1. Definiujemy kluczowe elementy (muszą mieć te ID/klasy w HTML)
    const container = document.querySelector(".thumbs-gallery"); // Kontener miniatur
    const mainPhoto = document.getElementById("main-image");      // Duże zdjęcie u góry

    // 2. Weryfikujemy, czy elementy galerii istnieją na tej stronie
    if (!container || !mainPhoto) return; 

    // 3. Dodajemy nasłuchiwanie kliknięć tylko wewnątrz galerii miniatur
    container.addEventListener("click", (event) => {
        // Interesują nas tylko kliknięcia w obrazki z klasą .thumb-image
        const clickedThumb = event.target.closest(".thumb-image"); //

        // Jeśli kliknięto w tło galerii, a nie w zdjęcie, nic nie rób
        if (!clickedThumb) return; 

        // 4. Logika zamiany zdjęć:
        // Pobieramy źródło klikniętej miniatury
        const newSrc = clickedThumb.getAttribute("src"); //

        // Ustawiamy je jako źródło dla dużego zdjęcia
        mainPhoto.setAttribute("src", newSrc); //

        // 5. Dodajemy subtelną animację (płynne przejście)
        //
        mainPhoto.style.opacity = '0'; // Najpierw ukrywamy
        
        // Czekamy ułamek sekundy i pokazujemy z powrotem
        setTimeout(() => {
            mainPhoto.style.transition = 'opacity 0.3s ease-in-out'; //
            mainPhoto.style.opacity = '1'; //
        }, 50); 
    });
});
</script>

<?php if (isLoggedIn()): ?>
    <script src="js/book_meeting.js"></script>
<?php endif; ?>

<?php require_once 'footer.php'; ?>