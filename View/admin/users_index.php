<?php ob_start(); ?>
<h2>Users</h2>
<p><a class="btn" href="<?= url('admin/users/create') ?>">+ Add User</a></p>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Actions</th></tr>
  <?php foreach (($users ?? []) as $u): ?>
  <tr>
    <td><?= e($u->id()) ?></td>
    <td><?= e($u->name()) ?></td>
    <td><?= e($u->email()) ?></td>
    <td><?= e($u->phone()) ?></td>
    <td><?= e($u->role()) ?></td>
    <td>
      <a href="<?= url('admin/users/' . $u->id() . '/edit') ?>">Edit</a>
      <form action="<?= url('admin/users/' . $u->id() . '/delete') ?>" method="post" style="display:inline">
        <button type="submit" onclick="return confirm('Delete this user?')">Delete</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); $title='Users'; include __DIR__ . '/layout.php'; ?>
