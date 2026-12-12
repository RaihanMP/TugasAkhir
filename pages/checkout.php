<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';

if (!current_user()) {
    header('Location: account.php?mode=register&next=checkout');
    exit;
}
if (!cart_details()) {
    header('Location: cart.php');
    exit;
}

$shippingCost = 15000;
$errors = [];
$user = current_user();
$form = [
    'customer_name' => $user['name'],
    'phone' => '',
    'address' => '',
    'notes' => '',
    'payment_method' => 'transfer',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $key => $default) {
        $form[$key] = trim((string) ($_POST[$key] ?? $default));
    }
    if (!verify_csrf()) {
        $errors[] = 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    }
    if (mb_strlen($form['customer_name']) < 2 || mb_strlen($form['customer_name']) > 120) {
        $errors[] = 'Nama penerima harus terdiri dari 2 sampai 120 karakter.';
    }
    if (!preg_match('/^[0-9+() .-]{8,30}$/', $form['phone'])) {
        $errors[] = 'Masukkan nomor telepon yang valid.';
    }
    if (mb_strlen($form['address']) < 10 || mb_strlen($form['address']) > 2000) {
        $errors[] = 'Alamat lengkap minimal 10 karakter.';
    }
    if (mb_strlen($form['notes']) > 500) {
        $errors[] = 'Catatan maksimal 500 karakter.';
    }
    if (!in_array($form['payment_method'], ['transfer', 'cod'], true)) {
        $errors[] = 'Pilih metode pembayaran yang tersedia.';
    }

    $items = cart_details();
    if (!$items) {
        $errors[] = 'Keranjangmu kosong.';
    }

    if (!$errors) {
        $subtotal = cart_subtotal();
        $total = $subtotal + $shippingCost;
        $orderNumber = 'YSR-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        try {
            $pdo = database();
            $pdo->beginTransaction();
            $order = $pdo->prepare('INSERT INTO orders (order_number, user_id, customer_name, phone, address, notes, payment_method, subtotal, shipping_cost, total) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $order->execute([
                $orderNumber,
                $user['id'],
                $form['customer_name'],
                $form['phone'],
                $form['address'],
                $form['notes'] !== '' ? $form['notes'] : null,
                $form['payment_method'],
                $subtotal,
                $shippingCost,
                $total,
            ]);
            $orderId = (int) $pdo->lastInsertId();
            $orderItem = $pdo->prepare('INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, subtotal) VALUES (?, ?, ?, ?, ?, ?)');
            foreach ($items as $item) {
                $orderItem->execute([$orderId, $item['id'], $item['name'], $item['price'], $item['quantity'], $item['subtotal']]);
            }
            $pdo->commit();
            unset($_SESSION['cart']);
            header('Location: order_success.php?number=' . urlencode($orderNumber));
            exit;
        } catch (PDOException $exception) {
            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = 'Pesanan belum bisa disimpan. Pastikan MySQL aktif dan database config/database.sql sudah diimpor.';
        }
    }
}

$items = cart_details();
shop_header('Checkout');
?>
<section class="shop-heading checkout-heading">
    <p class="eyebrow">LANGKAH TERAKHIR</p>
    <h1>Selesaikan <em>pesananmu</em></h1>
    <p>Pastikan alamat dan detail pesanan sudah benar.</p>
</section>
<div class="checkout-steps"><span class="complete">01 <small>Keranjang</small></span><i></i><span class="complete">02 <small>Akun</small></span><i></i><span class="current">03 <small>Checkout</small></span></div>
<?php foreach ($errors as $error): ?><div class="notice notice-error checkout-notice"><?= e($error) ?></div><?php endforeach; ?>
<form class="checkout-layout" method="post" action="checkout.php">
    <section class="checkout-form-card">
        <div class="panel-heading"><div><p class="eyebrow">PENGIRIMAN</p><h2>Ke mana pesanan dikirim?</h2></div><span class="signed-in">Akun: <?= e($user['identifier'] ?? $user['email'] ?? '') ?></span></div>
        <?= csrf_field() ?>
        <label>Nama penerima<input type="text" name="customer_name" required maxlength="120" autocomplete="name" value="<?= e($form['customer_name']) ?>"></label>
        <label>Nomor telepon<input type="tel" name="phone" required maxlength="30" autocomplete="tel" placeholder="Contoh: 0812 3456 7890" value="<?= e($form['phone']) ?>"></label>
        <label>Alamat lengkap<textarea name="address" required minlength="10" maxlength="2000" autocomplete="street-address" rows="4" placeholder="Nama jalan, nomor rumah, kecamatan, kota, kode pos"><?= e($form['address']) ?></textarea></label>
        <label>Catatan untuk penjual <span class="optional">(opsional)</span><textarea name="notes" maxlength="500" rows="2" placeholder="Warna atau instruksi pengiriman khusus"><?= e($form['notes']) ?></textarea></label>
        <fieldset class="payment-options"><legend>Metode pembayaran</legend>
            <label class="payment-option"><input type="radio" name="payment_method" value="transfer" <?= $form['payment_method'] === 'transfer' ? 'checked' : '' ?>><span><strong>Transfer bank</strong><small>Tunggu konfirmasi YSR mengenai detail rekening setelah pesanan dibuat.</small></span></label>
            <label class="payment-option"><input type="radio" name="payment_method" value="cod" <?= $form['payment_method'] === 'cod' ? 'checked' : '' ?>><span><strong>Bayar di tempat (COD)</strong><small>Bayar kepada kurir saat pesanan diterima.</small></span></label>
        </fieldset>
    </section>
    <aside class="summary-card checkout-summary">
        <h2>Pesananmu <span><?= cart_quantity() ?> item</span></h2>
        <div class="checkout-products">
            <?php foreach ($items as $item): ?><div class="checkout-product"><div><strong><?= e($item['name']) ?></strong><small><?= e($item['tone']) ?> · <?= (int) $item['quantity'] ?> pcs</small></div><b><?= rupiah($item['subtotal']) ?></b></div><?php endforeach; ?>
        </div>
        <div class="summary-row"><span>Subtotal</span><strong><?= rupiah(cart_subtotal()) ?></strong></div>
        <div class="summary-row"><span>Ongkos kirim</span><strong><?= rupiah($shippingCost) ?></strong></div>
        <div class="summary-total"><span>Total pembayaran</span><strong><?= rupiah(cart_subtotal() + $shippingCost) ?></strong></div>
        <button class="button button-dark button-full" type="submit">Buat pesanan <span>→</span></button>
        <p class="secure-note">Pesanan akan tersimpan di akun YSR-mu.</p>
    </aside>
</form>
<?php shop_footer(); ?>
