<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
require_admin();

$pdo = database();
$id = (string) ($_GET['id'] ?? $_POST['id'] ?? '');
$editing = $id !== '';
$errors = [];
$existing = null;
if ($editing) {
    $statement = $pdo->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
    $statement->execute([$id]);
    $existing = $statement->fetch();
    if (!$existing) {
        header('Location: products.php');
        exit;
    }
}
$form = [
    'name' => $existing['name'] ?? '',
    'category' => $existing['category'] ?? '',
    'tone' => $existing['tone'] ?? '',
    'price' => $existing['price'] ?? '',
    'material' => $existing['material'] ?? '',
    'description' => $existing['description'] ?? '',
    'color' => $existing['color'] ?? 'sand',
    'badge' => $existing['badge'] ?? 'Koleksi YSR',
    'is_active' => (int) ($existing['is_active'] ?? 1),
];
$colors = ['sand', 'rose', 'olive', 'plum'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['name', 'category', 'tone', 'price', 'material', 'description', 'color', 'badge'] as $field) {
        $form[$field] = trim((string) ($_POST[$field] ?? ''));
    }
    $form['is_active'] = isset($_POST['is_active']) ? 1 : 0;
    if (!verify_csrf()) {
        $errors[] = 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    }
    foreach (['name' => 'Nama produk', 'category' => 'Kategori', 'tone' => 'Warna', 'material' => 'Bahan', 'description' => 'Deskripsi', 'badge' => 'Label produk'] as $field => $label) {
        if ($form[$field] === '') {
            $errors[] = $label . ' wajib diisi.';
        }
    }
    $form['price'] = (int) $form['price'];
    if ($form['price'] < 1 || $form['price'] > 100000000) {
        $errors[] = 'Harga harus lebih dari Rp0 dan maksimal Rp100.000.000.';
    }
    if (!in_array($form['color'], $colors, true)) {
        $errors[] = 'Pilih warna ilustrasi yang tersedia.';
    }

    $newImagePath = $existing['image_path'] ?? null;
    $uploaded = $_FILES['image'] ?? null;
    if ($uploaded && $uploaded['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($uploaded['error'] !== UPLOAD_ERR_OK || $uploaded['size'] > 3 * 1024 * 1024) {
            $errors[] = 'Foto gagal diunggah atau ukurannya lebih dari 3 MB.';
        } else {
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($uploaded['tmp_name']);
            $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            if (!isset($extensions[$mime])) {
                $errors[] = 'Format foto harus JPG, PNG, atau WEBP.';
            }
        }
    }

    if (!$errors) {
        $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $form['name']) ?? '', '-'));
        $slug = $slug !== '' ? substr($slug, 0, 65) : 'produk-ysr';
        if ($editing) {
            $productId = $id;
        } else {
            $productId = $slug;
            $check = $pdo->prepare('SELECT COUNT(*) FROM products WHERE id = ?');
            $check->execute([$productId]);
            if ((int) $check->fetchColumn() > 0) {
                $productId .= '-' . strtolower(bin2hex(random_bytes(3)));
            }
        }

        if ($uploaded && $uploaded['error'] === UPLOAD_ERR_OK) {
            $uploadDirectory = dirname(__DIR__) . '/upload/products';
            if (!is_dir($uploadDirectory)) {
                mkdir($uploadDirectory, 0755, true);
            }
            $fileName = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
            if (move_uploaded_file($uploaded['tmp_name'], $uploadDirectory . '/' . $fileName)) {
                $newImagePath = 'upload/products/' . $fileName;
            } else {
                $errors[] = 'Foto tidak dapat disimpan. Pastikan folder upload dapat ditulisi.';
            }
        }

        if (!$errors) {
            $values = [$form['name'], $form['category'], $form['tone'], $form['price'], $form['material'], $form['description'], $form['color'], $form['badge'], $newImagePath, $form['is_active']];
            if ($editing) {
                $values[] = $productId;
                $statement = $pdo->prepare('UPDATE products SET name = ?, category = ?, tone = ?, price = ?, material = ?, description = ?, color = ?, badge = ?, image_path = ?, is_active = ? WHERE id = ?');
            } else {
                array_unshift($values, $productId);
                $statement = $pdo->prepare('INSERT INTO products (id, name, category, tone, price, material, description, color, badge, image_path, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            }
            $statement->execute($values);
            if ($existing && $existing['image_path'] && $newImagePath !== $existing['image_path'] && str_starts_with($existing['image_path'], 'upload/products/')) {
                $oldImage = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $existing['image_path']);
                if (is_file($oldImage)) {
                    unlink($oldImage);
                }
            }
            $_SESSION['admin_flash'] = $editing ? 'Produk berhasil diperbarui.' : 'Produk baru berhasil ditambahkan.';
            header('Location: products.php');
            exit;
        }
    }
}

