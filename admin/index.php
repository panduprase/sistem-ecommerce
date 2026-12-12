<?php
require_once __DIR__.'/../includes/functions.php';require_admin();
$stats=['products'=>db()->query('SELECT COUNT(*) FROM products')->fetchColumn(),'orders'=>db()->query('SELECT COUNT(*) FROM orders')->fetchColumn(),'pending'=>db()->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn(),'revenue'=>db()->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE payment_status='paid'")->fetchColumn()];
$pageTitle='Dashboard Admin';require __DIR__.'/_header.php';?>
<h1>Dashboard Admin</h1><div class="stats"><?php foreach(['Jumlah Produk'=>'products','Total Pesanan'=>'orders','Pesanan Baru'=>'pending','Pendapatan Dibayar'=>'revenue'] as $label=>$key):?><div class="panel stat"><span class="muted"><?= $label ?></span><strong><?= $key==='revenue'?rupiah($stats[$key]):(int)$stats[$key] ?></strong></div><?php endforeach;?></div><div class="panel" style="margin-top:20px"><h3>Selamat datang di panel PanzShop</h3><p>Kelola katalog, stok, pesanan, pelanggan, dan pengaturan toko melalui menu di samping.</p></div>
<?php require __DIR__.'/_footer.php';?>
