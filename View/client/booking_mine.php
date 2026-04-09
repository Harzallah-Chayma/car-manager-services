<?php ob_start(); ?>
<h2>My bookings</h2>

<table class="table">
  <thead>
    <tr>
      <th>#</th>
      <th>Date</th>
      <th>Service</th>
      <th>Vehicle</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($bookings as $r): ?>
      <tr>
        <td><?= (int)$r['id'] ?></td>
        <td><?= e($r['reservation_date'] ?? '') ?></td>
        <td><?= e($r['service_type'] ?? '') ?></td>
        <td><?= e(trim(($r['vehicle_make'] ?? '').' '.($r['vehicle_model'] ?? '').' '.($r['vehicle_plate'] ?? ''))) ?></td>
        <td><?= e($r['status'] ?? '') ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php $content = ob_get_clean(); $title='My bookings'; include __DIR__ . '/layout.php'; ?>
