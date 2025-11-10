<?php require_once __DIR__ . '/includes/header.php';
$cats = $pdo->query('SELECT * FROM categories ORDER BY id DESC')->fetchAll();
$products = $pdo->query('SELECT * FROM products WHERE status=1 ORDER BY id DESC LIMIT 8')->fetchAll();
$posts = $pdo->query('SELECT * FROM posts ORDER BY id DESC LIMIT 3')->fetchAll();
$sliders = $pdo->query('SELECT * FROM sliders WHERE status=1 ORDER BY id DESC LIMIT 5')->fetchAll();
?>
<section class="mb-4">
  <div class="swiper hero-swiper">
    <div class="swiper-wrapper">
      <?php foreach($sliders as $s): ?>
      <div class="swiper-slide">
        <a href="<?= e($s['link']) ?>"><img src="/<?= e($s['image']) ?>" class="w-100" style="height:360px;object-fit:cover"></a>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="swiper-pagination"></div>
  </div>
</section>

<section class="mb-4">
  <div class="row g-3">
    <?php foreach($cats as $c): ?>
      <div class="col-6 col-md-3">
        <a class="card card-hover p-3 text-center text-decoration-none" href="/products/list.php?cat=<?= $c['id'] ?>">
          <div class="fw-bold"><?= e($c['name']) ?></div>
          <div class="small text-muted">مشاهده محصولات</div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="mb-4">
  <div class="d-flex align-items-center justify-content-between mb-2"><h5 class="m-0">محصولات جدید</h5></div>
  <div class="row g-3">
    <?php foreach($products as $p): ?>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card product-card card-hover h-100">
          <img src="/<?= e($p['image']?:'assets/images/placeholder.jpg') ?>" class="w-100">
          <div class="p-3">
            <div class="fw-semibold"><?= e($p['title']) ?></div>
            <div class="text-muted small"><?= number_format($p['price']) ?> تومان</div>
            <div class="mt-2 d-flex gap-2">
              <a href="/products/view.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary">جزئیات</a>
              <a href="#" data-quick="<?= $p['id'] ?>" class="btn btn-sm btn-outline-secondary">نمایش سریع</a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="mb-4">
  <div class="d-flex align-items-center justify-content-between mb-2"><h5 class="m-0">آخرین اخبار و آموزش‌ها</h5></div>
  <div class="row g-3">
    <?php foreach($posts as $post): ?>
      <div class="col-md-4">
        <a class="card card-hover h-100 text-decoration-none text-dark" href="/news/view.php?id=<?= $post['id'] ?>">
          <img src="/<?= e($post['image']?:'assets/images/placeholder.jpg') ?>" class="w-100" style="height:160px;object-fit:cover">
          <div class="p-3"><div class="fw-semibold"><?= e($post['title']) ?></div><div class="small text-muted"><?= e(mb_substr(strip_tags($post['content']),0,80)) ?>...</div></div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<div class="quickview-backdrop"></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
