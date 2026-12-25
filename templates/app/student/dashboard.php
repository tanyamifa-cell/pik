<?php
/** @var array $user */
/** @var array $stats */
/** @var array $progress */
/** @var array $lessons */
/** @var array $assignments */
/** @var array $messages */
/** @var int $to_do_count */
/** @var int $submitted_count */
$firstName = explode(' ', trim((string) $user['full_name']))[0] ?? 'друг';
?>
<div class="page-head">
  <div>
    <p class="page-eyebrow">Личный кабинет ученика</p>
    <h1 class="page-title">Привет, <?= e($firstName) ?>!</h1>
    <p class="page-lead">Учись в своём ритме. Здесь собрано всё, что поможет не потеряться: расписание, домашки и прогресс.</p>
  </div>
  <a class="btn btn--primary" href="/student/homework"><?= icon('homework') ?> К домашним заданиям</a>
</div>

<div class="stat-grid">
  <a class="stat-card stat-card--blue stat-card--link" href="/student/progress" title="Открыть успеваемость">
    <span class="stat-card__icon"><?= icon('chart') ?></span>
    <div><span class="stat-card__label">Средний балл</span><strong class="stat-card__value"><?= $stats['avg_grade'] !== null ? e(number_format((float) $stats['avg_grade'], 1, ',', '')) : '—' ?></strong><span class="stat-card__hint">по проверенным работам</span></div>
  </a>
  <a class="stat-card stat-card--green stat-card--link" href="/student/homework?status=done" title="Открыть сданные работы">
    <span class="stat-card__icon"><?= icon('check') ?></span>
    <div><span class="stat-card__label">Сдано работ</span><strong class="stat-card__value"><?= (int) $stats['done_assignments'] ?> <small>из <?= (int) $stats['total_assignments'] ?></small></strong><span class="stat-card__hint"><?= (int) $stats['progress_percent'] ?>% от всех заданий</span></div>
  </a>
  <a class="stat-card stat-card--yellow stat-card--link" href="/student/homework?status=todo" title="Открыть задания к сдаче">
    <span class="stat-card__icon"><?= icon('homework') ?></span>
    <div><span class="stat-card__label">К сдаче</span><strong class="stat-card__value"><?= (int) $to_do_count ?></strong><span class="stat-card__hint">ждут твоего ответа</span></div>
  </a>
  <a class="stat-card stat-card--coral stat-card--link" href="/student/homework?status=submitted" title="Открыть работы на проверке">
    <span class="stat-card__icon"><?= icon('clock') ?></span>
    <div><span class="stat-card__label">На проверке</span><strong class="stat-card__value"><?= (int) $submitted_count ?></strong><span class="stat-card__hint">преподаватель проверит</span></div>
  </a>
</div>

<div class="dash-grid">
  <div class="dash-main">
    <section class="card">
      <div class="card__head">
        <div>
          <h2 class="card__title">Ближайшие занятия</h2>
          <p class="card__sub">Время указано по Сургуту (UTC+5)</p>
        </div>
        <a class="text-link" href="/student/schedule">Всё расписание <?= icon('arrow') ?></a>
      </div>
      <?php require TEMPLATES_DIR . '/app/partials/schedule_list.php'; ?>
    </section>

    <section class="card">
      <div class="card__head">
        <div>
          <h2 class="card__title">Домашние задания</h2>
          <p class="card__sub">Сдавай работы вовремя — преподаватель проверит и даст комментарий</p>
        </div>
        <a class="text-link" href="/student/homework">Все задания <?= icon('arrow') ?></a>
      </div>

      <?php if (empty($assignments)): ?>
        <div class="empty-state"><span class="empty-state__icon"><?= icon('homework') ?></span><div><strong>Заданий пока нет</strong><p>Когда преподаватель добавит задание, оно появится здесь.</p></div></div>
      <?php else: ?>
        <div class="task-list">
          <?php foreach ($assignments as $assignment): ?>
            <?php $meta = status_meta((string) $assignment['status']); ?>
            <a class="task-row" href="/student/homework/<?= (int) $assignment['id'] ?>">
              <span class="task-row__subject <?= e(subject_class((string) $assignment['color'])) ?>"><?= e($assignment['subject']) ?></span>
              <span class="task-row__body">
                <strong><?= e($assignment['title']) ?></strong>
                <span><?= e($assignment['group_title']) ?><?php if (!empty($assignment['due_at'])): ?> · до <?= e(format_date_ru($assignment['due_at'], true)) ?><?php endif; ?></span>
              </span>
              <span class="badge <?= e($meta['class']) ?>"><?= e($meta['label']) ?></span>
              <span class="task-row__arrow"><?= icon('arrow') ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </div>

  <aside class="dash-side">
    <section class="card">
      <div class="card__head">
        <div>
          <h2 class="card__title">Мой прогресс</h2>
          <p class="card__sub">По каждому предмету</p>
        </div>
      </div>
      <?php if (empty($progress)): ?>
        <div class="empty-state"><span class="empty-state__icon"><?= icon('book') ?></span><div><strong>Ты пока не записан в группы</strong><p>Обратитесь к администратору школы.</p></div></div>
      <?php else: ?>
        <div class="progress-list">
          <?php foreach ($progress as $item): ?>
            <div class="progress-item">
              <div class="progress-item__head">
                <div><strong><?= e($item['subject']) ?></strong><span><?= e($item['group_title']) ?></span></div>
                <span class="progress-item__value"><?= (int) $item['progress_percent'] ?>%</span>
              </div>
              <div class="progress progress--<?= e($item['color']) ?>"><span style="width: <?= (int) $item['progress_percent'] ?>%"></span></div>
              <div class="progress-item__meta">
                <span>Сдано: <?= (int) $item['done_count'] ?> из <?= (int) $item['total_assignments'] ?></span>
                <span><?= $item['avg_grade'] !== null ? 'Средний балл: ' . e(number_format((float) $item['avg_grade'], 1, ',', '')) : 'Оценок пока нет' ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <section class="card">
      <div class="card__head">
        <div>
          <h2 class="card__title">Сообщения</h2>
          <p class="card__sub">От преподавателей</p>
        </div>
        <a class="text-link" href="/messages">Все <?= icon('arrow') ?></a>
      </div>
      <?php if (empty($messages)): ?>
        <div class="empty-state empty-state--compact"><span class="empty-state__icon"><?= icon('message') ?></span><div><strong>Пока тихо</strong><p>Здесь появятся объявления и личные сообщения.</p></div></div>
      <?php else: ?>
        <div class="message-preview-list">
          <?php foreach ($messages as $message): ?>
            <article class="message-preview">
              <div class="message-preview__head">
                <strong><?= e($message['sender_name']) ?></strong>
                <span><?= e(format_date_ru($message['created_at'])) ?></span>
              </div>
              <p><?= e(mb_strimwidth($message['body'], 0, 140, '…')) ?></p>
              <span class="badge badge--gray"><?= $message['recipient_type'] === 'group' ? 'Группе «' . e((string) $message['group_title']) . '»' : 'Лично тебе' ?></span>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </aside>
</div>
