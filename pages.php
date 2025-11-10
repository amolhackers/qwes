<?php require_once __DIR__ . '/includes/header.php';
$slug = trim($_GET['slug'] ?? '');
$st=$pdo->prepare('SELECT * FROM pages WHERE slug=?'); $st->execute([$slug]); $p=$st->fetch();
if(!$p){ echo '<div class="alert alert-info">صفحه‌ای با این آدرس یافت نشد.</div>'; } else {
  echo '<div class="card p-3"><h1 class="h4">'.e($p['title']).'</h1><div>'.$p['content'].'</div></div>';
}
require_once __DIR__ . '/includes/footer.php'; ?>