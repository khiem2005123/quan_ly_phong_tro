<?php use App\Core\Csrf; ob_start(); ?>
<h1>Sửa thông tin phòng</h1>
<form method="post" action="/rooms/update" enctype="multipart/form-data" class="w-50">
  <input type="hidden" name="csrf_token" value="<?= Csrf::generate() ?>">
  <input type="hidden" name="id" value="<?= $room['id'] ?>">

  <div class="mb-3">
    <label class="form-label">Tên phòng</label>
    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($room['title']) ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Giá thuê (VND)</label>
    <input type="number" name="price" class="form-control" value="<?= $room['price'] ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Trạng thái</label>
    <select name="status" class="form-select">
      <option value="vacant" <?= $room['status']=='vacant'?'selected':'' ?>>Trống</option>
      <option value="occupied" <?= $room['status']=='occupied'?'selected':'' ?>>Đã thuê</option>
      <option value="maintenance" <?= $room['status']=='maintenance'?'selected':'' ?>>Bảo trì</option>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Ảnh mới (nếu có)</label>
    <input type="file" name="image" class="form-control" accept="image/*">
  </div>
  <button class="btn btn-success">Lưu thay đổi</button>
</form>
<?php $content = ob_get_clean(); require __DIR__ . '/../layout.php'; ?>
