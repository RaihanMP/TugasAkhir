<?php
require_once __DIR__ . '/includes/bootstrap.php';
$featuredProducts = ysr_products();
$shopCategories = [
    ['label' => 'Baju', 'group' => 'baju', 'match' => ['baju', 'tunik', 'dress']],
    ['label' => 'Scarves', 'group' => 'scarves', 'match' => ['scarf', 'hijab', 'pashmina', 'segi', 'instan']],
    ['label' => 'Aksesoris', 'group' => 'aksesoris', 'match' => ['aksesori', 'aksesoris', 'bros', 'inner']],
];
foreach ($shopCategories as &$category) {
    $category['image'] = '';
    foreach ($featuredProducts as $product) {
        $name = strtolower(($product['name'] ?? '') . ' ' . ($product['category'] ?? ''));
        if (!empty($product['image_path']) && array_filter($category['match'], static fn($word) => str_contains($name, $word))) {
            $category['image'] = $product['image_path'];
            break;
        }
    }
}
unset($category);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Temukan koleksi hijab pilihan YSR Hijab Look. Elegan, nyaman, dan percaya diri dalam setiap gaya.">
    <title>YSR Hijab Look | Elegance in Every Look</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,500;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
</head>
<body>
    <header class="site-header">
        <div class="header-left-controls">
            <button class="menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="mainNav"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 6h20M2 12h20M2 18h20"></path></svg></button>
            <button class="search-toggle" type="button" aria-label="Buka pencarian" aria-expanded="false" aria-controls="headerSearch"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg></button>
        </div>
        <a class="brand" href="#home" aria-label="YSR Hijab Look, beranda"><img class="brand-logo-image" src="assets/images/logo-ysr-transparent.png" alt="Logo YSR Hijab Look"></a>
        <div class="header-actions"><a class="favorite-link" href="#produk" aria-label="Lihat koleksi favorit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 8.8c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.8 4.8 0 0 1 12 6.4a4.8 4.8 0 0 1 8.8 2.4Z"></path></svg></a><a class="bag-link" href="pages/cart.php" aria-label="Keranjang belanja"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 8h14l-1 13H6L5 8Z"></path><path d="M9 9V6a3 3 0 0 1 6 0v3"></path></svg><small><?= cart_quantity() ?></small></a></div>
        <form class="header-search" id="headerSearch" action="pages/katalog.php" method="get" hidden><label class="visually-hidden" for="headerSearchInput">Cari produk</label><input id="headerSearchInput" type="search" name="q" placeholder="Cari hijab favoritmu" autocomplete="off"><button type="submit" aria-label="Cari"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg></button></form>
    </header>
    <button class="drawer-overlay" id="drawerOverlay" type="button" aria-label="Tutup menu" hidden></button>
    <aside class="main-nav category-drawer" id="mainNav" aria-label="Menu kategori" aria-hidden="true" inert>
        <div class="drawer-primary">
            <div class="drawer-top"><button class="drawer-close" type="button" aria-label="Tutup menu"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 5 14 14M19 5 5 19"></path></svg></button></div>
            <nav class="drawer-categories" aria-label="Kategori produk">
                <button class="drawer-category-toggle" type="button" aria-expanded="false" aria-controls="categorySubmenu"><span>All Categories</span><svg class="category-chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 7 7-7 7"></path></svg></button>
                <a class="drawer-category-link" href="pages/katalog.php?q=baju"><span>Baju</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 7 7-7 7"></path></svg></a>
                <a class="drawer-category-link" href="pages/katalog.php"><span>Scarves</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 7 7-7 7"></path></svg></a>
                <a class="drawer-category-link" href="pages/katalog.php?q=aksesoris"><span>Aksesoris</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 7 7-7 7"></path></svg></a>
            </nav>
            <div class="drawer-bottom">
                <a class="drawer-bottom-link" href="pages/account.php">Profile</a>
                <a class="drawer-bottom-link" href="pages/community.php">Selaras YSR Community</a>
                <div class="drawer-social"><a href="https://www.instagram.com/ysr.hijab.look?dlrf=MWJ6cnJwajdycjQxMQ==" target="_blank" rel="noopener noreferrer" aria-label="Instagram YSR Hijab Look"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle cx="18" cy="6.5" r=".8" fill="currentColor" stroke="none"></circle></svg></a></div>
            </div>
        </div>
        <section class="drawer-subpanel" id="categorySubmenu" aria-label="Isi All Categories" hidden>
            <div class="drawer-subpanel-heading"><button class="drawer-subpanel-back" type="button" aria-label="Kembali ke kategori utama"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 5-7 7 7 7"></path></svg></button><strong>All Categories</strong></div>
            <nav class="drawer-subcategory-list" aria-label="Semua kategori">
                <a href="pages/katalog.php?q=baju">Baju</a>
                <a href="pages/katalog.php">Scarves</a>
                <a href="pages/katalog.php?q=aksesoris">Aksesoris</a>
            </nav>
        </section>
    </aside>

    <main>
        <section class="hero" id="home">
            <div class="hero-copy">
                <p class="eyebrow"><span></span> ELEGANCE IN EVERY LOOK</p>
                <h1>Hijab untuk<br>setiap <em>langkahmu.</em></h1>
                <p class="hero-description">Tampil lebih percaya diri dengan koleksi hijab berkualitas dari YSR Hijab Look. Temukan gaya yang terasa seperti dirimu.</p>
                <div class="hero-actions"><a class="button button-dark" href="#produk">Belanja sekarang <span>↗</span></a></div>
            </div>
            <div class="hero-art hero-photo-art">
                <img src="assets/images/astor-top-in-grey-transparent.webp" alt="Model mengenakan koleksi Astor Top in Grey">
            </div>
            <div class="hero-index"><span>01</span><i></i><span>03</span></div>
        </section>

        <section class="collection section-wrap category-collection" id="produk">
            <div class="section-heading category-heading"><div><h2>Shop by Categories</h2></div></div>
            <div class="category-grid">
                <?php foreach ($shopCategories as $category): ?>
                    <a class="shop-category-card<?= $category['image'] ? ' has-image' : '' ?>" href="pages/katalog.php?group=<?= urlencode($category['group']) ?>">
                        <?php if ($category['image']): ?><img src="<?= e($category['image']) ?>" alt="Koleksi <?= e($category['label']) ?>" loading="lazy"><?php endif; ?>
                        <span><?= e($category['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="tryon-banner" id="virtual-tryon">
            <div class="tryon-copy"><p class="eyebrow">COBA DULU, JATUH HATI KEMUDIAN</p><h2>Gaya baru,<br><em>tetap jadi kamu.</em></h2><p>Temukan warna hijab yang paling cocok dengan gayamu melalui pengalaman Virtual Try-On.</p><a class="button button-light" href="pages/tryon.php">Coba Virtual Try-On <span>↗</span></a></div>
            <div class="tryon-art" aria-hidden="true"><div class="tryon-circle circle-back"></div><div class="tryon-circle circle-front"><span>YSR</span></div><div class="tryon-chip chip-one"></div><div class="tryon-chip chip-two"></div><div class="tryon-chip chip-three"></div></div>
        </section>

        <section class="about section-wrap" id="tentang"><p class="eyebrow">CERITA KAMI</p><h2>Terlihat baik. Merasa <em>percaya diri.</em></h2><p>YSR Hijab Look percaya bahwa kenyamanan dan keanggunan bisa berjalan bersama. Kami memilih bahan dan warna dengan cermat, agar setiap hari terasa lebih istimewa.</p><a class="text-link" href="#tentang">Lebih dekat dengan YSR <span>→</span></a></section>
    </main>

    <footer class="site-footer"><div class="footer-main"><a class="brand brand-light" href="#home" aria-label="YSR Hijab Look, beranda"><img class="brand-logo-image" src="assets/images/logo-ysr-transparent.png" alt="Logo YSR Hijab Look"></a><p>Elegance in every look.<br>Temukan gaya yang terasa seperti dirimu.</p><div class="footer-links"><a href="#produk">Katalog</a><a href="pages/tryon.php">Virtual Try-On</a><a href="#tentang">Tentang Kami</a></div><a class="back-top" href="#home">Kembali ke atas ↑</a></div><div class="footer-bottom"><span>© <?= date('Y') ?> YSR Hijab Look. Hak cipta dilindungi.</span><span>Dibuat dengan cinta di Indonesia</span></div></footer>
    <script src="assets/js/script.js"></script>
</body>
</html>
