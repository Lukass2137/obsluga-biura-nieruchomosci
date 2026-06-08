<?php
require_once 'db.php';
require_once 'session.php';

if (isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone = preg_replace('/[^0-9]/', '', $_POST['phone']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Niepoprawny format adresu email.";
    } elseif (strlen($phone) < 9) {
        $error = "Numer telefonu musi mieć co najmniej 9 cyfr.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $error = "Ten adres email jest już zarejestrowany.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (role_id, email, phone, password) VALUES (1, ?, ?, ?)");
            $stmt->execute([$email, $phone, $hashed_password]);
            
            header("Location: login.php");
            exit;
        }
    }
}

require_once 'header.php';
?>

<main class="main-content" style="max-width: 500px; margin-top: 5rem; margin-bottom: 5rem;">
    <section class="search-section" style="margin-top: 0;">
        <h1 class="section-title" style="text-align: center; margin-bottom: 1.5rem;">Rejestracja konta</h1>
        
        <?php if ($error): ?>
            <p style="color: #dc2626; font-weight: bold; text-align: center; margin-bottom: 1rem;"><?= $error ?></p>
        <?php endif; ?>
        
        <form method="post" style="display: flex; flex-direction: column; gap: 1.25rem;">
            <div class="form-group">
                <label>Adres e-mail</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Numer telefonu</label>
                <input type="text" name="phone" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Hasło</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="margin-top: 1rem; width: 100%;">Utwórz konto</button>
        </form>
        
        <p style="text-align: center; margin-top: 2rem;">
            Masz już konto? <a href="login.php" style="color: var(--brand-primary); font-weight: bold; text-decoration: none;">Zaloguj się</a>
        </p>
    </section>
</main>

<?php require_once 'footer.php'; ?>