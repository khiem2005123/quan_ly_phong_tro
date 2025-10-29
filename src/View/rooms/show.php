<?php ob_start(); ?>
<h1>Chi tiết phòng</h1>
<div class="card w-50">
  <?php if ($room['image_path']): ?>
    <img src="/<?= htmlspecialchars($room['image_path']) ?>" class="card-img-top" alt="">
  <?php endif; ?>
  <div class="card-body">
    <h5><?= htmlspecialchars($room['title']) ?></h5>
    <p>Giá: <?= number_format($room['price']) ?> VND</p>
    <p>Trạng thái: <?= htmlspecialchars($room['status']) ?></p>
    <a href="/" class="btn btn-secondary">Quay lại</a>
  </div>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layout.php'; ?>
