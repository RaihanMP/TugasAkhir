<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

$user = current_user();
if ($user && ($user['role'] ?? '') === 'admin') {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$registered = ($_GET['registered'] ?? '') === '1';
try {
    $hasAdmin = (int) database()->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn() > 0;
} catch (PDOException $exception) {
    $hasAdmin = false;
    $errors[] = 'Database belum diperbarui. Jalankan migrasi admin dari file config/database_migration_admin.sql.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim((string) ($_POST['identifier'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if (!verify_csrf()) {
        $errors[] = 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    } elseif (!$errors) {
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $identifier = strtolower($identifier);
        } else {
            $identifier = preg_replace('/[\s().-]+/', '', $identifier) ?? '';
        }
        try {
            $statement = database()->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
            $statement->execute([$identifier]);
            $record = $statement->fetch();
            if (!$record || $record['role'] !== 'admin' || !password_verify($password, $record['password_hash'])) {
                $errors[] = 'Email/no. HP atau password admin tidak sesuai.';
            } else {
                session_regenerate_id(true);
                $_SESSION['user'] = ['id' => (int) $record['id'], 'name' => $record['name'], 'identifier' => $record['email'], 'role' => 'admin'];
                header('Location: dashboard.php');
                exit;
            }
        } catch (PDOException $exception) {
            $errors[] = 'Tidak dapat menghubungi database. Periksa MySQL XAMPP.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Login Admin | YSR</title><link rel="stylesheet" href="../assets/css/admin.css?v=<?= filemtime(__DIR__ . '/../assets/css/admin.css') ?>"></head>
<body class="admin-auth-body"><main class="admin-auth-card"><a class="admin-brand auth-brand" href="../index.php"><img class="admin-logo-image" src="../assets/images/logo-ysr-transparent.png" alt="Logo YSR Hijab Look"><small>ADMIN PANEL</small></a><h1>Login admin</h1><p class="auth-help">Masuk untuk mengelola website YSR Hijab Look.</p>
<?php foreach ($errors as $error): ?><div class="admin-alert error"><?= e($error) ?></div><?php endforeach; ?>
<?php if ($registered): ?><div class="admin-alert success">Akun admin baru berhasil dibuat. Silakan login dengan akun tersebut.</div><?php endif; ?>
<form method="post" class="admin-form"><?= csrf_field() ?><label>Email atau no. HP<input type="text" name="identifier" required autocomplete="username" value="<?= e($_POST['identifier'] ?? '') ?>"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="admin-button primary" type="submit">Login</button></form>
<?php if (!$hasAdmin && !$errors): ?><a class="auth-back" href="setup.php">Buat akun admin pertama</a><?php endif; ?>
<a class="auth-back admin-register-link" href="register.php">Buat akun admin baru</a>
<a class="auth-back" href="../index.php">Kembali ke website</a></main></body></html>
