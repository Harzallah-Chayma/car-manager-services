<?php ob_start(); ?>
<h2>Users</h2>
<p>Admin/staff user accounts.</p>
<ul>
  <li><a href="#">Invite user</a></li>
</ul>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr>
  <tr><td>Admin</td><td>admin@example.com</td><td>admin</td><td><a href="#">Edit</a></td></tr>
</table>
<?php $content = ob_get_clean(); $title='Users'; include __DIR__ . '/layout.php'; ?>
