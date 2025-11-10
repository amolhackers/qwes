<?php require_once __DIR__ . '/includes/header.php';
$ids = array_filter(array_map('intval', explode(',', $_GET['ids'] ?? '')));
if(!$ids){ echo '<div class="alert alert-info">محصولی برای مقایسه انتخاب نشده است.</div>'; require_once __DIR__ . '/includes/footer.php'; exit; }
$in = implode(',', $ids);
$rows = $pdo->query('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.id IN ('.$in.')')->fetchAll();
?>
<h3>مقایسه محصولات</h3>
<div class="table-responsive">
<table class="table table-bordered align-middle">
<thead><tr><th>خصوصیت</th><?php foreach($rows as $r): ?><th><?= e($r['title']) ?></th><?php endforeach; ?></tr></thead>
<tbody>
<tr><td>قیمت</td><?php foreach($rows as $r): ?><td><?= number_format($r['price']) ?></td><?php endforeach; ?></tr>
<tr><td>دسته</td><?php foreach($rows as $r): ?><td><?= e($r['category_name']) ?></td><?php endforeach; ?></tr>
<tr><td>موجودی</td><?php foreach($rows as $r): ?><td><?= e($r['stock']) ?></td><?php endforeach; ?></tr>
<tr><td>توضیحات</td><?php foreach($rows as $r): ?><td><?= nl2br(e(mb_substr($r['description'],0,400))) ?></td><?php endforeach; ?></tr>
</tbody></table></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>