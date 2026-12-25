<?php
/** @var array $progress */
/** @var array $stats */
/** @var array $reviewed */
/** @var array $assignments */
?>
<div class="page-head">
  <div>
    <p class="page-eyebrow">Ученик · Успеваемость</p>
    <h1 class="page-title">Успеваемость</h1>
    <p class="page-lead">Средний балл, прогресс по каждому предмету и все проверенные работы с комментариями преподавателей.</p>
  </div>
  <a class="btn btn--ghost" href="/student"><?= icon('arrow') ?> Назад в обзор</a>
</div>

<div class="stat-grid">
  <article class="stat-card stat-card--blue">
    <span class="stat-card__icon"><?= icon('chart') ?></span>
    <div><span class="stat-card__label">Средний балл</span><strong class="stat-card__value"><?= $stats['avg_grade'] !== null ? e(number_format((float) $stats['avg_grade'], 1, ',', '')) : '—' ?></strong><span class="stat-card__hint">по проверенным работам</span></div>
  </article>
  <article class="stat-card stat-card--green">
    <span class="stat-card__icon"><?= icon('check') ?></span>
    <div><span class="stat-card__label">Проверено работ</span><strong class="stat-card__value"><?= (int) $stats['reviewed_assignments'] ?></strong><span class="stat-card__hint">с оценкой и комментарием</span></div>
  </article>
  <article class="stat-card stat-card--yellow">
    <span class="stat-card__icon"><?= icon('homework') ?></span>
    <div><span class="stat-card__label">Сдано работ</span><strong class="stat-card__value"><?= (int) $stats['done_assignments'] ?> <small>из <?= (int) $stats['total_assignments'] ?></small></strong><span class="stat-card__hint"><?= (int) $stats['progress_percent'] ?>% от всех заданий</span></div>
  </article>
  <article class="stat-card stat-card--coral">
    <span class="stat-card__icon"><?= icon('book') ?></span>
    <div><span class="stat-card__label">Предметов</span><strong class="stat-card__value"><?= count($progress) ?></strong><span class="stat-card__hint">в вашем расписании</span></div>
  </article>
</div>

<div class="dash-grid">
  <div class="dash-main">
    <section class="card">
      <div class="card__head">
        <div>
          <h2 class="card__title">Проверенные работы</h2>
          <p class="card__sub">Здесь видны оценки и комментарии преподавателей</p>
        </div>
        <a class="text-link" href="/student/homework?status=reviewed">Все проверенные <?= icon('arrow') ?></a>
      </div>

      <?php if (empty($reviewed)): ?>
        <div class="empty-state"><span class="empty-state__icon"><?= icon('chart') ?></span><div><strong>Проверенных работ пока нет</strong><p>Как только преподаватель проверит домашнее задание, оно появится здесь.</p></div></div>
      <?php else: ?>
        <div class="graded-list">
          <?php foreach ($reviewed as $work): ?>
            <a class="graded-card" href="/student/homework/<?= (int) $work['id'] ?>">
              <span class="grade-pill grade-pill--lg"><?= $work['grade'] !== null ? (int) $work['grade'] : '—' ?></span>
              <span class="graded-card__body">
                <span class="graded-card__top">
                  <strong><?= e($work['title']) ?></strong>
                  <span class="subject-tag <?= e(subject_class((string) $work['color'])) ?>"><?= e($work['subject']) ?></span>
                </span>
                <span class="graded-card__meta"><?= e($work['group_title']) ?> · <?= e($work['teacher_name']) ?> · проверено <?= e(format_date_ru($work['reviewed_at'], true)) ?></span>
                <?php if (!empty($work['feedback'])): ?><span class="graded-card__feedback">«<?= e($work['feedback']) ?>»</span><?php endif; ?>
              </span>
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
          <h2 class="card__title">Прогресс по предметам</h2>
          <p class="card__sub">Сдано заданий и средний балл</p>
        </div>
      </div>
      <?php if (empty($progress)): ?>
        <div class="empty-state empty-state--compact"><span class="empty-state__icon"><?= icon('book') ?></span><div><strong>Пока нет данных</strong><p>Ты ещё не записан в группы.</p></div></div>
      <?php else: ?>
        <div class="progress-list">
          <?php foreach ($progress as $item): ?>
            <div class="progress-item">
              <div class="progress-item__head">
                <div><strong><?= e($item['subject']) ?></strong><span><?= e($item['group_title']) ?> · <?= e($item['teacher_name']) ?></span></div>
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

    <section class="tip-card">
      <span class="tip-card__icon"><?= icon('spark') ?></span>
      <h3>Как считается средний балл</h3>
      <p>Мы берём только проверенные работы с оценкой и считаем среднее по всем предметам. Чем больше работ проверено, тем точнее показатель.</p>
    </section>
  </aside>
</div>
