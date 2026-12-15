<?php
require __DIR__ . '/config/bootstrap.php';
$parentId = require_parent();
$res = (new ScreeningController())->result($parentId, (int)($_GET['record_id'] ?? 0));
if (!$res) { flash('error', 'Report not found.'); redirect('index.php'); }
$r = $res['record'];
$risk = $r['risk_level'];
$advice = [
  'Low'    => 'The score is in the low range. No immediate action is needed. If you still have concerns about your child\'s development, please speak with a healthcare professional. You may screen again if your child is younger than 24 months.',
  'Medium' => 'The score is in the medium range. We recommend completing a follow-up screening and speaking with a healthcare professional about your child\'s development.',
  'High'   => 'The score is in the high range. We recommend arranging an assessment with a healthcare professional or developmental specialist as soon as possible. Early support makes a difference.',
];
$pageTitle = 'Screening Report';
include __DIR__ . '/includes/header.php';
?>
<h1>Screening Report</h1>
<div class="report">
  <p><strong>Child:</strong> <?= e($r['child_name']) ?> &nbsp; <strong>Date:</strong> <?= e($r['screening_date']) ?></p>
  <p class="score"><?= (int)$r['total_score'] ?><span>/20</span>
     <span class="risk <?= strtolower($risk) ?>"><?= e($risk) ?> risk</span></p>
  <p><?= e($advice[$risk]) ?></p>
  <p class="disclaimer"><strong>Important:</strong> this is an early screening result and not a diagnosis.</p>
</div>

<h2>Your answers</h2>
<table class="table">
  <tr><th>#</th><th>Question</th><th>Answer</th><th>Counted as risk?</th></tr>
  <?php foreach ($res['items'] as $n => $it): $fail = ScoringEngine::itemFails($it['scoring_rule'], $it['answer']); ?>
  <tr class="<?= $fail ? 'flagged' : '' ?>">
    <td><?= $n + 1 ?></td><td><?= e($it['question_text']) ?></td><td><?= e($it['answer']) ?></td><td><?= $fail ? 'Yes (1 point)' : 'No' ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<p><a class="btn" href="index.php">Back to dashboard</a></p>
<?php include __DIR__ . '/includes/footer.php'; ?>
