<?php
/** @var array $assignments */
/** @var array $groups */
/** @var int|null $selectedGroupId */
/** @var string $statusFilter */
$count = count($assignments);
$makeUrl = static function (string $status, ?int $groupId): string {
    $params = [];
    if ($status !== '') {
        $params['status'] = $status;
    }
    if ($groupId !== null) {
        $params['group_id'] = $groupId;
    }
    return '/student/homework' . ($params ? '?' . http_build_query($params) : '');
};
$statusTabs = [
    '' => 'Все',
    'todo' => 'К сдаче',
    'submitted' => 'На проверке',
    'reviewed' => 'Проверено',
    'done' => 'Сдано',
];
?>
<div class="page-head">
  <div>
    <p class="page-eyebrow">Ученик · Домашние задания</p>
    <h1 class="page-title">Домашние задания</h1>
    <p class="page-lead">Сдавай работы до дедлайна. После проверки здесь появятся оценка и комментарий преподавателя.</p>
  </div>
  <a class="btn btn--ghost" href="/student"><?= icon('arrow') ?> Назад в обзор</a>
</div>

<div class="filter-row">
  <?php foreach ($statusTabs as $key => $label): ?>
    <a class="filter-pill<?= $statusFilter === $key ? ' is-active' : '' ?>" href="<?= e($makeUrl($key, $selectedGroupId)) ?>"><?= e($label) ?></a>
  <?php endforeach; ?>
  <span class="filter-row__count"><?= $count . ' ' . plural($count, ['задание', 'задания', 'заданий']) ?></span>
</div>

<div class="filter-row filter-row--subjects">
  <a class="filter-pill<?= $selectedGroupId === null ? ' is-active' : '' ?>" href="<?= e($makeUrl($statusFilter, null)) ?>">Все предметы</a>
  <?php foreach ($groups as $group): ?>
    <a class="filter-pill<?= $selectedGroupId === (int) $group['id'] ? ' is-active' : '' ?>" href="<?= e($makeUrl($statusFilter, (int) $group['id'])) ?>"><?= e($group['subject']) ?></a>
  <?php endforeach; ?>
</div>

<section class="card">
  <?php if (empty($assignments)): ?>
    <div class="empty-state"><span class="empty-state__icon"><?= icon('homework') ?></span><div><strong>Здесь пока пусто</strong><p>По выбранным фильтрам заданий нет. Попробуй изменить фильтр или загляни позже.</p></div></div>
  <?php else: ?>
    <div class="task-list task-list--roomy">
      <?php foreach ($assignments as $assignment): ?>
        <?php $meta = status_meta((string) $assignment['status']); ?>
        <a class="task-row" href="/student/homework/<?= (int) $assignment['id'] ?>">
          <span class="task-row__subject <?= e(subject_class((string) $assignment['color'])) ?>"><?= e($assignment['subject']) ?></span>
          <span class="task-row__body">
            <strong><?= e($assignment['title']) ?></strong>
            <span><?= e($assignment['group_title']) ?> · <?= e($assignment['teacher_name']) ?><?php if (!empty($assignment['due_at'])): ?> · до <?= e(format_date_ru($assignment['due_at'], true)) ?><?php endif; ?></span>
          </span>
          <?php if ($assignment['status'] === 'reviewed' && $assignment['grade'] !== null): ?>
            <span class="grade-pill"><?= (int) $assignment['grade'] ?></span>
          <?php endif; ?>
          <span class="badge <?= e($meta['class']) ?>"><?= e($meta['label']) ?></span>
          <span class="task-row__arrow"><?= icon('arrow') ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
