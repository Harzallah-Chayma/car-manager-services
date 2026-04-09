<?php /** @var string $title */ /** @var string $content */ ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= e(($title ? $title . ' · ' : '') . (APP_NAME ?? 'Admin')) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root{--b:#d0d3d8;--bg:#f5f6f8}
    body{font-family:system-ui,Segoe UI,Arial,sans-serif;margin:0;display:grid;grid-template-columns:260px 1fr;min-height:100vh}
    aside{border-right:1px solid var(--b);padding:20px;background:#fff}
    .brand{font-weight:700;font-size:1.15rem;margin-bottom:14px}
    .nav a{display:block;padding:.52rem .7rem;border-radius:10px;color:#111;text-decoration:none;margin-bottom:6px}
    .nav a:hover{background:var(--bg)}
    header{border-bottom:1px solid var(--b);padding:12px 18px;background:#fff;position:sticky;top:0}
    main{background:#fff}
    .content{padding:20px}
    .btn{padding:.45rem .8rem;border:1px solid var(--b);border-radius:8px;text-decoration:none;color:#111;background:#fff}
    .btn:hover{background:#f5f6f8}
  </style>
</head>
<body>
  <aside>
    <div class="brand"><?= e(APP_NAME) ?> · Admin</div>
    <div class="nav">
      <a href="<?= url('admin') ?>">Dashboard</a>
      <a href="<?= url('admin/services') ?>">Services</a>
      <a href="<?= url('admin/bookings') ?>">Bookings</a>
      <a href="<?= url('admin/customers') ?>">Customers</a>
      <a href="<?= url('admin/users') ?>">Users</a>
      <a href="<?= url('admin/settings') ?>">Settings</a>

      <!-- Working logout (posts to client logout) -->
      <form action="<?= url('client/logout') ?>" method="post" style="margin-top:10px">
        <button class="btn" type="submit">Logout</button>
      </form>
    </div>
  </aside>
  <div>
    <header>
      <strong><?= e($title ?? 'Admin') ?></strong>
    </header>
    <main class="content">
      <?= $content ?? '' ?>
    </main>
  </div>
</body>
</html>
