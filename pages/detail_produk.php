<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';

$products = ysr_products();
$productId = (string) ($_GET['id'] ?? '');
$product = $products[$productId] ?? null;
if (!$product) {
    http_response_code(404);
}

shop_header($product ? $product['name'] : 'Produk Tidak Ditemukan');
?>
<?php if (!$product): ?>
    <section class="empty-state detail-not-found"><span class="empty-icon">⌕</span><h1>Produk tidak ditemukan</h1><p>Produk yang kamu cari mungkin sudah tidak tersedia.</p><a class="button button-dark" href="katalog.php">Kembali ke katalog <span>→</span></a></section>
<?php else: ?>
    <?php $productGallery = $product['gallery'] ?? (!empty($product['image_path']) ? [$product['image_path']] : []); ?>
    <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="../index.php">Beranda</a><span>›</span><a href="katalog.php">Katalog</a><span>›</span><span><?= e($product['name']) ?></span></nav>
    <section class="detail-layout">
        <div class="detail-visual-wrap">
            <div class="product-art product-art-<?= e($product['color']) ?> detail-visual <?= !empty($productGallery) ? 'has-photo' : '' ?>" aria-label="Foto <?= e($product['name']) ?>">
                <?php if (!empty($productGallery)): ?><img class="catalog-product-image detail-main-image" src="../<?= e($productGallery[0]) ?>" alt="<?= e($product['name']) ?>" data-product-main-image><?php endif; ?>
                <span class="fabric-swatch"></span><span class="detail-image-label">YSR · HIJAB LOOK</span>
            </div>
            <?php if (count($productGallery) > 1): ?><div class="detail-gallery" aria-label="Galeri foto produk">
                <?php foreach ($productGallery as $index => $image): ?><button class="detail-gallery-thumb<?= $index === 0 ? ' is-active' : '' ?>" type="button" data-gallery-image="../<?= e($image) ?>" aria-label="Tampilkan foto <?= $index + 1 ?>"><img src="../<?= e($image) ?>" alt=""></button><?php endforeach; ?>
            </div><?php endif; ?>
            <p class="detail-image-note"><?= !empty($productGallery) ? 'Warna produk dapat sedikit berbeda karena pencahayaan layar.' : 'Ilustrasi warna produk. Tambahkan foto produk melalui panel admin.' ?></p>
        </div>
        <div class="detail-info">
            <p class="eyebrow"><?= e($product['category']) ?> <span>·</span> <?= e($product['badge']) ?></p>
            <h1><?= e($product['name']) ?></h1>
            <p class="detail-tone">Warna: <strong><?= e($product['tone']) ?></strong></p>
            <p class="detail-price"><?= rupiah($product['price']) ?></p>
            <div class="detail-divider"></div>
            <p class="detail-description"><?= e($product['description']) ?></p>
            <dl class="product-facts"><div><dt>Bahan</dt><dd><?= e($product['material']) ?></dd></div><div><dt>Kategori</dt><dd><?= e($product['category']) ?></dd></div><div><dt>Warna</dt><dd><?= e($product['tone']) ?></dd></div></dl>
            <form class="detail-add-form" method="post" action="cart.php">
                <?= csrf_field() ?><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?= e($productId) ?>">
                <label>Jumlah<input type="number" name="quantity" value="1" min="1" max="99" aria-label="Jumlah produk"></label>
                <button class="button button-dark" type="submit">Tambah ke keranjang <span>→</span></button>
            </form>
            <p class="shipping-hint">Produk akan masuk ke keranjang. Ongkos kirim dihitung saat checkout.</p>
        </div>
    </section>
<?php endif; ?>
<?php if ($product && count($productGallery) > 1): ?><script>
document.querySelectorAll('[data-gallery-image]').forEach((button) => {
    button.addEventListener('click', () => {
        const mainImage = document.querySelector('[data-product-main-image]');
        if (!mainImage) return;
        mainImage.src = button.dataset.galleryImage;
        document.querySelectorAll('.detail-gallery-thumb').forEach((thumb) => thumb.classList.toggle('is-active', thumb === button));
    });
});
</script><?php endif; ?>
<?php shop_footer(); ?>
