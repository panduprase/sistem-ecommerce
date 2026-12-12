<?php
require_once __DIR__.'/includes/functions.php'; require_login(); deny_admin_store_access(); verify_csrf();
$cart=$_SESSION['cart']??[];if(!$cart)redirect('/cart.php');
if($_SERVER['REQUEST_METHOD']==='POST'){
$pdo=db();
try{$pdo->beginTransaction();$ids=array_keys($cart);$marks=implode(',',array_fill(0,count($ids),'?'));$s=$pdo->prepare("SELECT * FROM products WHERE id IN ($marks) AND is_active=1 FOR UPDATE");$s->execute($ids);$products=$s->fetchAll();
$map=[];foreach($products as $p)$map[$p['id']]=$p;$subtotal=0;
foreach($cart as $id=>$qty){if(!isset($map[$id])||(int)$map[$id]['stock']<(int)$qty)throw new RuntimeException('Stok produk tidak mencukupi.');$subtotal+=(float)$map[$id]['price']*(int)$qty;}
$shipping=(float)setting('shipping_cost','10000');$total=$subtotal+$shipping;$code='PZ'.date('ymd').strtoupper(bin2hex(random_bytes(3)));
$s=$pdo->prepare('INSERT INTO orders(order_code,user_id,recipient,phone,shipping_address,notes,subtotal,shipping_cost,total,payment_method) VALUES(?,?,?,?,?,?,?,?,?,?)');
$s->execute([$code,current_user()['id'],trim($_POST['recipient']??''),trim($_POST['phone']??''),trim($_POST['address']??''),trim($_POST['notes']??''),$subtotal,$shipping,$total,$_POST['payment_method']??'Transfer Bank']);
$orderId=(int)$pdo->lastInsertId();$ins=$pdo->prepare('INSERT INTO order_items(order_id,product_id,product_name,price,quantity,subtotal) VALUES(?,?,?,?,?,?)');$upd=$pdo->prepare('UPDATE products SET stock=stock-? WHERE id=?');
foreach($cart as $id=>$qty){$p=$map[$id];$ins->execute([$orderId,$id,$p['name'],$p['price'],$qty,$p['price']*$qty]);$upd->execute([$qty,$id]);}
$pdo->commit();unset($_SESSION['cart']);flash('success','Pesanan berhasil dibuat: '.$code);redirect('/my-orders.php');
}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();flash('error',$e instanceof RuntimeException?$e->getMessage():'Checkout gagal. Periksa data dan coba kembali.');}
}
$pageTitle='Checkout';require __DIR__.'/includes/header.php';?>
<form class="panel form" method="post"><?= csrf_field() ?><h1>Checkout</h1><label>Nama penerima</label><input name="recipient" value="<?= e(current_user()['name']) ?>" required><label>No. HP</label><input name="phone" required><label>Alamat lengkap</label><textarea name="address" required></textarea><label>Metode pembayaran</label><select name="payment_method"><option>Transfer Bank</option><option>COD</option><option>E-Wallet</option></select><label>Catatan (opsional)</label><textarea name="notes"></textarea><p class="muted">Ongkir: <?= rupiah(setting('shipping_cost','10000')) ?>. Total produk dihitung saat pesanan disimpan.</p><button class="btn">Buat Pesanan</button></form>
<?php require __DIR__.'/includes/footer.php';?>
