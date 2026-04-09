<?php ob_start(); ?>
<h2>Services</h2>
<style>
  .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:20px}
  .card{border:1px solid #e5e7eb;border-radius:14px;padding:18px;background:#fff}
  .card h3{margin:0 0 8px 0}
  .card p{margin:6px 0}
  .btn{padding:.45rem .8rem;border:1px solid #c9cbd0;border-radius:8px;text-decoration:none}
  .btn:hover{background:#f4f4f5}
</style>

<?php $isLogged = !empty($_SESSION['user']); ?>
<div class="grid">
  <?php foreach ($services as $s): ?>
    <div class="card">
      <h3><?= e($s['name']) ?></h3>
      <p><?= e($s['desc']) ?></p>
      <p>
        <?php
          $bookUrl = url('client/booking') . '?service=' . urlencode($s['name']);
          $href = $isLogged ? $bookUrl : (url('client/login') . '?next=' . rawurlencode($bookUrl));
        ?>
        <a class="btn" href="<?= $href ?>">Book</a>
      </p>
    </div>
  <?php endforeach; ?>
</div>

<?php $content = ob_get_clean(); $title='Services'; include __DIR__ . '/layout.php'; ?>
