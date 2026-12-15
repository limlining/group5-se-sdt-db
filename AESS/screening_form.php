<?php
require __DIR__ . '/config/bootstrap.php';
$parentId = require_parent();
$ctl = new ScreeningController();

$childId = (int)($_GET['child_id'] ?? $_POST['child_id'] ?? 0);
$data = $ctl->begin($parentId, $childId);
if (!$data) { flash('error', 'Child not found.'); redirect('screening_start.php'); }

$answers = $data['answers'];
$missing = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $posted = $_POST['answer'] ?? [];
    $action = $_POST['action'] ?? '';

    if ($action === 'save_draft') {                                   // A1
        $ok = $ctl->saveDraft($parentId, $childId, $posted);
        flash($ok ? 'ok' : 'error', $ok ? 'Your answers were saved. You can continue later - a reminder has been created.'
                                        : 'Could not save your draft. Please try again.');
        redirect('index.php');
    }
    if ($action === 'submit') {
        $res = $ctl->submit($parentId, $childId, $posted);
        if ($res['status'] === 'saved') redirect('screening_result.php?record_id=' . $res['record_id']);
        $answers = $res['answers'] ?? $answers;                       // redisplay what the parent entered
        if ($res['status'] === 'missing') {                           // A2
            $missing = $res['missing'];
            flash('warn', count($missing) . ' question(s) still need an answer. They are highlighted below.');
        } else {                                                      // E1
            flash('error', 'We could not save your screening. Please try again. Your answers are shown below.');
        }
    }
    $data = $ctl->begin($parentId, $childId);
}

$pageTitle = 'M-CHAT-R Screening';
include __DIR__ . '/includes/header.php';
$age = $data['age'];
?>
<h1>M-CHAT-R Screening for <?= e($data['child']['name']) ?></h1>
<p>Age: <?= e(age_label($age)) ?></p>
<?php if ($age < 16 || $age > 30): ?>
  <div class="alert warn">M-CHAT-R is designed for children aged 16-30 months. You can still continue, but please interpret the result with care.</div>
<?php endif; ?>
<p>Please answer every question about how your child <em>usually</em> behaves. If a behaviour is rare, answer as if the child did not do it.</p>

<div class="progress" aria-label="Progress"><div id="progressBar"></div></div>
<p id="progressText" class="muted"></p>

<form method="post" id="screeningForm" novalidate>
  <?= csrf_field() ?>
  <input type="hidden" name="child_id" value="<?= (int)$childId ?>">
  <?php foreach ($data['questions'] as $i => $q): $qid = (int)$q['question_id']; ?>
  <fieldset class="q-card <?= in_array($qid, $missing, true) ? 'missing' : '' ?>" id="q<?= $qid ?>">
    <legend>Question <?= $i + 1 ?> of <?= count($data['questions']) ?></legend>
    <p><?= e($q['question_text']) ?></p>
    <label class="opt"><input type="radio" name="answer[<?= $qid ?>]" value="Yes" <?= ($answers[$qid] ?? '') === 'Yes' ? 'checked' : '' ?>> Yes</label>
    <label class="opt"><input type="radio" name="answer[<?= $qid ?>]" value="No" <?= ($answers[$qid] ?? '') === 'No' ? 'checked' : '' ?>> No</label>
  </fieldset>
  <?php endforeach; ?>

  <div class="actions">
    <button class="btn secondary" type="submit" name="action" value="save_draft">Save &amp; finish later</button>
    <button class="btn" type="submit" name="action" value="submit">Submit</button>
  </div>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
