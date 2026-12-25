<?php
/** @var array $notifications */
$unreadCount = count(array_filter($notifications, static fn(array $n): bool => (int) $n['is_read'] === 0));
?>
<div class="page-head">
  <div>
    <p class="page-eyebrow">Личный кабинет · Уведомления</p>
    <h1 class="page-title">Уведомления</h1>
    <p class="page-lead">Самое важное — сразу: счёт и сумма выделены зелёным, оценка — синим, задания — жёлтым, сообщения — коралловым. Непрочитанные отмечены бейджем «Новое», прочитанные остаются в истории.</p>
  </div>
  <?php if ($unreadCount > 0): ?>
    <form method="post" action="/notifications/read-all">
      <?= csrf_field() ?>
      <input type="hidden" name="redirect_to" value="/notifications">
      <button class="btn btn--primary" type="submit"><?= icon('check') ?> Отметить все прочитанными</button>
    </form>
  <?php endif; ?>
</div>

<?php if (empty($notifications)): ?>
  <section class="card">
    <div class="empty-state">
      <span class="empty-state__icon"><?= icon('bell') ?></span>
      <div><strong>Уведомлений пока нет</strong><p>Когда преподаватель выставит оценку, придёт сообщение или появится счёт, событие появится здесь.</p></div>
    </div>
  </section>
<?php else: ?>
  <div class="notif-page-list">
    <?php foreach ($notifications as $notification): ?>
      <?php $isUnread = (int) $notification['is_read'] === 0; ?>
      <form method="post" action="/notifications/<?= (int) $notification['id'] ?>/read" class="notif-page-item<?= $isUnread ? ' is-unread' : ' is-read' ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="redirect_to" value="/notifications">
        <?php require TEMPLATES_DIR . '/app/partials/notification_card.php'; ?>
      </form>
    <?php endforeach; ?>
  </div>

  <div class="notif-legend" aria-label="Обозначения уведомлений">
    <span class="notif-legend__item notif-legend__item--money"><?= icon('cash') ?> Счёт и оплата — зелёный</span>
    <span class="notif-legend__item notif-legend__item--grade"><?= icon('chart') ?> Оценка — синий</span>
    <span class="notif-legend__item notif-legend__item--homework"><?= icon('homework') ?> Задание — жёлтый</span>
    <span class="notif-legend__item notif-legend__item--message"><?= icon('message') ?> Сообщение — коралловый</span>
    <span class="notif-legend__item notif-legend__item--submission"><?= icon('edit') ?> Работа на проверке — бирюзовый</span>
    <span class="notif-legend__item notif-legend__item--lead"><?= icon('phone') ?> Заявка — оранжевый</span>
  </div>
<?php endif; ?>
