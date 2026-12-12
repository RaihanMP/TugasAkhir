<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
require_admin();
$pdo = database();
$summary = $pdo->query("SELECT COUNT(*) AS order_count, COALESCE(SUM(CASE WHEN status <> 'Dibatalkan' THEN total ELSE 0 END), 0) AS revenue, COALESCE(AVG(CASE WHEN status <> 'Dibatalkan' THEN total END), 0) AS average_order FROM orders")->fetch();
$monthly = $pdo->query("SELECT DATE_FORMAT(created_at, '%Y-%m') AS month_key, COUNT(*) AS order_count, COALESCE(SUM(CASE WHEN status <> 'Dibatalkan' THEN total ELSE 0 END), 0) AS revenue FROM orders WHERE created_at >= DATE_SUB(CURRENT_DATE, INTERVAL 6 MONTH) GROUP BY DATE_FORMAT(created_at, '%Y-%m') ORDER BY month_key DESC")->fetchAll();
$maxRevenue = max(1, ...array_map(static fn(array $row): int => (int) $row['revenue'], $monthly ?: [['revenue' => 1]]));
admin_header('Laporan', 'reports');
?>
<section class="stat-grid report-stats"><article class="stat-card"><span class="stat-icon peach">▤</span><div><p>Total Pesanan</p><strong><?= (int) $summary['order_count'] ?></strong><small>seluruh waktu</small></div></article><article class="stat-card"><span class="stat-icon sage">↗</span><div><p>Total Penjualan</p><strong><?= rupiah((int) $summary['revenue']) ?></strong><small>tidak termasuk pesanan batal</small></div></article><article class="stat-card"><span class="stat-icon mauve">◇</span><div><p>Rata-rata Pesanan</p><strong><?= rupiah((int) $summary['average_order']) ?></strong><small>per transaksi</small></div></article></section>
<section class="admin-panel"><div class="panel-title"><div><p class="admin-kicker">PERFORMA TOKO</p><h2>Penjualan per bulan</h2></div><span class="subtle-count">6 bulan terakhir</span></div>
<?php if ($monthly): ?><div class="report-list"><?php foreach ($monthly as $row): $barWidth = max(2, (int) round(((int) $row['revenue'] / $maxRevenue) * 100)); ?><div class="report-row"><div class="report-month"><strong><?= date('F Y', strtotime($row['month_key'] . '-01')) ?></strong><small><?= (int) $row['order_count'] ?> pesanan</small></div><div class="report-bar-track"><span style="width:<?= $barWidth ?>%"></span></div><strong class="report-value"><?= rupiah((int) $row['revenue']) ?></strong></div><?php endforeach; ?></div><?php else: ?><div class="admin-empty">Laporan penjualan akan tampil setelah pesanan pertama dibuat.</div><?php endif; ?></section>
<?php admin_footer(); ?>
