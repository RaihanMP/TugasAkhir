<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';

$errors = [];
$adminExists = false;
try {
    $adminExists = (int) database()->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn() > 0;
} catch (PDOException $exception) {
    $errors[] = 'Database belum diperbarui. Impor config/database_migration_admin.sql melalui phpMyAdmin terlebih dahulu.';
}

if ($adminExists) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$errors) {
    $name = trim((string) ($_POST['name'] ?? ''));
    $identifier = trim((string) ($_POST['identifier'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if (!verify_csrf()) {
        $errors[] = 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    }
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
    if (!$errors) {
        try {
            $statement = database()->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'admin')");
            $statement->execute([$name, $identifier, password_hash($password, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => (int) database()->lastInsertId(), 'name' => $name, 'identifier' => $identifier, 'role' => 'admin'];
            header('Location: dashboard.php');
            exit;
        } catch (PDOException $exception) {
            $errors[] = $exception->getCode() === '23000' ? 'Email atau nomor HP tersebut sudah digunakan.' : 'Akun admin belum dapat dibuat. Periksa koneksi database.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Setup Admin | YSR</title><link rel="stylesheet" href="../assets/css/admin.css?v=<?= filemtime(__DIR__ . '/../assets/css/admin.css') ?>"></head>
<body class="admin-auth-body"><main class="admin-auth-card"><a class="admin-brand auth-brand" href="../index.php"><img class="admin-logo-image" src="../assets/images/logo-ysr-transparent.png" alt="Logo YSR Hijab Look"><small>ADMIN SETUP</small></a><h1>Buat akun admin</h1><p class="auth-help">Buat akun administrator pertama untuk mengakses panel pengelolaan YSR.</p>
<?php foreach ($errors as $error): ?><div class="admin-alert error"><?= e($error) ?></div><?php endforeach; ?>
<form method="post" class="admin-form"><?= csrf_field() ?><label>Nama lengkap<input type="text" name="name" required maxlength="120" value="<?= e($_POST['name'] ?? '') ?>"></label><label>Email atau no. HP<input type="text" name="identifier" required value="<?= e($_POST['identifier'] ?? '') ?>"></label><label>Password<input type="password" name="password" required minlength="8"></label><button class="admin-button primary" type="submit">Buat akun admin</button></form><a class="auth-back" href="../index.php">Kembali ke website</a></main></body></html>
