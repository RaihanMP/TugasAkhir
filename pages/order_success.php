<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
$user = current_user();
if (!$user) {
    header('Location: account.php?next=cart');
    exit;
}

$number = trim((string) ($_GET['number'] ?? ''));
$order = null;
if ($number !== '') {
    try {
        $statement = database()->prepare('SELECT order_number, total, payment_method, status, created_at FROM orders WHERE order_number = ? AND user_id = ? LIMIT 1');
        $statement->execute([$number, $user['id']]);
        $order = $statement->fetch() ?: null;
    } catch (PDOException $exception) {
        $order = null;
    }
}
if (!$order) {
    header('Location: ../index.php');
    exit;
}

shop_header('Pesanan Berhasil');
?>
<section class="success-card">
    <div class="success-mark">✓</div>
    <p class="eyebrow">PESANAN DITERIMA</p>
    <h1>Terima kasih, <em><?= e($user['name']) ?>.</em></h1>
    <p>Pesananmu berhasil dibuat dan sedang menunggu konfirmasi dari YSR.</p>
    <div class="order-ticket"><span>Nomor pesanan</span><strong><?= e($order['order_number']) ?></strong><span>Total pembayaran</span><strong><?= rupiah((int) $order['total']) ?></strong><span>Pembayaran</span><strong><?= $order['payment_method'] === 'cod' ? 'Bayar di tempat (COD)' : 'Transfer bank' ?></strong><span>Status</span><strong class="status-pill"><?= e($order['status']) ?></strong></div>
    <a class="button button-dark" href="../index.php">Kembali ke beranda <span>→</span></a>
</section>
<?php shop_footer(); ?>