admin_header($editing ? 'Edit Produk' : 'Tambah Produk', 'products');
?>
<div class="form-page-top"><a class="admin-text-link" href="products.php">← Kembali ke produk</a></div>
<?php foreach ($errors as $error): ?><div class="admin-alert error"><?= e($error) ?></div><?php endforeach; ?>
<form class="admin-panel product-editor" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?><?php if ($editing): ?><input type="hidden" name="id" value="<?= e($id) ?>"><?php endif; ?>
    <div class="panel-title"><div><p class="admin-kicker">KATALOG TOKO</p><h2><?= $editing ? 'Perbarui detail produk' : 'Informasi produk baru' ?></h2></div></div>
    <div class="admin-form-grid">
        <label>Nama produk<input type="text" name="name" required maxlength="160" value="<?= e($form['name']) ?>"></label>
        <label>Kategori / model<input type="text" name="category" list="ysr-product-categories" required maxlength="80" placeholder="Pilih atau ketik model hijab" value="<?= e($form['category']) ?>"><datalist id="ysr-product-categories"><option value="Hijab Instan Reguler"><option value="Hijab Instan Syar'i"><option value="Hijab Instan Premium Two Tone"><option value="Square Hijab"><option value="Pashmina"><option value="Baju"><option value="Aksesoris"></datalist><small>Masukkan satu produk untuk setiap warna dan harga.</small></label>
        <label>Warna / varian<input type="text" name="tone" required maxlength="80" placeholder="Contoh: Mocca" value="<?= e($form['tone']) ?>"></label>
        <label>Harga (Rp)<input type="number" name="price" required min="1" max="100000000" value="<?= e($form['price']) ?>"></label>
        <label>Bahan<input type="text" name="material" required maxlength="120" value="<?= e($form['material']) ?>"></label>
        <label>Label produk<input type="text" name="badge" required maxlength="60" value="<?= e($form['badge']) ?>"></label>
        <label>Warna ilustrasi<select name="color" required><?php foreach ($colors as $color): ?><option value="<?= e($color) ?>" <?= $form['color'] === $color ? 'selected' : '' ?>><?= ucfirst($color) ?></option><?php endforeach; ?></select></label>
        <label class="file-field">Foto produk <small>JPG, PNG, WEBP · maks 3 MB</small><input type="file" name="image" accept="image/jpeg,image/png,image/webp"><?php if ($existing && $existing['image_path']): ?><img class="current-product-image" src="../<?= e($existing['image_path']) ?>" alt="Foto produk saat ini"><?php endif; ?></label>
        <label class="wide-field">Deskripsi<textarea name="description" required rows="5"><?= e($form['description']) ?></textarea></label>
        <label class="checkbox-field"><input type="checkbox" name="is_active" value="1" <?= $form['is_active'] ? 'checked' : '' ?>> Tampilkan produk di katalog</label>
    </div>
    <div class="form-actions"><a class="admin-button secondary" href="products.php">Batal</a><button class="admin-button primary" type="submit"><?= $editing ? 'Simpan perubahan' : 'Tambah produk' ?></button></div>
</form>
<?php admin_footer(); ?>
