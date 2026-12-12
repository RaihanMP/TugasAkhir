<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';

function require_admin(): void
{
    $user = current_user();
    if (!$user || ($user['role'] ?? '') !== 'admin') {
        header('Location: login.php');
        exit;
    }
}

function admin_local_access_allowed(): bool
{
    return in_array((string) ($_SERVER['REMOTE_ADDR'] ?? ''), ['127.0.0.1', '::1', '::ffff:127.0.0.1'], true);
}

function status_class(string $status): string
{
    return match ($status) {
        'Menunggu konfirmasi' => 'waiting',
        'Diproses' => 'processing',
        'Dikirim' => 'shipped',
        'Selesai' => 'done',
        'Dibatalkan' => 'cancelled',
        default => 'waiting',
    };
}

function admin_header(string $title, string $active): void
{
    $user = current_user();
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= e($title) ?> | Admin YSR</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="../assets/css/admin.css?v=<?= filemtime(__DIR__ . '/../../assets/css/admin.css') ?>">
    </head>
    <body class="admin-body">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="dashboard.php"><img class="admin-logo-image" src="../assets/images/logo-ysr-transparent.png" alt="Logo YSR Hijab Look"><small>ADMIN PANEL</small></a>
            <nav aria-label="Menu admin">
                <a class="<?= $active === 'dashboard' ? 'active' : '' ?>" href="dashboard.php"><span class="admin-nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg></span>Dashboard</a>
                <a class="<?= $active === 'products' ? 'active' : '' ?>" href="products.php"><span class="admin-nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="m4.5 7.7 7.5 4.2 7.5-4.2M12 12v9M8 5.3l8 4.5"/></svg></span>Produk</a>
                <a class="<?= $active === 'orders' ? 'active' : '' ?>" href="orders.php"><span class="admin-nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6 7h15l-1.5 9h-12L6 7Z"/><path d="M6 7 5 4H2M9 20h.01M18 20h.01"/></svg></span>Pesanan</a>
                <a class="<?= $active === 'customers' ? 'active' : '' ?>" href="customers.php"><span class="admin-nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20v-1.5a6.5 6.5 0 0 1 13 0V20ZM16 4.8a3.5 3.5 0 0 1 0 6.4M18 14a5.5 5.5 0 0 1 3.5 5.1V20"/></svg></span>Pelanggan</a>
                <a class="<?= $active === 'reports' ? 'active' : '' ?>" href="reports.php"><span class="admin-nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 20V11M10 20V5M16 20v-7M22 20H2"/><path d="m3 8 6-4 6 5 6-6"/></svg></span>Laporan</a>
                <a class="<?= $active === 'admins' ? 'active' : '' ?>" href="admins.php"><span class="admin-nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20v-1.5a6.5 6.5 0 0 1 13 0V20ZM19 8v6M16 11h6"/></svg></span>Kelola Admin</a>
            </nav>
            <div class="sidebar-bottom"><p>Masuk sebagai<br><strong><?= e($user['name'] ?? 'Admin') ?></strong></p><form method="post" action="logout.php"><?= csrf_field() ?><button type="submit"><span>↪</span>Logout</button></form></div>
        </aside>
        <main class="admin-main">
            <header class="admin-topbar"><div><span class="admin-kicker">YSR HIJAB LOOK</span><h1><?= e($title) ?></h1></div><a href="../index.php" target="_blank" rel="noopener">Lihat website ↗</a></header>
            <div class="admin-content">
    <?php
}

function admin_footer(): void
{
    ?>
            </div>
        </main>
    </body>
    </html>
    <?php
}
