<?php ob_start(); ?>
<h2>Book an appointment</h2>
<form method="post" action="<?= url('client/booking') ?>">
  <p><label>Your name <input name="customer_name" required></label></p>
  <p><label>Phone <input name="phone"></label></p>
  <p><label>Service <input name="service_type" value="<?= e($service ?? '') ?>" required></label></p>
  <p><label>Date <input type="date" name="start_at" value="<?= date('Y-m-d') ?>" required></label></p>
  <button class="btn">Submit</button>
</form>
<?php $content = ob_get_clean(); $title='Book'; include __DIR__ . '/layout.php'; ?>
