<?php ob_start(); ?>
<h1 class="mb-3">Danh sách phòng</h1>
<a href="/rooms/create" class="btn btn-primary mb-3">+ Thêm phòng</a>
<div class="row">
<?php foreach ($rooms as $r): ?>
  <div class="col-md-4 mb-3">
    <div class="card">
      <?php if ($r['image_path']): ?>
        <img src="/<?= htmlspecialchars($r['image_path']) ?>" class="card-img-top" alt="">
      <?php endif; ?>
      <div class="card-body">
        <h5><?= htmlspecialchars($r['title']) ?></h5>
        <p>Giá: <?= number_format($r['price']) ?> VND</p>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
