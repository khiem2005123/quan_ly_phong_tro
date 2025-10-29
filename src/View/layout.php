<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title><?= $title ?? 'Quản lý phòng trọ' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
  <nav class="mb-3">
  <?php if (\App\Core\Auth::check()): ?>
    <span>Xin chào, <?= htmlspecialchars(\App\Core\Auth::user()['username']) ?></span>
    <a href="/logout" class="btn btn-outline-danger btn-sm">Đăng xuất</a>
  <?php else: ?>
    <a href="/login" class="btn btn-outline-primary btn-sm">Đăng nhập</a>
    <a href="/register" class="btn btn-outline-success btn-sm">Đăng ký</a>
  <?php endif; ?>
</nav>

  <div class="container">
    <?= $content ?? '' ?>
  </div>
</body>
</html>
