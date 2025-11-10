<?php require_once __DIR__ . '/includes/header.php'; require_login();
$id = (int)($_GET['id'] ?? 0);
$st=$pdo->prepare('SELECT * FROM products WHERE id=? AND status=1'); $st->execute([$id]); $product=$st->fetch();
if(!$product){ echo '<div class="alert alert-danger">محصول ناموجود است</div>'; require_once __DIR__ . '/includes/footer.php'; exit; }
$tracking = 'TRK-'.strtoupper(bin2hex(random_bytes(4)));
$pdo->prepare('INSERT INTO orders (user_id,product_id,amount,status,tracking_code,created_at) VALUES (?,?,?,?,?,NOW())')->execute([current_user()['id'],$product['id'],$product['price'],'pending',$tracking]);
$order_id = $pdo->lastInsertId();
tg_send("🛒 سفارش جدید\nID: #$order_id\nمحصول: {$product['title']}\nمبلغ: {$product['price']}");
if(ZARINPAL_MERCHANT){
  $callback = BASE_URL.'/payment/callback.php?order='.$order_id;
  $payload = ['merchant_id'=>ZARINPAL_MERCHANT,'amount'=>(int)$product['price'],'callback_url'=>$callback,'description'=>"سفارش #$order_id - {$product['title']}"];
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
require_once __DIR__ . '/includes/footer.php'; ?>
