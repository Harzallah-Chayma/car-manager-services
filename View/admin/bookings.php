<?php ob_start(); ?>
<h2>Bookings</h2>
<p>View and manage all bookings.</p>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>#</th><th>Customer</th><th>Vehicle</th><th>Date</th><th>Status</th><th>Actions</th></tr>
  <tr><td>1</td><td>Jane Doe</td><td>VW Golf</td><td>2025-10-20</td><td>Pending</td><td><a href="#">View</a></td></tr>
</table>
<?php $content = ob_get_clean(); $title='Bookings'; include __DIR__ . '/layout.php'; ?>
