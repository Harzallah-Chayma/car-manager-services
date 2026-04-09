<?php /** @var string $title */ /** @var string $content */ ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= e($title ?? APP_NAME) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root{--b:#c9cbd0;--bg:#f7f7f8}
    *{box-sizing:border-box}
    body{font-family:system-ui,Segoe UI,Arial,sans-serif;margin:0;background:#fff;color:#111}
    header{padding:16px 20px;border-bottom:1px solid var(--b);background:#fff;position:sticky;top:0}
    nav a, nav form{margin-right:12px;display:inline-block}
    .btn{padding:.45rem .8rem;border:1px solid var(--b);border-radius:8px;text-decoration:none;color:#111;background:#fff}
    .btn:hover{background:var(--bg)}
    main{padding:20px;max-width:1100px;margin:0 auto}
    hr{margin:14px 0}
  </style>
</head>
<body>
<?php $isLogged = !empty($_SESSION['user']); ?>
<header>
  <nav>
    <a class="btn" href="<?= url('client') ?>">Home</a>
    <a class="btn" href="<?= url('client/services') ?>">Services</a>

    <!-- Login-aware navigation -->
    <a class="btn" href="<?= $isLogged ? url('client/booking')
      : (url('client/login') . '?next=' . rawurlencode(url('client/booking'))) ?>">Book</a>

    <a class="btn" href="<?= $isLogged ? url('client/my-bookings')
      : (url('client/login') . '?next=' . rawurlencode(url('client/my-bookings'))) ?>">My bookings</a>

    <?php if ($isLogged): ?>
      <span style="margin-left:8px;">Hi, <?= e($_SESSION['user']['name'] ?? 'User') ?></span>
      <!-- POST logout to actually end session -->
      <form action="<?= url('client/logout') ?>" method="post" style="display:inline;margin-left:8px">
        <button class="btn" type="submit">Logout</button>
      </form>
    <?php else: ?>
      <a class="btn" href="<?= url('client/login') ?>">Login</a>
      <a class="btn" href="<?= url('client/register') ?>">Register</a>
    <?php endif; ?>
  </nav>
</header>

<main>
  <?= $content ?? '' ?>
</main>
</body>
</html>
