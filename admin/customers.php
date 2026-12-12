<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
require_admin();
$customers = database()->query("SELECT u.id, u.name, u.email, u.created_at, COUNT(o.id) AS order_count, COALESCE(SUM(CASE WHEN o.status <> 'Dibatalkan' THEN o.total ELSE 0 END), 0) AS spent FROM users u LEFT JOIN orders o ON o.user_id = u.id WHERE u.role = 'customer' GROUP BY u.id, u.name, u.email, u.created_at ORDER BY u.created_at DESC")->fetchAll();
admin_header('Pelanggan', 'customers');
?>
<section class="admin-panel"><div class="panel-title"><div><p class="admin-kicker">KOMUNITAS YSR</p><h2>Daftar pelanggan</h2></div><span class="subtle-count"><?= count($customers) ?> pelanggan</span></div>
<?php if ($customers): ?><div class="table-scroll"><table class="admin-table"><thead><tr><th>Pelanggan</th><th>Email / No. HP</th><th>Bergabung</th><th>Pesanan</th><th>Total belanja</th></tr></thead><tbody><?php foreach ($customers as $customer): ?><tr><td><div class="customer-cell"><span class="customer-avatar"><?= e(mb_strtoupper(mb_substr($customer['name'], 0, 1))) ?></span><strong><?= e($customer['name']) ?></strong></div></td><td><?= e($customer['email']) ?></td><td><?= date('d M Y', strtotime($customer['created_at'])) ?></td><td><?= (int) $customer['order_count'] ?></td><td><?= rupiah((int) $customer['spent']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><div class="admin-empty">Belum ada akun pelanggan.</div><?php endif; ?></section>
<?php admin_footer(); ?>
