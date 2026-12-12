<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
require_admin();

$pdo = database();
$productTotal = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$orderTotal = (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$customerTotal = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$revenue = (int) $pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status <> 'Dibatalkan'")->fetchColumn();
$recentOrders = $pdo->query('SELECT order_number, customer_name, total, status, created_at FROM orders ORDER BY created_at DESC LIMIT 6')->fetchAll();

admin_header('Dashboard', 'dashboard');
?>
<section class="welcome-panel"><div><p>SELAMAT DATANG KEMBALI</p><h2><?= e(current_user()['name'] ?? 'Admin') ?></h2><span>Ringkasan aktivitas toko YSR Hijab Look.</span></div><span class="welcome-mark">YSR</span></section>
<section class="stat-grid">
    <article class="stat-card"><span class="stat-icon mauve" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="m4.5 7.7 7.5 4.2 7.5-4.2M12 12v9"/></svg></span><div><p>Total Produk</p><strong><?= $productTotal ?></strong><small>produk tersimpan</small></div></article>
    <article class="stat-card"><span class="stat-icon peach" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6 7h15l-1.5 9h-12L6 7Z"/><path d="M6 7 5 4H2M9 20h.01M18 20h.01"/></svg></span><div><p>Total Pesanan</p><strong><?= $orderTotal ?></strong><small>pesanan masuk</small></div></article>
    <article class="stat-card"><span class="stat-icon sage" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20v-1.5a6.5 6.5 0 0 1 13 0V20ZM16 4.8a3.5 3.5 0 0 1 0 6.4M18 14a5.5 5.5 0 0 1 3.5 5.1V20"/></svg></span><div><p>Total Pelanggan</p><strong><?= $customerTotal ?></strong><small>akun pelanggan</small></div></article>
    <article class="stat-card"><span class="stat-icon cream" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 20V11M10 20V5M16 20v-7M22 20H2"/><path d="m3 8 6-4 6 5 6-6"/></svg></span><div><p>Total Penjualan</p><strong><?= rupiah($revenue) ?></strong><small>di luar pesanan dibatalkan</small></div></article>
</section>
<section class="admin-panel recent-panel"><div class="panel-title"><div><p class="admin-kicker">AKTIVITAS TOKO</p><h2>Pesanan terbaru</h2></div><a class="admin-text-link" href="orders.php">Lihat semua pesanan →</a></div>
    <?php if ($recentOrders): ?><div class="table-scroll"><table class="admin-table"><thead><tr><th>No. Pesanan</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody><?php foreach ($recentOrders as $order): ?><tr><td><strong><?= e($order['order_number']) ?></strong></td><td><?= e($order['customer_name']) ?></td><td><?= date('d M Y', strtotime($order['created_at'])) ?></td><td><?= rupiah((int) $order['total']) ?></td><td><span class="status-tag <?= e(status_class($order['status'])) ?>"><?= e($order['status']) ?></span></td><td><a class="table-link" href="orders.php">Lihat</a></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><div class="admin-empty">Belum ada pesanan yang masuk.</div><?php endif; ?>
</section>
<?php admin_footer(); ?>
