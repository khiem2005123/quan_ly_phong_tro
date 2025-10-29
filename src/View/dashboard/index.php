<?php ob_start(); ?>
<h1 class="mb-4">📊 Dashboard tổng quan</h1>

<div class="row text-center">
  <div class="col-md-3 mb-3">
    <div class="card bg-primary text-white p-3 shadow">
      <h5>Tổng số phòng</h5>
      <h2><?= $roomsTotal ?></h2>
    </div>
  </div>

  <div class="col-md-3 mb-3">
    <div class="card bg-success text-white p-3 shadow">
      <h5>Đang cho thuê</h5>
      <h2><?= $stats['occupied'] ?? 0 ?></h2>
    </div>
  </div>

  <div class="col-md-3 mb-3">
    <div class="card bg-warning text-white p-3 shadow">
      <h5>Phòng trống</h5>
      <h2><?= $stats['vacant'] ?? 0 ?></h2>
    </div>
  </div>

  <div class="col-md-3 mb-3">
    <div class="card bg-secondary text-white p-3 shadow">
      <h5>Bảo trì</h5>
      <h2><?= $stats['maintenance'] ?? 0 ?></h2>
    </div>
  </div>
</div>

<div class="row mt-4">
  <div class="col-md-6 mb-3">
    <div class="card p-3 shadow-sm">
      <h5>Hợp đồng đang hiệu lực</h5>
      <h2><?= $contractsActive ?></h2>
    </div>
  </div>

  <div class="col-md-6 mb-3">
    <div class="card p-3 shadow-sm">
      <h5>Doanh thu tháng này</h5>
      <h2><?= number_format($revenueMonth) ?> VND</h2>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
