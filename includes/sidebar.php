<?php
$menu = [
    'dashboard'      => ['Dashboard', 'grid-1x2'],
    'upload'         => ['Upload Dokumen', 'cloud-arrow-up'],
    'signing'        => ['Digital Signing', 'pen'],
    'verification'   => ['Verifikasi Dokumen', 'patch-check'],
    'key_management' => ['Manajemen Kunci', 'key'],
    'history'        => ['Riwayat Dokumen', 'clock-history'],
    'profile'        => ['Pengaturan Akun', 'gear'],
];
?>
<aside class="offcanvas-lg offcanvas-start app-sidebar" tabindex="-1" id="sidebar" aria-label="Menu utama">
    <div class="sidebar-inner">
        <div class="brand">
            <i class="bi bi-shield-lock-fill"></i>
            <div><strong><?= APP_NAME ?></strong><small>Document Authentication</small></div>
            <button type="button" class="btn-close btn-close-white d-lg-none ms-auto" data-bs-dismiss="offcanvas"
                    data-bs-target="#sidebar" aria-label="Tutup menu"></button>
        </div>
        <ul class="nav flex-column">
            <?php foreach ($menu as $page => [$label, $icon]): ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($active ?? '') === $page ? 'active' : '' ?>" href="<?= url("pages/$page.php") ?>">
                        <i class="bi bi-<?= $icon ?>"></i> <?= $label ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="sidebar-foot">SHA-256 · RSA-PSS</div>
    </div>
</aside>
