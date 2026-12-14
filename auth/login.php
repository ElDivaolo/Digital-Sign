<?php
require __DIR__ . '/../includes/auth.php';
if (current_user()) redirect('pages/dashboard.php');

$email = '';
if (is_post()) {
    $email = strtolower(trim(input('email')));
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $since = date('Y-m-d H:i:s', time() - 15 * 60);
    $fails = (int) query('SELECT COUNT(*) FROM login_attempts WHERE email = ? AND ip = ? AND created_at > ?',
        [$email, $ip, $since])->fetchColumn();

    if ($fails >= 5) {
        flash('danger', 'Terlalu banyak percobaan. Coba lagi dalam 15 menit.');
    } else {
        $user = query('SELECT * FROM users WHERE email = ?', [$email])->fetch();
        if ($user && password_verify(input('password'), $user['password_hash'])) {
            query('DELETE FROM login_attempts WHERE email = ? AND ip = ?', [$email, $ip]);
            login_user($user);
            log_activity((int) $user['id'], 'login', 'Masuk ke sistem');
            redirect('pages/dashboard.php');
        }
        query('INSERT INTO login_attempts (email, ip, created_at) VALUES (?,?,?)', [mb_substr($email, 0, 150), $ip, now()]);
        flash('danger', 'Email atau password salah.');
    }
}

$title = 'Masuk';
require __DIR__ . '/../includes/header.php';
?>
<div class="card auth-card p-4">
    <div class="text-center mb-4">
        <i class="bi bi-shield-lock-fill fs-1 text-primary"></i>
        <h1 class="h3 mb-1"><?= APP_NAME ?></h1>
        <p class="text-muted small mb-0">Sistem Tanda Tangan Digital dan Verifikasi Dokumen</p>
    </div>
    <?php show_flash(); ?>
    <form method="post">
        <?= csrf_field() ?>
        <label class="form-label" for="email">Email</label>
        <input class="form-control mb-3" type="email" id="email" name="email" value="<?= e($email) ?>" required autofocus>
        <label class="form-label" for="password">Password</label>
        <input class="form-control mb-4" type="password" id="password" name="password" required>
        <button class="btn btn-primary w-100" type="submit">Masuk</button>
    </form>
    <p class="text-center small mt-3 mb-0">Belum punya akun? <a href="<?= url('auth/register.php') ?>">Daftar</a></p>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
