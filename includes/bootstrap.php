<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    $sessionPath = __DIR__ . '/../storage/sessions';
    if (!is_dir($sessionPath)) {
        mkdir($sessionPath, 0700, true);
    }
    if (is_dir($sessionPath) && is_writable($sessionPath)) {
        session_save_path($sessionPath);
    }
    session_start();
}

require_once __DIR__ . '/shop.php';

function e(string|int|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function rupiah(int $amount): string
{
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function database(): PDO
{
    static $pdo;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $localConfig = __DIR__ . '/../config/database.php';
    $config = require (is_file($localConfig)
        ? $localConfig
        : __DIR__ . '/../config/database.example.php');
    $pdo = new PDO($config['dsn'], $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], (string) $_POST['csrf_token']);
}

function cart_quantity(): int
{
    return array_sum(array_map('intval', $_SESSION['cart'] ?? []));
}

function cart_details(): array
{
    $products = ysr_products();
    $items = [];
    foreach ($_SESSION['cart'] ?? [] as $id => $quantity) {
        if (isset($products[$id]) && (int) $quantity > 0) {
            $items[$id] = $products[$id] + [
                'id' => $id,
                'quantity' => min((int) $quantity, 99),
                'subtotal' => $products[$id]['price'] * min((int) $quantity, 99),
            ];
        }
    }
    return $items;
}

function cart_subtotal(): int
{
    return array_sum(array_column(cart_details(), 'subtotal'));
}

function current_user(): ?array
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
}

function shop_header(string $title): void
{
    $user = current_user();
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= e($title) ?> | YSR Hijab Look</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,500&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="../assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
        <link rel="stylesheet" href="../assets/css/shop.css?v=<?= filemtime(__DIR__ . '/../assets/css/shop.css') ?>">
    </head>
    <body class="shop-page">
        <div class="announcement">YSR Hijab Look <span>·</span> Elegance in every look</div>
        <header class="site-header shop-header">
            <a class="brand" href="../index.php" aria-label="YSR Hijab Look, beranda"><img class="brand-logo-image" src="../assets/images/logo-ysr-transparent.png" alt="Logo YSR Hijab Look"></a>
            <nav class="shop-nav" aria-label="Navigasi utama">
                <a href="../index.php">Beranda</a>
                <a href="katalog.php">Katalog</a>
                <a href="tryon.php">Virtual Try-On</a>
                <a href="cart.php">Keranjang <span class="nav-cart-count"><?= cart_quantity() ?></span></a>
            </nav>
            <a class="shop-account" href="<?= $user ? 'account.php' : 'account.php?next=checkout' ?>"><?= $user ? 'Hai, ' . e($user['name']) : 'Masuk / Daftar' ?></a>
        </header>
        <main class="shop-main">
    <?php
}

function shop_footer(): void
{
    ?>
        </main>
        <footer class="shop-footer"><a class="brand brand-light" href="../index.php" aria-label="YSR Hijab Look, beranda"><img class="brand-logo-image" src="../assets/images/logo-ysr-transparent.png" alt="Logo YSR Hijab Look"></a><span>© <?= date('Y') ?> YSR Hijab Look</span></footer>
    </body>
    </html>
    <?php
}
