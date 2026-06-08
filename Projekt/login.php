<?php
require_once 'db.php';
require_once 'session.php';

if (isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role_id'] = $user['role_id'];
        
        header("Location: index.php");
        exit;
    } else {
        $error = "Błędny email lub hasło.";
    }
}

require_once 'header.php';
?>

<main class="main-content" style="max-width: 500px; margin-top: 5rem; margin-bottom: 5rem;">
    <section class="search-section" style="margin-top: 0;">
        <h1 class="section-title" style="text-align: center; margin-bottom: 1.5rem;">Zaloguj się</h1>
        
        <?php if ($error): ?>
            <p style="color: #dc2626; font-weight: bold; text-align: center; margin-bottom: 1rem;"><?= $error ?></p>
        <?php endif; ?>
        
        <form method="post" style="display: flex; flex-direction: column; gap: 1.25rem;">
            <div class="form-group">
                <label>Adres e-mail</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Hasło</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="margin-top: 1rem; width: 100%;">Zaloguj się</button>
        </form>
        
        <p style="text-align: center; margin-top: 2rem;">
            Nie masz jeszcze konta? <a href="register.php" style="color: var(--brand-primary); font-weight: bold; text-decoration: none;">Zarejestruj się</a>
        </p>
    </section>
</main>

<?php require_once 'footer.php'; ?>