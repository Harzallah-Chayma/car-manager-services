<h2>Login</h2>

<?php if (!empty($error)): ?>
  <div style="color:#c00; margin:8px 0;"><?= e($error) ?></div>
<?php endif; ?>

<form method="post" action="<?= url('client/login') ?>" class="card">
  <input type="hidden" name="next" value="<?= e($next ?? url('client')) ?>">
  <p><label>Email<br><input type="email" name="email" required value="<?= e($email ?? '') ?>"></label></p>
  <p><label>Password<br><input type="password" name="password" required></label></p>
  <p>
    <button class="btn" type="submit">Login</button>
    <a class="btn" href="<?= url('client/register') ?>">Create account</a>
  </p>
</form>
