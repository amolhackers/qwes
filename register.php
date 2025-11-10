<?php require_once __DIR__ . '/includes/header.php'; check_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
  if(!$name||!$email||!$pass){ flash_set('error','همه فیلدها الزامی است'); }
  else{
    $st=$pdo->prepare('SELECT id FROM users WHERE email=?'); $st->execute([$email]);
    if($st->fetch()){ flash_set('error','ایمیل قبلا استفاده شده است'); }
    else{ $hash=password_hash($pass,PASSWORD_BCRYPT); $pdo->prepare('INSERT INTO users (name,email,password,role,created_at) VALUES (?,?,?,?,NOW())')->execute([$name,$email,$hash,'user']); flash_set('success','ثبت‌نام موفق. اکنون وارد شوید'); header('Location:/login.php'); exit; }
  }
}
?>
<h3>ثبت‌نام</h3>
<form method="post" class="row g-2"><?php csrf_field(); ?>
<div class="col-12"><input class="form-control" name="name" placeholder="نام"></div>
<div class="col-12"><input type="email" class="form-control" name="email" placeholder="ایمیل"></div>
<div class="col-12"><input type="password" class="form-control" name="password" placeholder="رمز عبور"></div>
<div class="col-12"><button class="btn btn-primary">ثبت‌نام</button></div></form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>