<?php
require __DIR__ . '/config/bootstrap.php';
$parentId = require_parent();
$ctl = new ScreeningController();
$history = $ctl->history($parentId);
$pageTitle = 'Dashboard';
include __DIR__ . '/includes/header.php';
?>
<h1>Parent Dashboard</h1>
<p><a class="btn" href="screening_start.php">Start M-CHAT-R Screening</a></p>

<h2>Screening history</h2>
<?php if (!$history): ?><p>No screenings yet.</p><?php else: ?>
<table class="table">
  <tr><th>Child</th><th>Date</th><th>Status</th><th>Score</th><th>Risk</th><th></th></tr>
  <?php foreach ($history as $h): ?>
  <tr>
    <td><?= e($h['child_name']) ?></td>
    <td><?= e($h['screening_date']) ?></td>
    <td><?= $h['status'] === 'Draft' ? 'Paused (draft)' : 'Completed' ?></td>
    <td><?= $h['total_score'] !== null ? e($h['total_score']) . '/20' : '-' ?></td>
    <td><?= $h['risk_level'] ? '<span class="risk ' . strtolower($h['risk_level']) . '">' . e($h['risk_level']) . '</span>' : '-' ?></td>
    <td><?php if ($h['status'] === 'Draft'): ?><a href="screening_form.php?child_id=<?= (int)$h['child_id'] ?>">Resume</a>
        <?php else: ?><a href="screening_result.php?record_id=<?= (int)$h['record_id'] ?>">View report</a><?php endif; ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
