<?php
use App\Core\Csrf;
ob_start(); ?>
<h1>Thêm phòng mới</h1>
<form method="post" action="/rooms/store" enctype="multipart/form-data" class="w-50">
  <input type="hidden" name="csrf_token" value="<?= Csrf::generate() ?>">
  <div class="mb-3">
    <label class="form-label">Tên phòng</label>
    <input type="text" name="title" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Giá thuê (VND)</label>
    <input type="number" name="price" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Ảnh phòng</label>
    <input type="file" name="image" accept="image/*" class="form-control">
  </div>
  <button type="submit" class="btn btn-success">Lưu</button>
</form>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
