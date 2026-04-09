<?php ob_start(); ?>
<h2>Services</h2>
<p><a class="btn" href="<?= url('admin/services/create') ?>">+ Add Service</a></p>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>#</th><th>Name</th><th>Description</th><th>Price</th><th>Active</th><th>Actions</th></tr>
  <?php foreach (($services ?? []) as $s): ?>
  <tr>
    <td><?= e($s->id()) ?></td>
    <td><?= e($s->name()) ?></td>
    <td><?= e($s->description()) ?></td>
    <td><?= e($s->price() !== null ? number_format($s->price(), 2) : '-') ?></td>
    <td><?= $s->active() ? 'Yes' : 'No' ?></td>
    <td>
      <a href="<?= url('admin/services/' . $s->id() . '/edit') ?>">Edit</a>
      <form action="<?= url('admin/services/' . $s->id() . '/delete') ?>" method="post" style="display:inline">
        <button type="submit" onclick="return confirm('Delete this service?')">Delete</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); $title='Services'; include __DIR__ . '/layout.php'; ?>
