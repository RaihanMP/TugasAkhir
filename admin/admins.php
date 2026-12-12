<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
require_admin();

$pdo = database();
$errors = [];
$notice = $_SESSION['admin_manage_notice'] ?? null;
unset($_SESSION['admin_manage_notice']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    }

    $name = trim((string) ($_POST['name'] ?? ''));
    $identifier = trim((string) ($_POST['identifier'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmation = (string) ($_POST['password_confirmation'] ?? '');

    if (mb_strlen($name) < 2 || mb_strlen($name) > 120) {
        $errors[] = 'Nama admin harus terdiri dari 2 sampai 120 karakter.';
    }
    if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
        $identifier = strtolower($identifier);
    } else {
        $identifier = preg_replace('/[\s().-]+/', '', $identifier) ?? '';
        if (!preg_match('/^\+?[0-9]{8,15}$/', $identifier)) {
            $errors[] = 'Masukkan email atau nomor HP yang valid.';
        }
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password minimal 8 karakter.';
    }
    if ($password !== $confirmation) {
        $errors[] = 'Konfirmasi password belum cocok.';
    }

    if (!$errors) {
        try {
            $statement = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'admin')");
            $statement->execute([$name, $identifier, password_hash($password, PASSWORD_DEFAULT)]);
            $_SESSION['admin_manage_notice'] = 'Akun admin baru berhasil dibuat.';
            header('Location: admins.php');
            exit;
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                $errors[] = 'Email atau nomor HP tersebut sudah terdaftar.';
            } else {
                $errors[] = 'Akun admin belum dapat dibuat. Periksa koneksi database.';
            }
        }
    }
}

$admins = $pdo->query("SELECT id, name, email, created_at FROM users WHERE role = 'admin' ORDER BY created_at ASC")->fetchAll();
admin_header('Kelola Admin', 'admins');
?>
<section class="admin-panel admin-create-panel">
    <div class="panel-title"><div><p class="admin-kicker">AKSES PENGELOLAAN</p><h2>Tambah akun admin</h2></div></div>
    <p class="admin-manage-help">Buat akun admin tambahan untuk membantu mengelola website YSR Hijab Look.</p>
    <?php if ($notice): ?><div class="admin-alert success"><?= e($notice) ?></div><?php endif; ?>
    <?php foreach ($errors as $error): ?><div class="admin-alert error"><?= e($error) ?></div><?php endforeach; ?>
    <form method="post" class="admin-form-grid">
        <?= csrf_field() ?>
        <label>Nama lengkap<input type="text" name="name" required maxlength="120" value="<?= e($_POST['name'] ?? '') ?>" autocomplete="name"></label>
        <label>Email atau no. HP<input type="text" name="identifier" required value="<?= e($_POST['identifier'] ?? '') ?>" autocomplete="username"></label>
        <label>Password<input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
        <label>Konfirmasi password<input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"></label>
        <div class="form-actions wide-field"><button class="admin-button primary" type="submit">Buat akun admin</button></div>
    </form>
</section>
<section class="admin-panel">
    <div class="panel-title"><div><p class="admin-kicker">PENGGUNA PANEL</p><h2>Daftar akun admin</h2></div><span class="subtle-count"><?= count($admins) ?> admin</span></div>
    <div class="table-scroll"><table class="admin-table"><thead><tr><th>Nama admin</th><th>Email / No. HP</th><th>Tanggal dibuat</th><th>Status</th></tr></thead><tbody>
    <?php foreach ($admins as $admin): ?><tr><td><strong><?= e($admin['name']) ?></strong><?= (int) $admin['id'] === (int) (current_user()['id'] ?? 0) ? '<small>Admin yang sedang login</small>' : '' ?></td><td><?= e($admin['email']) ?></td><td><?= date('d M Y', strtotime($admin['created_at'])) ?></td><td><span class="status-tag done">Aktif</span></td></tr><?php endforeach; ?>
    </tbody></table></div>
</section>
<?php admin_footer(); ?>
