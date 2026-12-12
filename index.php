<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Belanja Online';
$products = db()->query('SELECT * FROM products WHERE is_active=1 ORDER BY created_at DESC LIMIT 8')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="hero"><h1>Selamat datang di PanzShop</h1><p>Temukan produk pilihan dengan pengalaman belanja yang mudah dan nyaman.</p><a class="btn" href="products.php">Mulai Belanja</a></section>
<div class="section-head"><h2>Produk Terbaru</h2><a href="products.php">Lihat semua →</a></div>
<div class="grid"><?php foreach($products as $p): ?><article class="card">
<div class="product-img"><?php if($p['image']): ?><img src="<?= e(product_image_url($p['image'])) ?>" alt="<?= e($p['name']) ?>"><?php else: ?>PanzShop<?php endif; ?></div>
<h3><?= e($p['name']) ?></h3><div class="price"><?= rupiah($p['price']) ?></div><p class="muted">Stok: <?= (int)$p['stock'] ?></p><a class="btn dark" href="product.php?id=<?= (int)$p['id'] ?>">Detail Produk</a>
</article><?php endforeach; ?></div>
<?php if(!$products): ?><p class="muted">Belum ada produk. Admin dapat menambahkan produk melalui dashboard.</p><?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
