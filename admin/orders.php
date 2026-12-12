<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
require_admin();

$pdo = database();
$errors = [];
$statuses = ['Menunggu konfirmasi', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = (int) ($_POST['order_id'] ?? 0);
    $status = (string) ($_POST['status'] ?? '');
    if (!verify_csrf()) {
        $errors[] = 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    } elseif (!in_array($status, $statuses, true) || $orderId < 1) {
        $errors[] = 'Status atau pesanan tidak valid.';
    } else {
        $statement = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $statement->execute([$status, $orderId]);
        $_SESSION['admin_flash'] = 'Status pesanan berhasil diperbarui.';
        header('Location: orders.php');
        exit;
    }
}
$flash = $_SESSION['admin_flash'] ?? null;
unset($_SESSION['admin_flash']);
$orders = $pdo->query("SELECT o.*, u.email AS account_identifier, (SELECT GROUP_CONCAT(CONCAT(oi.product_name, ' ×', oi.quantity) SEPARATOR ', ') FROM order_items oi WHERE oi.order_id = o.id) AS item_summary FROM orders o LEFT JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC")->fetchAll();
admin_header('Pesanan', 'orders');
?>
<?php if ($flash): ?><div class="admin-alert success"><?= e($flash) ?></div><?php endif; ?>
<?php foreach ($errors as $error): ?><div class="admin-alert error"><?= e($error) ?></div><?php endforeach; ?>
<section class="admin-panel"><div class="panel-title"><div><p class="admin-kicker">TRANSAKSI</p><h2>Daftar pesanan</h2></div><span class="subtle-count"><?= count($orders) ?> pesanan</span></div>
<?php if ($orders): ?><div class="table-scroll"><table class="admin-table orders-table"><thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Produk</th><th>Pengiriman</th><th>Pembayaran</th><th>Total</th><th>Status</th><th>Ubah status</th></tr></thead><tbody><?php foreach ($orders as $order): ?><tr><td><strong><?= e($order['order_number']) ?></strong><small><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></small></td><td><?= e($order['customer_name']) ?><small><?= e($order['account_identifier'] ?? '') ?></small></td><td><?= e($order['item_summary'] ?? '—') ?></td><td><?= e($order['phone']) ?><small><?= e($order['address']) ?></small></td><td><?= $order['payment_method'] === 'cod' ? 'COD' : 'Transfer bank' ?></td><td><?= rupiah((int) $order['total']) ?></td><td><span class="status-tag <?= e(status_class($order['status'])) ?>"><?= e($order['status']) ?></span></td><td><form class="inline-status-form" method="post"><?= csrf_field() ?><input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>"><select name="status" aria-label="Status pesanan <?= e($order['order_number']) ?>"><?php foreach ($statuses as $status): ?><option value="<?= e($status) ?>" <?= $order['status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option><?php endforeach; ?></select><button class="mini-action" type="submit">Simpan</button></form></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><div class="admin-empty">Belum ada pesanan yang masuk.</div><?php endif; ?></section>
<?php admin_footer(); ?>
