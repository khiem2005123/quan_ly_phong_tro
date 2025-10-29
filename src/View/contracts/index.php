<?php ob_start(); ?>
<h1>Danh sách hợp đồng</h1>
<a href="/contracts/create" class="btn btn-primary mb-3">+ Tạo hợp đồng</a>
<table class="table table-striped">
  <thead>
    <tr>
      <th>ID</th><th>Phòng</th><th>Người thuê</th>
      <th>Giá thuê</th><th>Bắt đầu</th><th>Kết thúc</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($contracts as $c): ?>
    <tr>
      <td><?= $c['id'] ?></td>
      <td><?= htmlspecialchars($c['room_title']) ?></td>
      <td><?= htmlspecialchars($c['tenant_name']) ?></td>
      <td><?= number_format($c['rent']) ?> VND</td>
      <td><?= $c['start_date'] ?></td>
      <td><?= $c['end_date'] ?: '-' ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php $content = ob_get_clean(); require __DIR__ . '/../layout.php'; ?>
