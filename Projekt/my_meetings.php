<?php
require_once 'db.php';
require_once 'header.php';
requireLogin();

$role = getUserRole();
$user_id = $_SESSION['user_id'];


if ($role == 1) {
    $stmt = $pdo->prepare("SELECT m.id, m.meeting_date, m.status, u.email as contact_email, u.phone FROM meetings m JOIN users u ON m.agent_id = u.id WHERE m.user_id = ? ORDER BY m.meeting_date ASC");
} else {
    $stmt = $pdo->prepare("SELECT m.id, m.meeting_date, m.status, u.email as contact_email, u.phone FROM meetings m JOIN users u ON m.user_id = u.id WHERE m.agent_id = ? ORDER BY m.meeting_date ASC");
}

$stmt->execute([$user_id]);
$all_meetings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Zostawiamy tylko spotkania zaplanowane (odrzucamy historię)
$upcoming = [];

foreach ($all_meetings as $m) {
    if ($m['status'] === 'zaplanowane') {
        $upcoming[] = $m;
    }
}
?>

<style>
    .meetings-panel {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
        display: flex;
        flex-direction: column;
        gap: 35px;
        font-family: Arial, sans-serif;
    }
    .meetings-card {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }
    .meetings-card-header {
        background: #f8fafc;
        padding: 20px 24px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .meetings-card-header h2 {
        margin: 0;
        font-size: 1.15rem;
        color: #0f172a;
        font-weight: 600;
    }
    .badge-count {
        background: #64748b;
        color: white;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: bold;
    }
    .meetings-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }
    .meetings-table th {
        background-color: #f1f5f9;
        color: #475569;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 16px 24px;
        font-weight: 600;
        border-bottom: 1px solid #e2e8f0;
    }
    .meetings-table td {
        padding: 16px 24px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
        font-size: 0.875rem;
        vertical-align: middle;
    }
    .meetings-table tbody tr:hover {
        background-color: #f8fafc;
    }
    .meetings-table tbody tr:last-child td {
        border-bottom: none;
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
    }
    .status-planned { background-color: #e0f2fe; color: #0284c7; }

    .btn-action-done {
        background-color: #059669;
        color: white;
        padding: 8px 14px;
        font-size: 0.8rem;
        font-weight: 600;
        border: none;
        cursor: pointer;
        border-radius: 6px;
        transition: background-color 0.2s ease;
    }
    .btn-action-done:hover { background-color: #047857; }
    .text-right { text-align: right; }
</style>

<div class="meetings-panel">
    
    <div class="meetings-card" style="border-left: 4px solid #0284c7;">
        <div class="meetings-card-header">
            <h2>🗓️ Nadchodzące spotkania</h2>
            <span class="badge-count" style="background-color: #0284c7;"><?= count($upcoming) ?></span>
        </div>
        
        <div style="overflow-x: auto;">
            <table class="meetings-table">
                <thead>
                    <tr>
                        <th>Data i godzina</th>
                        <th><?= $role == 1 ? 'Agent (Kontakt)' : 'Klient (Kontakt)' ?></th>
                        <th>Status</th>
                        <?php if ($role != 1): ?><th class="text-right">Akcje</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($upcoming)): ?>
                        <tr>
                            <td colspan="<?= $role == 1 ? '3' : '4' ?>" style="text-align: center; padding: 40px; color: #64748b;">
                                Brak zaplanowanych spotkań.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($upcoming as $m): ?>
                        <tr>
                            <td style="font-weight: 600; color: #0f172a;">
                                📅 <?= date('d.m.Y H:i', strtotime($m['meeting_date'])) ?>
                            </td>
                            <td>
                                <div style="font-weight: 500; color: #334155; margin-bottom: 4px;">
                                    ✉️ <?= htmlspecialchars($m['contact_email']) ?>
                                </div>
                                <div style="color: #64748b; font-size: 0.85rem;">
                                    📞 <?= htmlspecialchars($m['phone']) ?>
                                </div>
                            </td>
                            <td>
                                <span class="status-badge status-planned">Zaplanowane</span>
                            </td>
                            <?php if ($role != 1): ?>
                            <td class="text-right">
                                <button class="btn-action-done mark-done" data-id="<?= $m['id'] ?>">Odznacz jako odbyte</button>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php if ($role != 1): ?>
<script>
document.querySelectorAll('.mark-done').forEach(btn => {
    btn.addEventListener('click', function() {
        let fd = new FormData();
        fd.append('id', this.dataset.id);
        fetch('ajax/finish_meeting.php', { method: 'POST', body: fd })
        .then(() => location.reload());
    });
});
</script>
<?php endif; ?>

<?php require_once 'footer.php'; ?>