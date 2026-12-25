<?php
/** @var array $lessons */
$highlightToday = isset($highlightToday) ? (bool) $highlightToday : false;
$todayDate = date('Y-m-d');
if (empty($lessons)): ?>
  <div class="empty-state">
    <span class="empty-state__icon"><?= icon('calendar') ?></span>
    <div>
      <strong>Пока занятий нет</strong>
      <p>Как только преподаватель добавит занятие, оно появится здесь.</p>
    </div>
  </div>
<?php else: ?>
  <div class="schedule-list">
    <?php foreach ($lessons as $lesson): ?>
      <?php
        $ts = strtotime($lesson['starts_at']);
        $isToday = $highlightToday && date('Y-m-d', $ts) === $todayDate;
      ?>
      <article class="schedule-item <?= e(subject_class((string) $lesson['color'])) ?><?= $isToday ? ' is-today' : '' ?>">
        <div class="schedule-item__date">
          <span><?= e($isToday ? 'Сегодня' : day_name_ru($lesson['starts_at'])) ?></span>
          <strong><?= e(date('d', $ts)) ?></strong>
          <small><?= e(short_month_ru($lesson['starts_at'])) ?></small>
        </div>
        <div class="schedule-item__body">
          <div class="schedule-item__top">
            <span class="subject-tag <?= e(subject_class((string) $lesson['color'])) ?>"><?= e($lesson['subject']) ?></span>
            <span class="schedule-item__time"><?= icon('clock') ?> <?= e(format_time($lesson['starts_at'])) ?> · <?= (int) $lesson['duration_min'] ?> мин</span>
            <?php if ($isToday): ?><span class="today-badge">Сегодня</span><?php endif; ?>
          </div>
          <h3 class="schedule-item__title"><?= e($lesson['title']) ?></h3>
          <p class="schedule-item__meta">
            <?= e($lesson['group_title']) ?>
            <?php if (!empty($lesson['teacher_name'])): ?> · <?= e($lesson['teacher_name']) ?><?php endif; ?>
            <?php if (!empty($lesson['room'])): ?> · <?= e($lesson['room']) ?><?php endif; ?>
          </p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
