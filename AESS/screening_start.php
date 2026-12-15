<?php
require __DIR__ . '/config/bootstrap.php';
$parentId = require_parent();
$children = (new ScreeningController())->childrenOf($parentId);
$pageTitle = 'Choose a child';
include __DIR__ . '/includes/header.php';
?>
<h1>Who is being screened?</h1>
<?php if (!$children): ?>
  <div class="alert warn">Please create a child profile first (US002 Manage Profile).</div>
<?php else: ?>
  <div class="cards">
  <?php foreach ($children as $c): ?>
    <a class="card" href="screening_form.php?child_id=<?= (int)$c['child_id'] ?>">
      <strong><?= e($c['name']) ?></strong>
      <span><?= e(age_label(age_in_months($c['date_of_birth']))) ?></span>
    </a>
  <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
