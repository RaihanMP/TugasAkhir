<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';

$user = current_user();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selaras YSR Community | YSR Hijab Look</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
    <link rel="stylesheet" href="../assets/css/shop.css?v=<?= filemtime(__DIR__ . '/../assets/css/shop.css') ?>">
</head>
<body class="community-page">
    <main class="community-shell">
        <header class="community-hero">
            <a class="community-close" href="../index.php" aria-label="Kembali ke website">×</a>
            <p><?= $user ? 'Selamat datang kembali di' : 'Selamat datang di' ?></p>
            <h1>Selaras YSR<br>Community</h1>
        </header>
        <section class="community-card">
            <?php if ($user): ?>
                <h2>Halo, <?= e($user['name'] ?? 'Teman YSR') ?>!</h2>
                <p>Kamu sudah masuk ke Selaras YSR Community.</p>
                <a class="community-join-button" href="../index.php">Kembali ke website</a>
            <?php else: ?>
                <h2>Jadilah bagian dari kami</h2>
                <p>Bergabung dengan Selaras YSR Community dan berbagi cerita serta inspirasi bersama.</p>
                <a class="community-join-button" href="account.php?mode=register&amp;next=community">Gabung sekarang</a>
                <p class="community-signin">Sudah punya akun? <a href="account.php?mode=login&amp;next=community">Masuk</a></p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
