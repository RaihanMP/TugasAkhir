<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

if (!admin_local_access_allowed()) {
    http_response_code(403);
    exit('Pendaftaran admin baru hanya dapat dilakukan dari komputer server.');
}

$errors = [];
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
            $statement = database()->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'admin')");
            $statement->execute([$name, $identifier, password_hash($password, PASSWORD_DEFAULT)]);
            header('Location: login.php?registered=1');
            exit;
        } catch (PDOException $exception) {
            $errors[] = $exception->getCode() === '23000'
                ? 'Email atau nomor HP tersebut sudah terdaftar.'
                : 'Akun admin belum dapat dibuat. Periksa koneksi database.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Daftar Admin | YSR</title><link rel="stylesheet" href="../assets/css/admin.css?v=<?= filemtime(__DIR__ . '/../assets/css/admin.css') ?>"></head>
<body class="admin-auth-body"><main class="admin-auth-card"><a class="admin-brand auth-brand" href="../index.php"><img class="admin-logo-image" src="../assets/images/logo-ysr-transparent.png" alt="Logo YSR Hijab Look"><small>ADMIN PANEL</small></a><h1>Buat akun admin</h1><p class="auth-help">Daftarkan akun admin tambahan dari komputer ini.</p>
<?php foreach ($errors as $error): ?><div class="admin-alert error"><?= e($error) ?></div><?php endforeach; ?>
<form method="post" class="admin-form"><?= csrf_field() ?><label>Nama lengkap<input type="text" name="name" required maxlength="120" autocomplete="name" value="<?= e($_POST['name'] ?? '') ?>"></label><label>Email atau no. HP<input type="text" name="identifier" required autocomplete="username" value="<?= e($_POST['identifier'] ?? '') ?>"></label><label>Password<input type="password" name="password" required minlength="8" autocomplete="new-password"></label><label>Konfirmasi password<input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"></label><button class="admin-button primary" type="submit">Buat akun admin</button></form>
<a class="auth-back" href="login.php">Kembali ke login admin</a></main></body></html>
