<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title><?= $title ?? 'Quản lý phòng trọ' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">

  <!-- Thanh menu -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 p-3 rounded">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold text-primary" href="/">🏠 Phòng trọ</a>
      <div class="d-flex gap-2">
        <a href="/dashboard" class="btn btn-outline-primary btn-sm">Dashboard</a>
        <a href="/rooms/create" class="btn btn-outline-success btn-sm">+ Phòng</a>
        <a href="/contracts" class="btn btn-outline-secondary btn-sm">Hợp đồng</a>
      </div>

      <div class="ms-auto">
        <?php if (\App\Core\Auth::check()): ?>
          <span class="me-2">Xin chào, <b><?= htmlspecialchars(\App\Core\Auth::user()['username']) ?></b></span>
          <a href="/logout" class="btn btn-outline-danger btn-sm">Đăng xuất</a>
        <?php else: ?>
          <a href="/login" class="btn btn-outline-primary btn-sm">Đăng nhập</a>
          <a href="/register" class="btn btn-outline-success btn-sm">Đăng ký</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <div class="container">
    <?= $content ?? '' ?>
  </div>
</body>
</html>
