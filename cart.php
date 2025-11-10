<?php require_once __DIR__ . '/includes/header.php';
if(isset($_GET['add'])){ $vid = (int)($_GET['variant_id']??0); if($vid){ cart_add_variant((int)$_GET['add'],$vid,(int)($_GET['qty']??1)); } else { cart_add((int)$_GET['add'], (int)($_GET['qty']??1)); } flash_set('success','به سبد اضافه شد'); header('Location:/cart.php'); exit; }
if($_SERVER['REQUEST_METHOD']==='POST'){
  check_csrf();
  if(isset($_POST['update'])){
    foreach(($_POST['qty']??[]) as $pid=>$qty){ cart_set((int)$pid, (int)$qty); }
    flash_set('success','سبد به‌روزرسانی شد');
  }
  if(isset($_POST['coupon']) && $_POST['coupon']){
    $r = coupon_apply(trim($_POST['coupon']));
    flash_set($r['ok']?'success':'error', $r['msg']);
  }
  header('Location:/cart.php'); exit;
}
$items = cart_items(); $tot = cart_totals();
?>
<h3>سبد خرید</h3>
<?php if(!$items): ?><div class="alert alert-info">سبد شما خالی است.</div><?php else: ?>
<form method="post" class="card p-3"><?php csrf_field(); ?>
<table class="table align-middle">
<thead><tr><th>محصول</th><th>قیمت</th><th>تعداد</th><th>جمع</th></tr></thead>
<tbody>
<?php foreach($items as $it): ?>
<tr>
  <td><a class="text-decoration-none" href="/products/view.php?id=<?= $it['id'] ?>"><?= e($it['title']) ?></a><?php if(!empty($it['variant_title'])): ?><div class="text-muted small">گزینه: <?= e($it['variant_title']) ?></div><?php endif; ?></td>
  <td><?= number_format($it['price']) ?> تومان</td>
  <td style="max-width:120px"><input type="number" name="qty[<?= ($it['variant_id']? $it['id'].':'.$it['variant_id'] : $it['id']) ?>]" value="<?= $it['qty'] ?>" min="0" class="form-control"></td>
  <td><?= number_format($it['total']) ?> تومان</td>
</tr>
<?php endforeach; ?>
</tbody></table>
<div class="row g-2">
  <div class="col-md-6"><input class="form-control" name="coupon" placeholder="کد تخفیف"></div>
  <div class="col-md-6 text-end"><button name="update" class="btn btn-outline-primary">به‌روزرسانی</button> <a href="/checkout.php" class="btn btn-success">ادامه فرایند خرید</a></div>
</div>
</form>
<div class="card p-3 mt-3">
  <div>جمع کل: <b><?= number_format($tot['sum']) ?></b> تومان</div>
  <div>تخفیف: <b><?= number_format($tot['discount']) ?></b> تومان</div>
  <div>مبلغ قابل پرداخت: <b><?= number_format($tot['pay']) ?></b> تومان</div>
</div>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
