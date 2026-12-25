<?php
/** @var array $messages */
/** @var string $pageSubtitle */
/** @var array $user */
$isParent = $user['role'] === 'parent';
?>
<div class="page-head">
  <div>
    <p class="page-eyebrow"><?= $isParent ? 'Родитель' : 'Ученик' ?> · Сообщения</p>
    <h1 class="page-title">Сообщения</h1>
    <p class="page-lead"><?= e($pageSubtitle) ?></p>
  </div>
  <a class="btn btn--ghost" href="<?= e($isParent ? '/parent' : '/student') ?>"><?= icon('arrow') ?> Назад в обзор</a>
</div>

<?php if (empty($messages)): ?>
  <section class="card">
    <div class="empty-state">
      <span class="empty-state__icon"><?= icon('message') ?></span>
      <div>
        <strong>Сообщений пока нет</strong>
        <p>Когда преподаватель напишет группе или лично, сообщение появится здесь.</p>
      </div>
    </div>
  </section>
<?php else: ?>
  <div class="messages-list">
    <?php foreach ($messages as $message): ?>
      <article class="message-card">
        <div class="message-card__head">
          <div class="message-card__author">
            <span class="avatar <?= e(avatar_class(crc32((string) $message['sender_name']))) ?>"><?= e(initials((string) $message['sender_name'])) ?></span>
            <div>
              <strong><?= e($message['sender_name']) ?></strong>
              <span>Преподаватель · <?= e(format_date_ru($message['created_at'], true)) ?></span>
            </div>
          </div>
          <div class="message-card__badges">
            <?php if ($isParent && !empty($message['student_name'])): ?>
              <span class="badge badge--light">Ребёнок: <?= e($message['student_name']) ?></span>
            <?php endif; ?>
            <span class="badge <?= $message['recipient_type'] === 'group' ? 'badge--blue' : 'badge--yellow' ?>">
              <?= $message['recipient_type'] === 'group' ? 'Группе «' . e((string) $message['group_title']) . '»' : ($isParent ? 'Лично ребёнку' : 'Лично тебе') ?>
            </span>
          </div>
        </div>
        <p class="message-card__body"><?= nl2br(e($message['body'])) ?></p>
      </article>
    <?php endforeach; ?>
  </div>
  <p class="form-hint">Это демо-сообщения. В рабочем проекте здесь можно добавить ответы, вложения и уведомления.</p>
<?php endif; ?>
