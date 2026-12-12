<?php require_once __DIR__ . '/functions.php'; ?>
<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? APP_NAME) ?> - <?= APP_NAME ?></title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head><body>
<header class="topbar"><div class="container nav">
<a class="brand" href="<?= BASE_URL ?>/index.php">Panz<span>Shop</span></a>
<nav>
<?php if (current_user() && current_user()['role'] === 'admin'): ?>
<a href="<?= BASE_URL ?>/admin/index.php">Dashboard Admin</a>
<a href="<?= BASE_URL ?>/logout.php">Keluar</a>
<?php else: ?>
<a href="<?= BASE_URL ?>/index.php">Beranda</a><a href="<?= BASE_URL ?>/products.php">Produk</a><a href="<?= BASE_URL ?>/cart.php">Keranjang (<?= cart_count() ?>)</a>
<?php if (current_user()): ?>
<a href="<?= BASE_URL ?>/my-orders.php">Pesanan</a>
<a href="<?= BASE_URL ?>/logout.php">Keluar</a>
<?php else: ?><a href="<?= BASE_URL ?>/login.php">Masuk</a><a class="nav-cta" href="<?= BASE_URL ?>/register.php">Daftar</a><?php endif; ?>
<?php endif; ?>
</nav></div></header>
<main class="container">
<?php if ($msg = flash('success')): ?><div class="alert success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($msg = flash('error')): ?><div class="alert error"><?= e($msg) ?></div><?php endif; ?>
