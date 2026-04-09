<?php ob_start(); ?>
<h2>Services</h2>
<p>Manage service types and pricing.</p>
<ul>
  <li><a href="#">Add new service</a></li>
</ul>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>Name</th><th>Description</th><th>Actions</th></tr>
  <tr><td>Oil &amp; Filter</td><td>Engine oil + OEM filter change.</td><td><a href="#">Edit</a></td></tr>
</table>
<?php $content = ob_get_clean(); $title='Services'; include __DIR__ . '/layout.php'; ?>
