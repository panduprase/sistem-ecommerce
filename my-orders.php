<?php
require_once __DIR__.'/includes/functions.php';require_login();
$s=db()->prepare('SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC');$s->execute([current_user()['id']]);$orders=$s->fetchAll();
$pageTitle='Pesanan Saya';require __DIR__.'/includes/header.php';?><h1>Pesanan Saya</h1><div class="table-wrap"><table><tr><th>Kode</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Pembayaran</th></tr><?php foreach($orders as $o):?><tr><td><?= e($o['order_code']) ?></td><td><?= e($o['created_at']) ?></td><td><?= rupiah($o['total']) ?></td><td><?= e($o['status']) ?></td><td><?= e($o['payment_status']) ?></td></tr><?php endforeach;?></table></div><?php if(!$orders):?><p>Belum ada pesanan.</p><?php endif;?><?php require __DIR__.'/includes/footer.php';?>
