<?php
require_once __DIR__.'/includes/functions.php'; verify_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){
$s=db()->prepare('SELECT * FROM users WHERE email=?');$s->execute([trim($_POST['email']??'')]);$u=$s->fetch();
if($u&&password_verify($_POST['password']??'',$u['password'])){session_regenerate_id(true);$_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];redirect($u['role']==='admin'?'/admin/index.php':'/index.php');}
flash('error','Email atau password salah.');
}
$pageTitle='Masuk';require __DIR__.'/includes/header.php';?>
<form class="panel form" method="post"><?= csrf_field() ?><h1>Masuk PanzShop</h1><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><button class="btn">Masuk</button><p class="muted">Belum punya akun? <a href="register.php">Daftar</a></p></form>
<?php require __DIR__.'/includes/footer.php';?>
