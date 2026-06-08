<?php
$host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'nieruchomosci_app';

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8 COLLATE utf8_polish_ci");
    $pdo->exec("USE `$db_name`");

    $pdo->exec("CREATE TABLE IF NOT EXISTS roles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL UNIQUE
    )");

    $pdo->exec("INSERT IGNORE INTO roles (name) VALUES ('User'), ('Agent'), ('Admin')");

    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        role_id INT NOT NULL DEFAULT 1,
        email VARCHAR(255) NOT NULL UNIQUE,
        phone VARCHAR(20) NOT NULL,
        password VARCHAR(255) NOT NULL,
        FOREIGN KEY (role_id) REFERENCES roles(id)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL UNIQUE
    )");

    $pdo->exec("INSERT IGNORE INTO categories (name) VALUES ('Mieszkanie'), ('Dom'), ('Działka'), ('Lokal')");

    $pdo->exec("CREATE TABLE IF NOT EXISTS property_status (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL UNIQUE
    )");

    $pdo->exec("INSERT IGNORE INTO property_status (name) VALUES ('oczekuje'), ('zaakceptowana'), ('odrzucona'), ('sprzedana')");

    $pdo->exec("CREATE TABLE IF NOT EXISTS properties (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        category_id INT NOT NULL,
        status_id INT NOT NULL DEFAULT 1,
        title VARCHAR(255) NOT NULL,
        description TEXT NOT NULL,
        price DECIMAL(10, 2) NOT NULL,
        location VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (category_id) REFERENCES categories(id),
        FOREIGN KEY (status_id) REFERENCES property_status(id)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS property_photos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        property_id INT NOT NULL,
        filename VARCHAR(255) NOT NULL,
        is_main BOOLEAN DEFAULT FALSE,
        FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS meetings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        agent_id INT NOT NULL,
        meeting_date DATETIME NOT NULL,
        status ENUM('zaplanowane', 'odbyte', 'anulowane') DEFAULT 'zaplanowane',
        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (agent_id) REFERENCES users(id)
    )");

    $stmtAdmin = $pdo->query("SELECT COUNT(*) FROM users WHERE role_id = 3");
    if ($stmtAdmin->fetchColumn() == 0) {
        $admin_email = 'admin@dobrykwadrat.pl';
        $admin_phone = '000000000';
        $admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
        
        $stmtInsertAdmin = $pdo->prepare("INSERT INTO users (role_id, email, phone, password) VALUES (3, ?, ?, ?)");
        $stmtInsertAdmin->execute([$admin_email, $admin_phone, $admin_pass]);
    }

} catch (PDOException $e) {
    die("Błąd bazy danych: " . $e->getMessage());
}
?>