<?php
require __DIR__ . '/config/bootstrap.php';
$parentId = require_parent();
$dao = new NotificationDAO();

$open = null;
if (isset($_GET['id'])) {
    $open = $dao->find((int)$_GET['id'], $parentId);
    if ($open) { $dao->markRead((int)$open['notification_id'], $parentId); $open['status'] = 'Read'; }   // Unread -> Read
}
$list = $dao->listByParent($parentId);
$pageTitle = 'Notifications';
include __DIR__ . '/includes/header.php';
?>
<h1>Notifications &amp; Reminders</h1>
<?php if ($open): ?>
  <div class="report">
    <p class="muted"><?= e($open['created_at']) ?> &middot; <?= e($open['type']) ?></p>
    <p><?= e($open['message']) ?></p>
    <?php if ($open['record_id']): ?>
      <p><a href="<?= $open['type'] === 'Incomplete' ? 'index.php' : 'screening_result.php?record_id=' . (int)$open['record_id'] ?>">Go to screening</a></p>
    <?php endif; ?>
  </div>
<?php endif; ?>

<?php if (!$list): ?><p>No notifications.</p><?php else: ?>
<ul class="notif-list">
<?php foreach ($list as $n): ?>
  <li class="<?= $n['status'] === 'Unread' ? 'unread' : '' ?>">
    <a href="notifications.php?id=<?= (int)$n['notification_id'] ?>">
      <strong><?= e($n['type']) ?></strong> - <?= e(mb_strimwidth($n['message'], 0, 90, '...')) ?>
      <span class="muted"><?= e($n['created_at']) ?></span>
    </a>
  </li>
<?php endforeach; ?>
</ul>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
