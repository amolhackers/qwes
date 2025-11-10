<?php require_once __DIR__ . '/includes/header.php'; check_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
  $st=$pdo->prepare('SELECT * FROM users WHERE email=? LIMIT 1'); $st->execute([$email]); $u=$st->fetch();
  if($u && password_verify($pass,$u['password'])){ $_SESSION['user']=$u; header('Location:/'); exit; }
  else flash_set('error','ورود ناموفق');
}
?>
<h3>ورود</h3>
<form method="post" class="row g-2"><?php csrf_field(); ?>
<div class="col-12"><input type="email" class="form-control" name="email" placeholder="ایمیل"></div>
<div class="col-12"><input type="password" class="form-control" name="password" placeholder="رمز عبور"></div>
<div class="col-12"><button class="btn btn-primary">ورود</button></div></form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>