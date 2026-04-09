<?php ob_start(); $isEdit = ($mode ?? '') === 'edit'; ?>
<h2><?= $isEdit ? 'Edit User' : 'Add User' ?></h2>
<?php if (!empty($_SESSION['flash_error'])): ?>
  <p style="color:#c00"><?= e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?></p>
<?php endif; ?>
<form method="post" action="<?= $isEdit ? url('admin/users/' . $user->id()) : url('admin/users') ?>">
  <div style="margin-bottom:10px">
    <label>Name<br><input type="text" name="name" value="<?= e($user->name()) ?>" required></label>
  </div>
  <div style="margin-bottom:10px">
    <label>Email<br><input type="email" name="email" value="<?= e($user->email()) ?>" required></label>
  </div>
  <div style="margin-bottom:10px">
    <label>Phone<br><input type="text" name="phone" value="<?= e($user->phone()) ?>"></label>
  </div>
  <div style="margin-bottom:10px">
    <label>Role<br>
      <select name="role">
        <?php $roles = ['client','staff','admin']; foreach ($roles as $r): ?>
          <option value="<?= e($r) ?>" <?= ($user->role() ?? 'client') === $r ? 'selected' : '' ?>><?= e(ucfirst($r)) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </div>
  <div style="margin-bottom:10px">
    <label><?= $isEdit ? 'New password (leave blank to keep)' : 'Password' ?><br>
      <input type="password" name="password" <?= $isEdit ? '' : 'required' ?>></label>
  </div>
  <button class="btn" type="submit"><?= $isEdit ? 'Save changes' : 'Create user' ?></button>
  <a class="btn" href="<?= url('admin/users') ?>">Cancel</a>
</form>
<?php $content = ob_get_clean(); $title = $isEdit ? 'Edit User' : 'Add User'; include __DIR__ . '/layout.php'; ?>
