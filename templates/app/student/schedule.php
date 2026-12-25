<?php
/** @var array $lessons */
/** @var DateTimeImmutable $weekStart */
/** @var DateTimeImmutable $monthStart */
/** @var string $weekBaseUrl */
/** @var string $plannerRole */
/** @var string $plannerView */
$isMonth = ($plannerView ?? 'week') === 'month';
?>
<div class="page-head">
  <div>
    <p class="page-eyebrow">Ученик · Расписание</p>
    <h1 class="page-title">Расписание занятий</h1>
    <p class="page-lead">Календарь-планер: переключайте вид «Неделя» или «Месяц» и листайте стрелками — страница не перезагружается. Время указано по Сургуту (UTC+5).</p>
  </div>
  <a class="btn btn--ghost" href="/student"><?= icon('arrow') ?> Назад в обзор</a>
</div>

<section class="card card--planner">
  <div class="card__head">
    <div>
      <h2 class="card__title" data-planner-heading data-week-title="Моя неделя" data-month-title="Мой месяц"><?= $isMonth ? 'Мой месяц' : 'Моя неделя' ?></h2>
      <p class="card__sub" data-planner-subheading data-week-sub="Занятия твоих групп на выбранной неделе" data-month-sub="Занятия твоих групп по месяцам"><?= $isMonth ? 'Занятия твоих групп по месяцам' : 'Занятия твоих групп на выбранной неделе' ?></p>
    </div>
    <span class="badge badge--blue"><?= icon('calendar') ?> Планер</span>
  </div>
  <?php require TEMPLATES_DIR . '/app/partials/planner.php'; ?>
</section>
