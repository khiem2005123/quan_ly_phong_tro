<?php use App\Core\Csrf; ob_start(); ?>
<h1>Tạo hợp đồng mới</h1>
<form method="post" action="/contracts/store" class="w-50">
  <input type="hidden" name="csrf_token" value="<?= Csrf::generate() ?>">
  <div class="mb-3">
    <label class="form-label">Phòng</label>
    <select name="room_id" class="form-select" required>
      <?php foreach($rooms as $r): ?>
        <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['title']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Người thuê</label>
    <select name="tenant_id" class="form-select" required>
      <?php foreach($tenants as $t): ?>
        <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['full_name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3">
    <label>Ngày bắt đầu</label>
    <input type="date" name="start_date" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Ngày kết thúc</label>
    <input type="date" name="end_date" class="form-control">
  </div>
  <div class="mb-3">
    <label>Giá thuê (VND)</label>
    <input type="number" name="rent" class="form-control" required>
  </div>
  <button class="btn btn-success">Lưu hợp đồng</button>
</form>
<?php $content = ob_get_clean(); require __DIR__ . '/../layout.php'; ?>
