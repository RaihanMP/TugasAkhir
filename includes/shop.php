<?php
declare(strict_types=1);

function ysr_products(): array
{
    try {
        $statement = database()->query('SELECT p.id, p.name, p.category, p.tone, p.price, p.material, p.description, p.color, p.badge, p.image_path FROM products p WHERE p.is_active = 1 ORDER BY (SELECT COALESCE(SUM(oi.quantity), 0) FROM order_items oi WHERE oi.product_id = p.id) DESC, p.created_at ASC');
        $products = [];
        foreach ($statement->fetchAll() as $row) {
            $gallery = ysr_product_gallery((string) ($row['image_path'] ?? ''));
            $products[$row['id']] = [
                'name' => $row['name'],
                'color' => $row['color'],
                'tone' => $row['tone'],
                'price' => (int) $row['price'],
                'badge' => $row['badge'],
                'category' => $row['category'],
                'material' => $row['material'],
                'description' => $row['description'],
                'image_path' => $row['image_path'],
                'gallery' => $gallery,
            ];
        }
        return $products;
    } catch (Throwable $exception) {
        // Keep the storefront available before the product table is installed.
    }

    return ysr_default_products();
}

function ysr_product_gallery(string $imagePath): array
{
    if ($imagePath === '' || !str_starts_with($imagePath, 'assets/images/products/')) {
        return $imagePath !== '' ? [$imagePath] : [];
    }

    $relativeDirectory = dirname($imagePath);
    $directory = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativeDirectory);
    if (!is_dir($directory)) {
        return [$imagePath];
    }

    $files = [];
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
        foreach (glob($directory . DIRECTORY_SEPARATOR . '*.' . $extension) ?: [] as $file) {
            $files[] = $relativeDirectory . '/' . basename($file);
        }
    }
    natcasesort($files);
    $files = array_values($files);

    return $files ?: [$imagePath];
}

function ysr_default_products(): array
{
    return [
        'pashmina-ceruty' => [
            'name' => 'Pashmina Ceruty', 'color' => 'sand', 'tone' => 'Mocca', 'price' => 85000,
            'badge' => 'Best seller', 'category' => 'Pashmina', 'material' => 'Ceruty premium',
            'description' => 'Pashmina dengan tekstur ringan dan jatuh yang anggun. Mudah dibentuk untuk menemani aktivitas harian maupun acara spesial.',
        ],
        'segi-empat-motif' => [
            'name' => 'Segi Empat Motif', 'color' => 'rose', 'tone' => 'Dusty Pink', 'price' => 75000,
            'badge' => 'Favorit', 'category' => 'Segi Empat', 'material' => 'Voal lembut',
            'description' => 'Hijab segi empat dengan motif lembut dan warna dusty pink yang mudah dipadukan. Bahannya ringan, nyaman, dan mudah dibentuk.',
        ],
        'pashmina-premium' => [
            'name' => 'Pashmina Premium', 'color' => 'olive', 'tone' => 'Olive', 'price' => 95000,
            'badge' => 'New arrival', 'category' => 'Pashmina', 'material' => 'Premium fine voal',
            'description' => 'Pilihan pashmina premium dengan sentuhan warna olive yang tenang. Kainnya lembut dengan tampilan rapi untuk berbagai kesempatan.',
        ],
        'hijab-instan' => [
            'name' => 'Hijab Instan', 'color' => 'plum', 'tone' => 'Coffee', 'price' => 110000,
            'badge' => 'Nyaman dipakai', 'category' => 'Instan', 'material' => 'Jersey premium',
            'description' => 'Hijab instan praktis dengan bahan lentur dan lembut. Tinggal pakai untuk tampilan rapi dan nyaman sepanjang hari.',
        ],
    ];
}
