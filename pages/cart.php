<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        http_response_code(400);
        exit('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    }

    $action = (string) ($_POST['action'] ?? '');
    $id = (string) ($_POST['product_id'] ?? '');
    $products = ysr_products();

    if ($action === 'add' && isset($products[$id])) {
        $quantity = max(1, min(99, (int) ($_POST['quantity'] ?? 1)));
        $_SESSION['cart'][$id] = min(99, (int) ($_SESSION['cart'][$id] ?? 0) + $quantity);
        $_SESSION['flash'] = $products[$id]['name'] . ' ditambahkan ke keranjang.';
    } elseif ($action === 'update') {
        foreach ($_POST['quantity'] ?? [] as $productId => $quantity) {
            if (isset($products[$productId])) {
                $quantity = (int) $quantity;
                if ($quantity <= 0) {
                    unset($_SESSION['cart'][$productId]);
                } else {
                    $_SESSION['cart'][$productId] = min(99, $quantity);
                }
            }
        }
        $_SESSION['flash'] = 'Keranjang berhasil diperbarui.';
    } elseif ($action === 'remove' && isset($products[$id])) {
        unset($_SESSION['cart'][$id]);
        $_SESSION['flash'] = 'Produk dihapus dari keranjang.';
    }
    header('Location: cart.php');
    exit;
}

$items = cart_details();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
shop_header('Keranjang Belanja');
?>
<section class="shop-heading">
    <p class="eyebrow">YSR HIJAB LOOK</p>
    <h1>Keranjang <em>belanja</em></h1>
    <p>Periksa kembali pilihan hijabmu sebelum melanjutkan.</p>
</section>

<?php if ($flash): ?><div class="notice notice-success"><?= e($flash) ?></div><?php endif; ?>

<?php if (!$items): ?>
    <section class="empty-state">
        <span class="empty-icon">♡</span>
        <h2>Keranjangmu masih kosong</h2>
        <p>Yuk, temukan hijab yang paling cocok dengan gayamu.</p>
        <a class="button button-dark" href="../index.php#produk">Jelajahi koleksi <span>→</span></a>
    </section>
<?php else: ?>
    <div class="cart-layout">
        <section class="cart-panel">
            <div class="panel-heading"><h2>Produk pilihanmu</h2><span><?= count($items) ?> jenis produk</span></div>
            <form method="post" action="cart.php">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="update">
                <div class="cart-items">
                    <?php foreach ($items as $item): ?>
                        <article class="cart-item">
                            <div class="mini-product mini-product-<?= e($item['color']) ?>"><span></span></div>
                            <div class="cart-item-info"><h3><?= e($item['name']) ?></h3><p>Warna: <?= e($item['tone']) ?></p><strong><?= rupiah($item['price']) ?></strong></div>
                            <label class="quantity-field"><span>Jumlah</span><input type="number" min="0" max="99" name="quantity[<?= e($item['id']) ?>]" value="<?= (int) $item['quantity'] ?>" aria-label="Jumlah <?= e($item['name']) ?>"></label>
                            <div class="item-total"><strong><?= rupiah($item['subtotal']) ?></strong><button class="remove-button" type="submit" form="remove-<?= e($item['id']) ?>">Hapus</button></div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <button class="button button-outline" type="submit">Perbarui keranjang</button>
            </form>
            <?php foreach ($items as $item): ?>
                <form id="remove-<?= e($item['id']) ?>" method="post" action="cart.php" class="hidden-form">
                    <?= csrf_field() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?= e($item['id']) ?>">
                </form>
            <?php endforeach; ?>
        </section>
        <aside class="summary-card">
            <h2>Ringkasan belanja</h2>
            <div class="summary-row"><span>Subtotal</span><strong><?= rupiah(cart_subtotal()) ?></strong></div>
            <p class="summary-note">Ongkir dihitung di halaman checkout.</p>
            <div class="summary-total"><span>Total sementara</span><strong><?= rupiah(cart_subtotal()) ?></strong></div>
            <a class="button button-dark button-full" href="checkout.php">Lanjut ke checkout <span>→</span></a>
            <a class="continue-shopping" href="../index.php#produk">← Lanjut belanja</a>
        </aside>
    </div>
<?php endif; ?>
<?php shop_footer(); ?>
