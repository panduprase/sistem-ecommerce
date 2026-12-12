<?php
require_once __DIR__.'/includes/functions.php'; deny_admin_store_access(); verify_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){
if(isset($_POST['remove'])){unset($_SESSION['cart'][(int)$_POST['remove']]);}
elseif(isset($_POST['product_id'])){
$id=(int)$_POST['product_id'];$qty=max(1,(int)($_POST['quantity']??1));
$s=db()->prepare('SELECT stock FROM products WHERE id=? AND is_active=1');$s->execute([$id]);$stock=(int)$s->fetchColumn();
if($stock>0){$_SESSION['cart'][$id]=min($stock,($_SESSION['cart'][$id]??0)+$qty);flash('success','Produk ditambahkan ke keranjang.');}
}
redirect('/cart.php');
}
$cart=$_SESSION['cart']??[];$items=[];$total=0;
if($cart){$ids=array_keys($cart);$marks=implode(',',array_fill(0,count($ids),'?'));$s=db()->prepare("SELECT * FROM products WHERE id IN ($marks) AND is_active=1");$s->execute($ids);$items=$s->fetchAll();}
$pageTitle='Keranjang';require __DIR__.'/includes/header.php';?>
<h1>Keranjang Belanja</h1><?php if(!$items): ?><div class="panel">Keranjang masih kosong. <a href="products.php">Belanja sekarang</a>.</div><?php else: ?>
<div class="table-wrap"><table><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr>
<?php foreach($items as $p): $qty=min((int)$p['stock'],(int)$cart[$p['id']]);$sub=$qty*(float)$p['price'];$total+=$sub;?><tr><td><?= e($p['name']) ?></td><td><?= rupiah($p['price']) ?></td><td><?= $qty ?></td><td><?= rupiah($sub) ?></td><td><form method="post"><?= csrf_field() ?><button class="btn red" name="remove" value="<?= (int)$p['id'] ?>">Hapus</button></form></td></tr><?php endforeach; ?>
<tr><th colspan="3">Total</th><th><?= rupiah($total) ?></th><th></th></tr></table></div><p><a class="btn" href="checkout.php">Lanjut Checkout</a></p><?php endif; ?>
<?php require __DIR__.'/includes/footer.php';?>
