<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';

$products = ysr_products();
$categories = array_values(array_unique(array_column($products, 'category')));
$query = trim((string) ($_GET['q'] ?? ''));
$category = (string) ($_GET['category'] ?? '');
$group = (string) ($_GET['group'] ?? '');
$subcategory = (string) ($_GET['subcategory'] ?? '');
$sort = (string) ($_GET['sort'] ?? 'featured');
$categoryGroups = [
    'baju' => ['baju', 'tunik', 'dress', 'blouse', 'pakaian'],
    'scarves' => ['scarf', 'hijab', 'pashmina', 'segi empat', 'instan', 'square'],
    'aksesoris' => ['aksesori', 'aksesoris', 'bros', 'inner', 'peniti'],
];
$scarfSubcategories = [
    'hijab-instan-reguler' => [
        'label' => 'Hijab Instan Reguler',
        'aliases' => ['hijab instan reguler', 'hijab instan', 'instan'],
    ],
    'hijab-instan-syari' => [
        'label' => "Hijab Instan Syar'i",
        'aliases' => ["hijab instan syari", "hijab instan syar'i", 'hijab instan syar’i'],
    ],
    'hijab-instan-premium-two-tone' => [
        'label' => 'Hijab Instan Premium Two Tone',
        'aliases' => ['hijab instan premium two tone'],
    ],
    'square-hijab' => [
        'label' => 'Square Hijab',
        'aliases' => ['square hijab', 'segi empat', 'segi empat motif'],
    ],
];
if (!array_key_exists($group, $categoryGroups)) {
    $group = '';
}
if ($group !== 'scarves' || !array_key_exists($subcategory, $scarfSubcategories)) {
    $subcategory = '';
}
if (!in_array($category, $categories, true)) {
    $category = '';
}
if (!in_array($sort, ['featured', 'price-asc', 'price-desc', 'name'], true)) {
    $sort = 'featured';
}

$filteredProducts = array_filter($products, static function (array $product) use ($query, $category, $group, $subcategory, $scarfSubcategories, $categoryGroups): bool {
    $matchesCategory = $category === '' || $product['category'] === $category;
    if ($matchesCategory && $subcategory !== '') {
        $matchesCategory = in_array(strtolower(trim($product['category'])), $scarfSubcategories[$subcategory]['aliases'], true);
    }
    if ($matchesCategory && $group !== '') {
        $matchesCategory = false;
        $productCategory = strtolower($product['category']);
        foreach ($categoryGroups[$group] as $term) {
            if (str_contains($productCategory, $term)) {
                $matchesCategory = true;
                break;
            }
        }
    }
    $searchText = strtolower($product['name'] . ' ' . $product['tone'] . ' ' . $product['category']);
    $matchesQuery = $query === '' || str_contains($searchText, strtolower($query));
    return $matchesCategory && $matchesQuery;
});

if ($sort === 'price-asc') {
    uasort($filteredProducts, static fn(array $a, array $b): int => $a['price'] <=> $b['price']);
} elseif ($sort === 'price-desc') {
    uasort($filteredProducts, static fn(array $a, array $b): int => $b['price'] <=> $a['price']);
} elseif ($sort === 'name') {
    uasort($filteredProducts, static fn(array $a, array $b): int => strcasecmp($a['name'], $b['name']));
}

shop_header('Katalog Produk');
?>
<?php $groupLabels = ['baju' => 'Baju', 'scarves' => 'Scarves', 'aksesoris' => 'Aksesoris']; ?>
<?php if ($group === 'scarves' && $subcategory === ''): ?>
    <section class="shop-heading catalog-heading">
        <p class="eyebrow">KOLEKSI YSR</p>
        <h1>Kategori <em>Scarves</em></h1>
        <p>Pilih model hijab untuk melihat warna dan harganya.</p>
    </section>
    <div class="scarf-subcategory-grid">
        <?php foreach ($scarfSubcategories as $slug => $item): ?>
            <?php
            $matchingProducts = array_filter($products, static fn(array $product): bool => in_array(strtolower(trim($product['category'])), $item['aliases'], true));
            $sampleProduct = $matchingProducts ? reset($matchingProducts) : null;
            ?>
            <a class="scarf-subcategory-card" href="katalog.php?group=scarves&amp;subcategory=<?= e($slug) ?>">
                <span class="scarf-subcategory-art<?= $sampleProduct && !empty($sampleProduct['image_path']) ? ' has-photo' : '' ?>">
                    <?php if ($sampleProduct && !empty($sampleProduct['image_path'])): ?><img src="../<?= e($sampleProduct['image_path']) ?>" alt="" loading="lazy"><?php else: ?><span class="scarf-art-fold" aria-hidden="true"></span><?php endif; ?>
                </span>
                <span class="scarf-subcategory-title"><?= e($item['label']) ?></span>
                <span class="scarf-subcategory-count"><?= count($matchingProducts) ?> pilihan warna</span>
            </a>
        <?php endforeach; ?>
    </div>
    <p class="scarf-catalog-note">Setiap warna dan harga dikelola sebagai varian produk melalui dashboard admin.</p>
