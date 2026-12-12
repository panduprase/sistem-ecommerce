<?php
require_once __DIR__.'/includes/functions.php';
$stmt=db()->prepare('SELECT * FROM products WHERE id=? AND is_active=1'); $stmt->execute([(int)($_GET['id']??0)]); $p=$stmt->fetch();
if(!$p){http_response_code(404);exit('Produk tidak ditemukan');}
$pageTitle=$p['name']; require __DIR__.'/includes/header.php';
?>
<div class="panel" style="display:grid;grid-template-columns: minmax(0,1fr) minmax(0,1fr);gap:25px;margin-top:28px">
<div class="product-img" style="height:320px"><?php if($p['image']): ?><img src="<?= e(product_image_url($p['image'])) ?>" alt="<?= e($p['name']) ?>"><?php else: ?>PanzShop<?php endif; ?></div>
<div><h1><?= e($p['name']) ?></h1><div class="price"><?= rupiah($p['price']) ?></div><p><?= nl2br(e($p['description'])) ?></p><p>Stok tersedia: <?= (int)$p['stock'] ?></p>
<?php if($p['stock']>0): ?><form method="post" action="cart.php"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>"><label>Jumlah</label><input type="number" name="quantity" min="1" max="<?= (int)$p['stock'] ?>" value="1"><br><button class="btn">Tambah ke Keranjang</button></form><?php else: ?><p class="muted">Stok habis.</p><?php endif; ?></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
