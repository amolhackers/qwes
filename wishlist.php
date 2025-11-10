<?php require_once __DIR__ . '/includes/header.php';
if(isset($_GET['add'])){ wishlist_add((int)$_GET['add']); flash_set('success','به علاقه‌مندی‌ها افزوده شد'); header('Location:/wishlist.php'); exit; }
if(isset($_GET['remove'])){ wishlist_remove((int)$_GET['remove']); flash_set('success','حذف شد'); header('Location:/wishlist.php'); exit; }
$items = wishlist_items();
$rows=[];
if($items){
  $in = implode(',', array_map('intval',$items));
  $rows = $pdo->query('SELECT id,title,price,image FROM products WHERE id IN ('.$in.')')->fetchAll();
}
?>
<h3>علاقه‌مندی‌ها</h3>
<?php if(!$rows): ?><div class="alert alert-info">موردی ثبت نشده است.</div><?php endif; ?>
<div class="row g-3">
  <?php foreach($rows as $p): ?>
  <div class="col-12 col-md-6 col-lg-4">
    <div class="card product-card card-hover h-100">
      <img src="/<?= e($p['image']?:'assets/images/placeholder.jpg') ?>" class="w-100">
      <div class="p-3">
        <div class="fw-semibold"><?= e($p['title']) ?></div>
        <div class="text-muted small"><?= number_format($p['price']) ?> تومان</div>
        <div class="mt-2 d-flex gap-2">
          <a href="/products/view.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary">مشاهده</a>
          <a href="/wishlist.php?remove=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger">حذف</a>
        </div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
