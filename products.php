<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle='Katalog Produk';
$q=trim($_GET['q']??'');
$stmt=db()->prepare('SELECT * FROM products WHERE is_active=1 AND name LIKE ? ORDER BY name');
$stmt->execute(['%'.$q.'%']); $products=$stmt->fetchAll();
require __DIR__.'/includes/header.php';
?>
<h1>Katalog Produk</h1><form method="get"><input name="q" value="<?= e($q) ?>" placeholder="Cari produk..."><button class="btn">Cari</button></form><br>
<div class="grid"><?php foreach($products as $p): ?><article class="card"><div class="product-img"><?php if($p['image']): ?><img src="<?= e(product_image_url($p['image'])) ?>" alt="<?= e($p['name']) ?>"><?php else: ?>PanzShop<?php endif; ?></div><h3><?= e($p['name']) ?></h3><div class="price"><?= rupiah($p['price']) ?></div><p class="muted">Stok: <?= (int)$p['stock'] ?></p><a class="btn dark" href="product.php?id=<?= (int)$p['id'] ?>">Lihat Produk</a></article><?php endforeach; ?></div>
<?php if(!$products): ?><p>Produk tidak ditemukan.</p><?php endif; ?>
<?php require __DIR__.'/includes/footer.php'; ?>
