<?php
require __DIR__ . '/../includes/auth.php';
if (current_user()) redirect('pages/dashboard.php');

$name = $email = '';
if (is_post()) {
    $name = trim(input('name'));
    $email = strtolower(trim(input('email')));
    $password = input('password');

    if ($name === '' || mb_strlen($name) > 100) {
        flash('danger', 'Nama wajib diisi (maksimal 100 karakter).');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        flash('danger', 'Email tidak valid.');
    } elseif (strlen($password) < 8) {
        flash('danger', 'Password minimal 8 karakter.');
    } elseif ($password !== input('password_confirm')) {
        flash('danger', 'Konfirmasi password tidak sama.');
    } elseif (query('SELECT id FROM users WHERE email = ?', [$email])->fetch()) {
        flash('danger', 'Email sudah terdaftar.');
    } else {
        query('INSERT INTO users (name, email, password_hash, created_at) VALUES (?,?,?,?)',
            [$name, $email, password_hash($password, PASSWORD_DEFAULT), now()]);
        flash('success', 'Akun berhasil dibuat. Silakan masuk.');
        redirect('auth/login.php');
    }
}

$title = 'Daftar';
require __DIR__ . '/../includes/header.php';
?>
<div class="card auth-card p-4">
    <h1 class="h4 text-center mb-4">Buat Akun <?= APP_NAME ?></h1>
    <?php show_flash(); ?>
    <form method="post">
        <?= csrf_field() ?>
        <label class="form-label" for="name">Nama lengkap</label>
        <input class="form-control mb-3" id="name" name="name" value="<?= e($name) ?>" maxlength="100" required>
        <label class="form-label" for="email">Email</label>
        <input class="form-control mb-3" type="email" id="email" name="email" value="<?= e($email) ?>" required>
        <label class="form-label" for="password">Password (min. 8 karakter)</label>
        <input class="form-control mb-3" type="password" id="password" name="password" minlength="8" required>
        <label class="form-label" for="password_confirm">Ulangi password</label>
        <input class="form-control mb-4" type="password" id="password_confirm" name="password_confirm" minlength="8" required>
        <button class="btn btn-primary w-100" type="submit">Daftar</button>
    </form>
    <p class="text-center small mt-3 mb-0">Sudah punya akun? <a href="<?= url('auth/login.php') ?>">Masuk</a></p>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
