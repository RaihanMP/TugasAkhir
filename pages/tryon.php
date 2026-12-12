<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';

$products = ysr_products();
$tryonColors = [
    'sand' => '#b9967c',
    'rose' => '#bd858a',
    'olive' => '#85836d',
    'plum' => '#76594c',
    'charcoal' => '#45413f',
];
$tryonProducts = array_slice($products, 0, 8, true);
$tryonDefaultProductId = array_key_first($tryonProducts);
foreach ($tryonProducts as $productId => $product) {
    if (strtolower((string) ($product['color'] ?? '')) === 'rose') {
        $tryonDefaultProductId = $productId;
        break;
    }
}
shop_header('Virtual Try-On');
?>
<section class="tryon-page tryon-reference-page">
    <div class="shop-heading">
        <p class="eyebrow">VIRTUAL TRY-ON YSR</p>
        <h1>Coba hijab pilihanmu <em>sebelum membeli</em></h1>
        <p>Pilih hijab, unggah foto, lalu lihat simulasi warnanya di wajahmu.</p>
    </div>

    <div class="tryon-steps-grid">
        <section class="tryon-step-card" aria-labelledby="tryonChoiceTitle">
            <header class="tryon-step-heading">
                <span class="tryon-step-number">1</span>
                <div><h2 id="tryonChoiceTitle">Pilihan Jilbab</h2><p>Katalog koleksi jilbab pilihan</p></div>
            </header>
            <div class="tryon-product-list" role="group" aria-label="Pilih warna dan produk hijab">
                <?php foreach ($tryonProducts as $productId => $product): $tone = strtolower((string) ($product['color'] ?? 'sand')); $hex = $tryonColors[$tone] ?? $tryonColors['sand']; $isSelected = $productId === $tryonDefaultProductId; ?>
                    <button class="tryon-product-choice<?= $isSelected ? ' is-selected' : '' ?>" type="button" data-name="<?= e($product['name']) ?>" data-tone="<?= e($product['tone']) ?>" data-color="<?= e($hex) ?>" aria-pressed="<?= $isSelected ? 'true' : 'false' ?>">
                        <?php if (!empty($product['image_path'])): ?><img src="../<?= e($product['image_path']) ?>" alt="" loading="lazy"><?php else: ?><span class="tryon-product-swatch" style="--tryon-swatch:<?= e($hex) ?>" aria-hidden="true"></span><?php endif; ?>
                        <span class="tryon-choice-copy"><strong><?= e($product['name']) ?></strong><small><?= e($product['tone']) ?></small></span>
                        <span class="tryon-choice-check" aria-hidden="true">✓</span>
                    </button>
                <?php endforeach; ?>
                <?php if (!$tryonProducts): ?><p class="tryon-empty-products">Belum ada produk hijab aktif di katalog.</p><?php endif; ?>
            </div>
            <a class="tryon-browse-link" href="katalog.php">Lihat semua produk <span>→</span></a>
        </section>

        <section class="tryon-step-card" aria-labelledby="tryonPhotoTitle">
            <header class="tryon-step-heading">
                <span class="tryon-step-number">2</span>
                <div><h2 id="tryonPhotoTitle">Foto Anda</h2><p>Unggah foto wajah Anda</p></div>
            </header>
            <label class="tryon-photo-box" id="photoDropZone" for="tryonPhotoInput">
                <img id="tryonPhotoPreview" alt="Pratinjau foto yang dipilih" hidden>
                <span class="tryon-photo-placeholder" id="photoPlaceholder"><span aria-hidden="true">＋</span><strong>Pilih foto dari perangkat</strong><small>Gunakan foto wajah dari depan dengan pencahayaan baik</small></span>
                <span class="tryon-photo-label">Foto Wajah Anda</span>
            </label>
            <input class="tryon-file-input" id="tryonPhotoInput" type="file" accept="image/jpeg,image/png,image/webp" capture="user">
            <label class="tryon-upload-button" for="tryonPhotoInput">Unggah foto</label>
            <p class="tryon-upload-message" id="tryonPhotoMessage" role="status" aria-live="polite">Foto diproses langsung di perangkat dan tidak dikirim ke server.</p>
        </section>

        <section class="tryon-step-card" aria-labelledby="tryonResultTitle">
            <header class="tryon-step-heading">
                <span class="tryon-step-number">3</span>
                <div><h2 id="tryonResultTitle">Hasil Tampilan</h2><p>Tampilan Anda memakai hijab pilihan</p></div>
            </header>
            <div class="tryon-result-frame" id="tryonResultFrame" style="--hijab-color:#b9967c;--hijab-scale:1;--hijab-y:0px">
                <img id="tryonResultPhoto" alt="Foto Anda dengan simulasi warna hijab" hidden>
                <div class="tryon-result-placeholder" id="tryonResultPlaceholder"><span>YSR</span><small>Hasil try-on akan tampil di sini</small></div>
                <img class="tryon-hijab-overlay" id="tryonHijabOverlay" src="../assets/images/hijab-pink-overlay.png" alt="" aria-hidden="true" draggable="false" hidden>
                <span class="tryon-result-label" id="tryonResultLabel" hidden>✓ Tampilan Anda</span>
            </div>
            <div class="tryon-adjustments">
                <label for="tryonScale">Ukuran hijab <output id="tryonScaleOutput">100%</output></label>
                <input id="tryonScale" type="range" min="85" max="120" value="100" aria-label="Sesuaikan ukuran simulasi hijab">
                <label for="tryonPositionX">Posisi horizontal <output id="tryonPositionXOutput">0</output></label>
                <input id="tryonPositionX" type="range" min="-100" max="100" value="0" aria-label="Geser hijab ke kiri atau kanan">
                <label for="tryonPosition">Posisi hijab <output id="tryonPositionOutput">0</output></label>
                <input id="tryonPosition" type="range" min="-30" max="35" value="0" aria-label="Sesuaikan posisi simulasi hijab">
                <p class="tryon-result-note" id="tryonSelectedProduct">Hijab dipilih: Pashmina Ceruty</p>
            </div>
        </section>
    </div>
    <p class="tryon-disclaimer">Hasil ini adalah simulasi warna dan bentuk sederhana. Tampilan dapat berbeda dari hijab asli dan tidak melakukan pemetaan wajah otomatis.</p>
</section>
<script src="../assets/js/tryon.js?v=<?= filemtime(__DIR__ . '/../assets/js/tryon.js') ?>" defer></script>
<?php shop_footer(); ?>
