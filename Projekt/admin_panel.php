<?php
require_once 'db.php';
require_once 'header.php';
requireRole(3);

$stmt = $pdo->query("SELECT u.id, u.email, u.phone, r.name as role FROM users u JOIN roles r ON u.role_id = r.id WHERE u.id != " . $_SESSION['user_id']);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .admin-container {
        display: flex;
        flex-direction: column;
        gap: 24px;
        margin-top: 1rem;
    }

    .admin-card {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06);
        border: 1px solid #e5e7eb;
        padding: 24px;
        overflow-x: auto;
    }

    .admin-card h2 {
        font-size: 1.125rem;
        font-weight: 600;
        color: #111827;
        margin-bottom: 20px;
    }

    .custom-agent-form {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        align-items: flex-end;
    }

    .custom-agent-form .form-group {
        flex: 1;
        min-width: 150px;
        max-width: 180px;
        margin-bottom: 0;
    }

    .custom-agent-form label {
        display: block;
        font-size: 0.85rem;
        color: #374151;
        font-weight: 500;
        margin-bottom: 4px;
    }

    .custom-agent-form .form-control {
        width: 100%;
        background-color: #f9fafb;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        padding: 7px 10px;
        font-size: 0.85rem;
        margin-bottom: 0;
        transition: all 0.2s ease;
    }

    .custom-agent-form .form-control:focus {
        background-color: #ffffff;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        outline: none;
    }

    .custom-agent-form .btn {
        height: 33px;
        padding: 0 15px;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 600;
        white-space: nowrap;
    }

    /* Styl nowoczesnej tabeli */
    .admin-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        text-align: left;
    }

    .admin-table th {
        background-color: #f9fafb;
        color: #6b7280;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 10px 14px;
        border-bottom: 1px solid #e5e7eb;
        border-top: 1px solid #e5e7eb;
        font-weight: 600;
    }

    .admin-table th:first-child {
        border-top-left-radius: 8px;
        border-left: 1px solid #e5e7eb;
    }

    .admin-table th:last-child {
        border-top-right-radius: 8px;
        border-right: 1px solid #e5e7eb;
    }

    .admin-table td {
        padding: 12px 14px;
        border-bottom: 1px solid #e5e7eb;
        color: #374151;
        font-size: 0.85rem;
        vertical-align: middle;
    }

    .admin-table tbody tr {
        transition: background-color 0.15s ease;
    }

    .admin-table tbody tr:hover {
        background-color: #f9fafb;
    }

    .role-badge {
        background-color: #ecfdf5;
        color: #059669;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
    }

    .btn-danger {
        background-color: #fee2e2;
        color: #991b1b;
        padding: 6px 12px;
        font-size: 0.8rem;
        font-weight: 500;
        border: none;
        cursor: pointer;
        border-radius: 6px;
        transition: all 0.2s ease;
    }

    .btn-danger:hover {
        background-color: #fca5a5;
        color: #7f1d1d;
    }

    .text-right {
        text-align: right;
    }

    .admin-msg-box {
        margin-bottom: 15px;
        font-weight: 500;
        font-size: 0.85rem;
    }
</style>

<main class="main-content">
    <h1 class="section-title">Panel Administratora</h1>

    <div class="admin-container">
        <section class="admin-card">
            <h2>Dodaj nowego Agenta</h2>
            <div id="admin-msg" class="admin-msg-box"></div>
            
            <form id="addAgentForm" class="custom-agent-form">
                <div class="form-group">
                    <label>Adres e-mail</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Telefon</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Hasło początkowe</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Utwórz konto</button>
            </form>
        </section>

        <section class="admin-card">
            <h2>Zarejestrowani użytkownicy</h2>
            
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Adres e-mail</th>
                        <th>Telefon</th>
                        <th>Rola</th>
                        <th class="text-right">Akcje</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= htmlspecialchars($u['phone']) ?></td>
                        <td>
                            <span class="role-badge">
                                <?= $u['role'] ?>
                            </span>
                        </td>
                        <td class="text-right">
                            <button class="btn btn-danger del-user" data-id="<?= $u['id'] ?>">Usuń konto</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </div>
</main>

<script src="js/admin.js"></script>

<?php require_once 'footer.php'; ?>