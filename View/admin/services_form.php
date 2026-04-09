<?php ob_start(); $isEdit = ($mode ?? '') === 'edit'; ?>
<h2><?= $isEdit ? 'Edit Service' : 'Add Service' ?></h2>
<?php if (!empty($_SESSION['flash_error'])): ?>
  <p style="color:#c00"><?= e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?></p>
<?php endif; ?>
<form method="post" action="<?= $isEdit ? url('admin/services/' . $service->id()) : url('admin/services') ?>">
  <div style="margin-bottom:10px">
    <label>Name<br><input type="text" name="name" value="<?= e($service->name()) ?>" required></label>
  </div>
  <div style="margin-bottom:10px">
    <label>Description<br><textarea name="description" rows="3"><?= e($service->description()) ?></textarea></label>
  </div>
  <div style="margin-bottom:10px">
    <label>Price (£)<br><input type="number" step="0.01" name="price" value="<?= $service->price() !== null ? e($service->price()) : '' ?>"></label>
  </div>
  <div style="margin-bottom:10px">
    <label><input type="checkbox" name="active" <?= $service->active() ? 'checked' : '' ?>> Active</label>
  </div>
  <button class="btn" type="submit"><?= $isEdit ? 'Save changes' : 'Create service' ?></button>
  <a class="btn" href="<?= url('admin/services') ?>">Cancel</a>
</form>
<?php $content = ob_get_clean(); $title = $isEdit ? 'Edit Service' : 'Add Service'; include __DIR__ . '/layout.php'; ?>
