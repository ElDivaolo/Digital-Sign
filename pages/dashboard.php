<?php
require __DIR__ . '/../includes/auth.php';
$user = require_login();
$id = (int) $user['id'];

$count = fn(string $sql) => (int) query($sql, [$id])->fetchColumn();
$stats = [
    ['Total Dokumen', $count('SELECT COUNT(*) FROM documents WHERE user_id = ?'), 'file-earmark-text'],
    ['Ditandatangani', $count('SELECT COUNT(*) FROM documents WHERE user_id = ? AND signed_at IS NOT NULL'), 'pen'],
    ['Verifikasi Berhasil', $count('SELECT COUNT(*) FROM verifications WHERE user_id = ? AND is_valid = 1'), 'patch-check'],
    ['Verifikasi Gagal', $count('SELECT COUNT(*) FROM verifications WHERE user_id = ? AND is_valid = 0'), 'x-octagon'],
];
$activities = query('SELECT * FROM activity_logs WHERE user_id = ? ORDER BY id DESC LIMIT 8', [$id])->fetchAll();

$title = 'Dashboard';
$active = 'dashboard';
require __DIR__ . '/../includes/header.php';
?>
<?php if (!active_key($id)): ?>
    <div class="alert alert-warning">Anda belum memiliki kunci RSA.
        <a class="alert-link" href="<?= url('pages/key_management.php') ?>">Buat kunci sekarang</a> agar bisa menandatangani dokumen.</div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <?php foreach ($stats as [$label, $value, $icon]): ?>
        <div class="col-6 col-xl-3">
            <div class="card stat-card h-100"><div class="card-body d-flex flex-column flex-sm-row gap-3 align-items-sm-center">
                <div class="stat-icon"><i class="bi bi-<?= $icon ?>"></i></div>
                <div><div class="stat-value"><?= $value ?></div><div class="text-muted small"><?= $label ?></div></div>
            </div></div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header">Aktivitas Terbaru</div>
    <ul class="list-group list-group-flush">
        <?php foreach ($activities as $a): ?>
            <li class="list-group-item d-flex flex-wrap justify-content-between gap-2">
                <span class="text-break"><?= e($a['detail']) ?></span>
                <small class="text-muted"><?= date('d/m/Y H:i', strtotime($a['created_at'])) ?></small>
            </li>
        <?php endforeach; ?>
        <?php if (!$activities): ?><li class="list-group-item text-muted">Belum ada aktivitas.</li><?php endif; ?>
    </ul>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
