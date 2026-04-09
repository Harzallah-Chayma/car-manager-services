<?php ob_start(); ?>
<h2>Customers</h2>
<p>Customer directory.</p>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
  <tr><td>John Smith</td><td>john@example.com</td><td>+44 123 4567</td><td><a href="#">View</a></td></tr>
</table>
<?php $content = ob_get_clean(); $title='Customers'; include __DIR__ . '/layout.php'; ?>
