<?php use App\Core\Csrf; ob_start(); ?>
<h1>Đăng ký</h1>
<form method="post" action="/register" class="w-50">
  <input type="hidden" name="csrf_token" value="<?= Csrf::generate() ?>">
  <div class="mb-3">
    <label>Tên đăng nhập</label>
    <input type="text" name="username" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Mật khẩu</label>
    <input type="password" name="password" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-success">Đăng ký</button>
</form>
<?php $content = ob_get_clean(); require __DIR__ . '/../layout.php'; ?>
