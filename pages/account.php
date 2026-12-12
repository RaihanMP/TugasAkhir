<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';

$requestedNext = (string) ($_GET['next'] ?? $_POST['next'] ?? '');
$next = in_array($requestedNext, ['checkout', 'community'], true) ? $requestedNext : 'cart';
$requestedMode = (string) ($_GET['mode'] ?? 'login');
$mode = in_array($requestedMode, ['login', 'register', 'forgot'], true) ? $requestedMode : 'login';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedMode = (string) ($_POST['mode'] ?? 'login');
    $mode = in_array($postedMode, ['login', 'register', 'forgot'], true) ? $postedMode : 'login';
    if (!verify_csrf()) {
        $errors[] = 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    } else {
        $identifier = trim((string) ($_POST['identifier'] ?? ''));
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $identifier = strtolower($identifier);
        } else {
            $identifier = preg_replace('/[\s().-]+/', '', $identifier) ?? '';
            if (!preg_match('/^\+?[0-9]{8,15}$/', $identifier)) {
                $errors[] = 'Masukkan email atau nomor HP yang valid.';
            }
        }
        $password = (string) ($_POST[$mode === 'forgot' ? 'new_password' : 'password'] ?? '');

        if ($mode === 'register') {
            $name = trim((string) ($_POST['name'] ?? ''));
            $confirmation = (string) ($_POST['password_confirmation'] ?? '');
            if (mb_strlen($name) < 2 || mb_strlen($name) > 120) {
                $errors[] = 'Nama harus terdiri dari 2 sampai 120 karakter.';
            }
            if (strlen($password) < 8) {
                $errors[] = 'Kata sandi minimal 8 karakter.';
            }
            if ($password !== $confirmation) {
                $errors[] = 'Konfirmasi password belum cocok.';
            }
        } elseif ($mode === 'forgot') {
            $confirmation = (string) ($_POST['password_confirmation'] ?? '');
            if (strlen($password) < 8) {
                $errors[] = 'Password baru minimal 8 karakter.';
            }
            if ($password !== $confirmation) {
                $errors[] = 'Konfirmasi password belum cocok.';
            }
        } elseif ($password === '') {
            $errors[] = 'Masukkan kata sandi.';
        }

        if (!$errors) {
            try {
                $pdo = database();
                if ($mode === 'forgot') {
                    $statement = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
                    $statement->execute([$identifier]);
                    $record = $statement->fetch();
                    if (!$record) {
                        $errors[] = 'Akun dengan email/no. HP tersebut tidak ditemukan.';
                    } else {
                        $statement = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
                        $statement->execute([password_hash($password, PASSWORD_DEFAULT), $record['id']]);
                        $_SESSION['flash'] = 'Password berhasil diubah. Silakan login dengan password baru.';
                        header('Location: account.php?mode=login&next=' . urlencode($next));
                        exit;
                    }
                } elseif ($mode === 'register') {
                    $statement = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
                    try {
                        $statement->execute([$name, $identifier, password_hash($password, PASSWORD_DEFAULT)]);
                    } catch (PDOException $exception) {
                        if ($exception->getCode() === '23000') {
                            $errors[] = 'Email atau nomor HP tersebut sudah terdaftar. Silakan login.';
                        } else {
                            throw $exception;
                        }
                    }
                    if (!$errors) {
                        $user = ['id' => (int) $pdo->lastInsertId(), 'name' => $name, 'identifier' => $identifier, 'role' => 'customer'];
                    }
                } else {
                    $statement = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
                    $statement->execute([$identifier]);
                    $record = $statement->fetch();
                    if (!$record || !password_verify($password, $record['password_hash'])) {
                        $errors[] = 'Email/No. HP atau password tidak sesuai.';
                    } else {
                        $user = ['id' => (int) $record['id'], 'name' => $record['name'], 'identifier' => $record['email'], 'role' => $record['role']];
                    }
                }

                if (!$errors && isset($user)) {
                    session_regenerate_id(true);
                    $_SESSION['user'] = $user;
                    $redirects = ['checkout' => 'checkout.php', 'community' => 'community.php', 'cart' => 'cart.php'];
                    header('Location: ' . $redirects[$next]);
                    exit;
                }
            } catch (PDOException $exception) {
                $errors[] = 'Database belum siap. Aktifkan MySQL di XAMPP dan impor config/database.sql melalui phpMyAdmin.';
            }
        }
    }
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
shop_header($mode === 'register' ? 'Buat Akun Baru' : ($mode === 'forgot' ? 'Lupa Password' : 'Login'));
?>
<section class="auth-shell">
    <div class="auth-card auth-card-simple">
        <?php if ($mode === 'forgot'): ?>
        <?php else: ?>
            <p class="eyebrow"><?= $next === 'community' ? 'SELARAS YSR COMMUNITY' : 'AKUN YSR' ?></p>
            <h1><?= $mode === 'register' ? 'Register' : 'Login' ?></h1>
            <p class="auth-subtitle"><?= $mode === 'register' ? 'Buat akun baru' : 'Selamat datang kembali!' ?></p>
        <?php endif; ?>
        <?php if ($flash): ?><div class="notice notice-success"><?= e($flash) ?></div><?php endif; ?>
        <?php foreach ($errors as $error): ?><div class="notice notice-error"><?= e($error) ?></div><?php endforeach; ?>
        <?php if ($mode === 'forgot'): ?>
            <form method="post" action="account.php?mode=forgot&amp;next=<?= e($next) ?>" class="form-stack">
                <?= csrf_field() ?><input type="hidden" name="mode" value="forgot"><input type="hidden" name="next" value="<?= e($next) ?>">
                <label>Email atau No. HP<input type="text" name="identifier" autocomplete="username" required value="<?= e($_POST['identifier'] ?? '') ?>" placeholder="Masukkan email atau nomor HP"></label>
                <label>Password Baru<input type="password" name="new_password" autocomplete="new-password" required minlength="8" placeholder="Masukkan password baru"></label>
                <label>Konfirmasi Password<input type="password" name="password_confirmation" autocomplete="new-password" required minlength="8" placeholder="Masukkan ulang password baru"></label>
                <button class="button button-dark button-full" type="submit">Simpan Password<span>→</span></button>
            </form>
            <p class="auth-switch"><a href="account.php?mode=login&amp;next=<?= e($next) ?>">Kembali ke login</a></p>
        <?php else: ?>
            <form method="post" action="account.php?mode=<?= e($mode) ?>&amp;next=<?= e($next) ?>" class="form-stack">
                <?= csrf_field() ?><input type="hidden" name="mode" value="<?= e($mode) ?>"><input type="hidden" name="next" value="<?= e($next) ?>">
                <?php if ($mode === 'register'): ?><label>Nama lengkap<input type="text" name="name" autocomplete="name" required maxlength="120" value="<?= e($_POST['name'] ?? '') ?>" placeholder="Masukkan nama lengkap"></label><?php endif; ?>
                <label>Email atau No. HP<input type="text" name="identifier" autocomplete="username" required value="<?= e($_POST['identifier'] ?? '') ?>" placeholder="Masukkan email atau nomor HP"></label>
                <label>Password<input type="password" name="password" autocomplete="<?= $mode === 'register' ? 'new-password' : 'current-password' ?>" required <?= $mode === 'register' ? 'minlength="8"' : '' ?> placeholder="<?= $mode === 'register' ? 'Minimal 8 karakter' : 'Masukkan password' ?>"></label>
                <?php if ($mode === 'register'): ?><label>Konfirmasi Password<input type="password" name="password_confirmation" autocomplete="new-password" required minlength="8" placeholder="Masukkan ulang password"></label><?php endif; ?>
                <?php if ($mode === 'login'): ?><div class="forgot-row"><a href="account.php?mode=forgot&amp;next=<?= e($next) ?>">Lupa password?</a></div><?php endif; ?>
                <button class="button button-dark button-full" type="submit"><?= $mode === 'register' ? 'Daftar' : 'Login' ?><span>→</span></button>
            </form>
            <p class="auth-switch"><?php if ($mode === 'register'): ?>Sudah punya akun? <a href="account.php?mode=login&amp;next=<?= e($next) ?>">Login di sini</a><?php else: ?>Belum punya akun? <a href="account.php?mode=register&amp;next=<?= e($next) ?>">Daftar di sini</a><?php endif; ?></p>
        <?php endif; ?>
    </div>
</section>
<?php shop_footer(); ?>
