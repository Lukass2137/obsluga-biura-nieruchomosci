<?php
require_once 'session.php';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DobryKwadrat - Biuro Nieruchomości</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="nav-container">
            <a href="index.php" class="logo">🏠 Dobry<span>Kwadrat</span></a>
            <nav class="main-nav">
                <a href="index.php" class="nav-link">Przeglądaj oferty</a>
                <?php if (isLoggedIn()): ?>
                    <?php if (getUserRole() == 1 || getUserRole() == 2): ?>
                        <a href="add_property.php" class="nav-link">Dodaj ogłoszenie</a>
                        <a href="my_meetings.php" class="nav-link"><?= getUserRole() == 1 ? 'Moje spotkania' : 'Harmonogram spotkań' ?></a>
                    <?php endif; ?>
                    <?php if (getUserRole() == 2): ?>
                        <a href="agent_panel.php" class="nav-link">Akceptacja ofert</a>
                    <?php endif; ?>
                    <?php if (getUserRole() == 3): ?>
                        <a href="admin_panel.php" class="nav-link">Panel Administratora</a>
                    <?php endif; ?>
                    <a href="profile.php" class="nav-link">Ustawienia</a>
                    <a href="logout.php" class="btn btn-outline">Wyloguj się</a>
                <?php else: ?>
                    <a href="login.php" class="nav-link">Zaloguj się</a>
                    <a href="register.php" class="btn btn-primary">Zarejestruj się</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>