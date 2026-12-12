<?php
require_once __DIR__.'/includes/functions.php'; verify_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){
$name=trim($_POST['name']??'');$email=filter_var($_POST['email']??'',FILTER_VALIDATE_EMAIL);$password=$_POST['password']??'';
if(!$name||!$email||strlen($password)<8){flash('error','Lengkapi data. Password minimal 8 karakter.');}
else{try{$s=db()->prepare('INSERT INTO users(name,email,password) VALUES(?,?,?)');$s->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);flash('success','Registrasi berhasil. Silakan masuk.');redirect('/login.php');}catch(PDOException){flash('error','Email sudah digunakan.');}}
}
$pageTitle='Daftar';require __DIR__.'/includes/header.php';?>
<form class="panel form" method="post"><?= csrf_field() ?><h1>Buat Akun</h1><label>Nama</label><input name="name" required><label>Email</label><input type="email" name="email" required><label>Password (min. 8 karakter)</label><input type="password" name="password" minlength="8" required><button class="btn">Daftar</button></form>
<?php require __DIR__.'/includes/footer.php';?>
