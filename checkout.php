<?php require_once __DIR__ . '/includes/header.php'; require_login();
$items = cart_items(); if(!$items){ echo '<div class="alert alert-info">سبد خالی است</div>'; require_once __DIR__ . '/includes/footer.php'; exit; }
$tot = cart_totals();
if($_SERVER['REQUEST_METHOD']==='POST'){
  check_csrf();
  // create order + items
  $tracking = 'TRK-'.strtoupper(bin2hex(random_bytes(4)));
  $pdo->prepare('INSERT INTO orders (user_id,product_id,amount,status,tracking_code,created_at) VALUES (?,?,?,?,?,NOW())')->execute([current_user()['id'], null, $tot['pay'],'pending',$tracking]);
  $order_id = $pdo->lastInsertId();
  $st=$pdo->prepare('INSERT INTO order_items (order_id,product_id,price,qty,title,variant_id,variant_title) VALUES (?,?,?,?,?,?,?)');
  foreach($items as $it){ $st->execute([$order_id,$it['id'],$it['price'],$it['qty'],$it['title'],$it['variant_id']??null,$it['variant_title']??null]); }
  // Increase coupon used
  if(!empty($_SESSION['cart']['coupon']['id'])){
    $pdo->prepare('UPDATE coupons SET used=used+1 WHERE id=?')->execute([$_SESSION['cart']['coupon']['id']]);
  }
  tg_send("🛒 سفارش جدید (سبد)\nID: #$order_id\nآیتم‌ها: ".count($items)."\nمبلغ: ".$tot['pay']);
  log_activity('order_create',['order'=>$order_id,'amount'=>$tot['pay']]);
  // Zarinpal
  if(ZARINPAL_MERCHANT){
    $callback = BASE_URL.'/payment/callback.php?order='.$order_id;
    $payload = ['merchant_id'=>ZARINPAL_MERCHANT,'amount'=>(int)$tot['pay'],'callback_url'=>$callback,'description'=>"سفارش #$order_id سبد خرید"];
    $api = ZARINPAL_SANDBOX ? 'https://sandbox.zarinpal.com/pg/rest/WebGate/PaymentRequest.json' : 'https://api.zarinpal.com/pg/v4/payment/request.json';
    $ch=curl_init($api); curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>1,CURLOPT_POST=>1,CURLOPT_HTTPHEADER=>['Content-Type: application/json'],CURLOPT_POSTFIELDS=>json_encode($payload)]);
    $res=curl_exec($ch); curl_close($ch); $j=json_decode($res,true);
    if(isset($j['data']['authority']) || isset($j['authority'])){
      $auth=$j['data']['authority']??$j['authority']; $gateway=(ZARINPAL_SANDBOX?'https://sandbox.zarinpal.com/pg/StartPay/':'https://www.zarinpal.com/pg/StartPay/').$auth;
      header('Location: '.$gateway); exit;
    } else { echo '<div class="alert alert-danger">خطا در ایجاد تراکنش</div>'; }
  } else {
    echo '<div class="alert alert-warning">پرداخت آزمایشی فعال است.</div>';
    echo '<a class="btn btn-success" href="/payment/callback.php?Status=OK&Authority=TEST&order='.$order_id.'">تایید پرداخت آزمایشی</a>';
  }
}
?>
<h3>تایید و پرداخت</h3>
<form method="post" class="card p-3"><?php csrf_field(); ?>
<table class="table"><thead><tr><th>محصول</th><th>قیمت</th><th>تعداد</th><th>جمع</th></tr></thead><tbody>
<?php foreach($items as $it): ?><tr><td><?= e($it['title']) ?></td><td><?= number_format($it['price']) ?></td><td><?= $it['qty'] ?></td><td><?= number_format($it['total']) ?></td></tr><?php endforeach; ?>
</tbody></table>
<div class="alert alert-info">مبلغ قابل پرداخت: <b><?= number_format($tot['pay']) ?></b> تومان</div>
<button class="btn btn-success">پرداخت</button>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
