<?php require_once __DIR__ . '/includes/functions.php'; require_once __DIR__ . '/includes/qr.php';
$order_id=(int)($_GET['order']??0);
$st=$pdo->prepare('SELECT o.*, u.name, u.email FROM orders o LEFT JOIN users u ON u.id=o.user_id WHERE o.id=?'); $st->execute([$order_id]); $o=$st->fetch();
if(!$o){ http_response_code(404); exit('Order not found'); }
$it=$pdo->prepare('SELECT * FROM order_items WHERE order_id=?'); $it->execute([$order_id]); $items=$it->fetchAll();
if(isset($_GET['pdf']) && $_GET['pdf']=='1'){ ob_start(); } header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><title>فاکتور #<?= $o['id'] ?></title>
<style>body{font-family:tahoma, sans-serif}.tbl{border-collapse:collapse;width:800px;margin:auto}.tbl td,.tbl th{border:1px solid #ccc;padding:8px}</style></head><body>
<h3 style="text-align:center">فاکتور فروش - <?= e(APP_NAME) ?></h3>
<p style="text-align:center">سفارش #<?= $o['id'] ?> • کد پیگیری: <?= e($o['tracking_code']) ?> • وضعیت: <?= e($o['status']) ?></p>
<table class="tbl"><thead><tr><th>کالا</th><th>تعداد</th><th>قیمت</th><th>جمع</th></tr></thead><tbody>
<?php foreach($items as $r): ?><tr><td><?= e($r['title']) ?></td><td><?= $r['qty'] ?></td><td><?= number_format($r['price']) ?></td><td><?= number_format($r['qty']*$r['price']) ?></td></tr><?php endforeach; ?>
</tbody></table>
<p style="text-align:center">مبلغ کل: <b><?= number_format($o['amount']) ?></b> تومان</p>
<div style="text-align:center;margin-top:10px">
  <img src="<?= qr_data_uri('order:'+strval($o['id']).'|amount:'+strval($o['amount']).'|tracking:'+strval($o['tracking_code'])) ?>" alt="QR" width="180" height="180">
</div>
<?php if(isset($_GET['pdf']) && $_GET['pdf']=='1'){ $html = ob_get_clean(); require_once __DIR__.'/vendor/dompdf_integration.php'; render_invoice_pdf($html,'invoice-'. $o['id'] .'.pdf'); } ?></body></html>
