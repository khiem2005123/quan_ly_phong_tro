<?php use App\Core\Csrf; ob_start(); ?>
<h1 class="mb-3">Danh sách phòng</h1>

<form method="get" class="mb-3">
  <select name="status" class="form-select w-25 d-inline">
    <option value="">-- Tất cả trạng thái --</option>
    <option value="vacant">Trống</option>
    <option value="occupied">Đã thuê</option>
    <option value="maintenance">Bảo trì</option>
  </select>
  <button class="btn btn-secondary btn-sm">Lọc</button>
</form>

<a href="/rooms/create" class="btn btn-primary mb-3">+ Thêm phòng</a>

<div class="row">
<?php foreach ($rooms as $r): ?>
  <div class="col-md-4 mb-3">
    <div class="card shadow-sm">
      <?php if ($r['image_path']): ?>
        <img src="/<?= htmlspecialchars($r['image_path']) ?>" class="card-img-top" alt="">
      <?php endif; ?>
      <div class="card-body">
        <h5><?= htmlspecialchars($r['title']) ?></h5>
        <p>Giá: <?= number_format($r['price']) ?> VND</p>
        <p>Trạng thái: <b><?= htmlspecialchars($r['status']) ?></b></p>
        <a href="/rooms/show?id=<?= $r['id'] ?>" class="btn btn-outline-info btn-sm">Xem</a>
        <a href="/rooms/edit?id=<?= $r['id'] ?>" class="btn btn-outline-warning btn-sm">Sửa</a>
        <form method="post" action="/rooms/delete" class="d-inline">
          <input type="hidden" name="csrf_token" value="<?= Csrf::generate() ?>">
          <input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="btn btn-outline-danger btn-sm" onclick="return confirm('Xóa phòng này?')">Xóa</button>
        </form>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layout.php'; ?>
