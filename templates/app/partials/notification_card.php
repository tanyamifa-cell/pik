<?php
/** @var array $notification */
/** @var bool|null $isUnread */
$notifIsUnread = $isUnread ?? ((int) ($notification['is_read'] ?? 0) === 0);
$notifView = notification_view($notification);
?>
<button class="notif-card notif-card--<?= e($notifView['tone']) ?><?= $notifIsUnread ? ' is-unread' : '' ?>" type="submit">
  <span class="notif-card__icon"><?= icon($notifView['icon']) ?></span>
  <span class="notif-card__body">
    <span class="notif-card__meta">
      <span class="notif-card__type"><?= e($notifView['label']) ?></span>
      <?php if ($notifIsUnread): ?><span class="notif-card__new">Новое</span><?php endif; ?>
      <span class="notif-card__time"><?= e(format_date_ru($notification['created_at'], true)) ?></span>
    </span>
    <strong class="notif-card__title"><?= e($notification['title']) ?></strong>
    <span class="notif-card__text"><?= $notifView['body_html'] ?></span>
  </span>
  <span class="notif-card__arrow" aria-hidden="true"><?= icon('chevron-right') ?></span>
</button>
