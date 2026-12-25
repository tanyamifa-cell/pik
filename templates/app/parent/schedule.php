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
    <p class="page-eyebrow">Родитель · Расписание</p>
    <h1 class="page-title">Расписание занятий</h1>
    <p class="page-lead">Общий календарь-планер по всем детям: переключайте вид «Неделя» или «Месяц» и листайте без перезагрузки страницы. На карточке занятия указано, к какому ребёнку оно относится. Время — по Сургуту (UTC+5).</p>
  </div>
  <a class="btn btn--ghost" href="/parent"><?= icon('arrow') ?> Назад в обзор</a>
</div>

<section class="card card--planner">
  <div class="card__head">
    <div>
      <h2 class="card__title" data-planner-heading data-week-title="Неделя детей" data-month-title="Месяц детей"><?= $isMonth ? 'Месяц детей' : 'Неделя детей' ?></h2>
      <p class="card__sub" data-planner-subheading data-week-sub="Занятия каждого ребёнка подписаны на карточке" data-month-sub="Занятия каждого ребёнка подписаны — нажмите на день, чтобы открыть неделю"><?= $isMonth ? 'Занятия каждого ребёнка подписаны — нажмите на день, чтобы открыть неделю' : 'Занятия каждого ребёнка подписаны на карточке' ?></p>
    </div>
    <span class="badge badge--blue"><?= icon('calendar') ?> Планер</span>
  </div>
  <?php require TEMPLATES_DIR . '/app/partials/planner.php'; ?>
</section>
