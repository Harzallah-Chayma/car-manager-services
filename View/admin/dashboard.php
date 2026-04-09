<?php ob_start(); ?>
<h2>Admin Dashboard</h2>
<p>Overview with quick links and stats.</p>
<?php $content = ob_get_clean(); $title='Admin Dashboard'; include __DIR__ . '/layout.php'; ?>