<?php else: ?>
<section class="shop-heading catalog-heading">
    <p class="eyebrow">KOLEKSI YSR</p>
    <?php if ($subcategory !== ''): ?><p class="eyebrow"><a href="katalog.php?group=scarves">Scarves</a> / <?= e($scarfSubcategories[$subcategory]['label']) ?></p><h1><?= e($scarfSubcategories[$subcategory]['label']) ?></h1><?php elseif ($group !== ''): ?><h1>Kategori <?= e($groupLabels[$group]) ?></h1><?php else: ?><h1>Temukan gaya <em>favoritmu</em></h1><?php endif; ?>
    <p>Hijab pilihan untuk menemani setiap langkahmu.</p>
</section>

<form class="catalog-toolbar" method="get" action="katalog.php">
    <?php if ($group !== ''): ?><input type="hidden" name="group" value="<?= e($group) ?>"><?php endif; ?>
    <?php if ($subcategory !== ''): ?><input type="hidden" name="subcategory" value="<?= e($subcategory) ?>"><?php endif; ?>
    <label class="catalog-search"><span aria-hidden="true">⌕</span><input type="search" name="q" value="<?= e($query) ?>" placeholder="Cari nama atau warna hijab..." aria-label="Cari produk"></label>
    <label class="catalog-control"><span>Kategori</span><select name="category"><option value="">Semua kategori</option><?php foreach ($categories as $itemCategory): ?><option value="<?= e($itemCategory) ?>" <?= $category === $itemCategory ? 'selected' : '' ?>><?= e($itemCategory) ?></option><?php endforeach; ?></select></label>
    <label class="catalog-control"><span>Urutkan</span><select name="sort"><option value="featured" <?= $sort === 'featured' ? 'selected' : '' ?>>Pilihan YSR</option><option value="price-asc" <?= $sort === 'price-asc' ? 'selected' : '' ?>>Harga terendah</option><option value="price-desc" <?= $sort === 'price-desc' ? 'selected' : '' ?>>Harga tertinggi</option><option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Nama A–Z</option></select></label>
    <button class="catalog-submit" type="submit">Terapkan</button>
</form>

<div class="catalog-result"><span><?= count($filteredProducts) ?> produk ditemukan</span><?php if ($subcategory !== ""): ?><a href="katalog.php?group=scarves">Kembali ke kategori scarves</a><?php elseif ($query !== "" || $category !== "" || $group !== ""): ?><a href="katalog.php">Lihat semua produk</a><?php endif; ?></div>
<?php if ($filteredProducts): ?>
    <div class="product-grid catalog-grid">
        <?php foreach ($filteredProducts as $productId => $product): ?>
            <article class="product-card">
                <a class="product-art product-art-<?= e($product['color']) ?> <?= !empty($product['image_path']) ? 'has-photo' : '' ?>" href="detail_produk.php?id=<?= urlencode($productId) ?>" aria-label="Lihat detail <?= e($product['name']) ?>">
                    <?php if (!empty($product['image_path'])): ?><img class="catalog-product-image" src="../<?= e($product['image_path']) ?>" alt="<?= e($product['name']) ?>"><?php endif; ?>
                    <span class="product-badge"><?= e($product['badge']) ?></span><span class="fabric-swatch"></span>
                    <span class="quick-view">Lihat detail <b>→</b></span>
                </a>
                <div class="product-meta catalog-product-meta">
                    <div><span class="catalog-category"><?= e($product['category']) ?></span><h2><a href="detail_produk.php?id=<?= urlencode($productId) ?>"><?= e($product['name']) ?></a></h2><p><?= e($product['tone']) ?></p><strong><?= rupiah($product['price']) ?></strong></div>
                    <form class="add-to-cart" method="post" action="cart.php">
                        <?= csrf_field() ?><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?= e($productId) ?>"><input type="hidden" name="quantity" value="1">
                        <button type="submit" aria-label="Tambah <?= e($product['name']) ?> ke keranjang">+</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <section class="empty-state catalog-empty"><span class="empty-icon">?</span><h2><?= $subcategory !== "" || in_array($group, ["baju", "aksesoris"], true) ? "Produk belum tersedia" : "Produk belum ditemukan" ?></h2><p><?= $subcategory !== "" ? "Varian warna dan harga untuk model ini belum tersedia. Admin dapat menambahkan setiap warna sebagai produk baru." : (in_array($group, ["baju", "aksesoris"], true) ? "Belum ada produk pada kategori ini. Produk dapat ditambahkan dari menu Produk di dashboard admin." : "Coba kata kunci atau kategori yang berbeda.") ?></p><a class="button button-dark" href="<?= $subcategory !== "" ? "katalog.php?group=scarves" : "katalog.php" ?>"><?= $subcategory !== "" ? "Kembali ke kategori scarves" : "Lihat semua produk" ?> <span>?</span></a></section>
<?php endif; ?>
<?php endif; ?>
<?php shop_footer(); ?>
