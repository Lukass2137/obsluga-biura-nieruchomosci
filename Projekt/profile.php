<?php
require_once 'db.php';
require_once 'header.php';
requireLogin();
?>

<main class="main-content" style="max-width: 600px; margin: 40px auto;">
    <section class="admin-card">
        <h2 style="border-bottom: 2px solid #f1f5f9; padding-bottom: 10px;">Ustawienia konta - Zmiana hasła</h2>
        
        <div id="pwd-message" style="margin-bottom: 15px; font-weight: bold; text-align: center;"></div>

        <form id="passwordForm" style="display: flex; flex-direction: column; gap: 15px; margin-top: 20px;">
            <div class="form-group">
                <label style="font-weight: bold; color: #374151; margin-bottom: 5px; display: block;">Aktualne hasło:</label>
                <input type="password" name="old_password" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label style="font-weight: bold; color: #374151; margin-bottom: 5px; display: block;">Nowe hasło:</label>
                <input type="password" name="new_password" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary" id="pwdBtn" style="margin-top: 10px; padding: 12px; font-size: 16px;">Zmień hasło</button>
        </form>
    </section>
</main>

<script src="js/profile.js"></script>
<?php require_once 'footer.php'; ?>