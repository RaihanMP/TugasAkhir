<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
require_admin();

$pdo = database();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (string) ($_POST['id'] ?? '');
    if (!verify_csrf()) {
        $errors[] = 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    } else {
        $statement = $pdo->prepare('SELECT image_path FROM products WHERE id = ?');
        $statement->execute([$id]);
        $imagePath = $statement->fetchColumn();
        $delete = $pdo->prepare('DELETE FROM products WHERE id = ?');
        $delete->execute([$id]);
        if ($imagePath && str_starts_with($imagePath, 'upload/products/')) {
            $absoluteImage = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $imagePath);
            if (is_file($absoluteImage)) {
                unlink($absoluteImage);
            }
        }
        $_SESSION['admin_flash'] = 'Produk berhasil dihapus.';
        header('Location: products.php');
        exit;
    }
}
$flash = $_SESSION['admin_flash'] ?? null;
unset($_SESSION['admin_flash']);
$products = $pdo->query('SELECT id, name, category, tone, price, color, badge, image_path, is_active, created_at FROM products ORDER BY created_at DESC')->fetchAll();
admin_header('Produk', 'products');
?>
<?php if ($flash): ?><div class="admin-alert success"><?= e($flash) ?></div><?php endif; ?>
<?php foreach ($errors as $error): ?><div class="admin-alert error"><?= e($error) ?></div><?php endforeach; ?>
<section class="admin-panel"><div class="panel-title"><div><p class="admin-kicker">KATALOG TOKO</p><h2>Kelola produk</h2></div><a class="admin-button primary" href="product_form.php">+ Tambah produk</a></div>
<?php if ($products): ?><div class="table-scroll"><table class="admin-table product-admin-table"><thead><tr><th>Produk</th><th>Kategori</th><th>Warna</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead><tbody><?php foreach ($products as $product): ?><tr><td><div class="admin-product-cell"><?php if ($product['image_path']): ?><img src="../<?= e($product['image_path']) ?>" alt=""><?php else: ?><span class="admin-product-placeholder color-<?= e($product['color']) ?>"></span><?php endif; ?><div><strong><?= e($product['name']) ?></strong><small><?= e($product['id']) ?></small></div></div></td><td><?= e($product['category']) ?></td><td><?= e($product['tone']) ?></td><td><?= rupiah((int) $product['price']) ?></td><td><span class="status-tag <?= $product['is_active'] ? 'done' : 'cancelled' ?>"><?= $product['is_active'] ? 'Aktif' : 'Disembunyikan' ?></span></td><td><div class="row-actions"><a class="mini-action" href="product_form.php?id=<?= urlencode($product['id']) ?>">Edit</a><form method="post" onsubmit="return confirm(&quot;Yakin hapus produk ini?&quot;)"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($product['id']) ?>"><button class="mini-action danger" type="submit">Hapus</button></form></div></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><div class="admin-empty">Belum ada produk. Tambahkan produk pertama untuk ditampilkan di katalog.</div><?php endif; ?></section>
<?php admin_footer(); ?>
