<?php ob_start(); ?>
<h2>Create account</h2>

<?php if (!empty($error)): ?>
  <div class="card" style="border-color:#fca5a5;background:#fff1f2;margin-bottom:12px;">
    <?= e($error) ?>
  </div>
<?php endif; ?>

<form method="post" action="<?= url('client/register') ?>" class="card">
  <p><label>Name<br><input type="text" name="name" required value="<?= e($name ?? '') ?>"></label></p>
  <p><label>Email<br><input type="email" name="email" required value="<?= e($email ?? '') ?>"></label></p>
  <p><label>Phone<br><input type="text" name="phone" value="<?= e($phone ?? '') ?>"></label></p>
  <p><label>Password<br><input type="password" name="password" required></label></p>
  <p><button class="btn" type="submit">Sign up</button></p>
</form>
<?php $content = ob_get_clean(); $title='Register'; include __DIR__ . '/layout.php'; ?>
