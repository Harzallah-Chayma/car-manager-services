<?php ob_start(); ?>
<h2>Welcome</h2>

<?php $isLogged = !empty($_SESSION['user']); ?>
<p>
  <a class="btn" href="<?= $isLogged ? url('client/booking')
    : (url('client/login') . '?next=' . rawurlencode(url('client/booking'))) ?>">Book</a>

  <a class="btn" href="<?= $isLogged ? url('client/my-bookings')
    : (url('client/login') . '?next=' . rawurlencode(url('client/my-bookings'))) ?>">My bookings</a>
</p>

<?php $content = ob_get_clean(); $title='Home'; include __DIR__ . '/layout.php'; ?>
