<?php
/** @var DateTimeImmutable $weekStart */
/** @var DateTimeImmutable $monthStart */
/** @var array $lessons */
/** @var string $weekBaseUrl */
/** @var string $plannerRole */
/** @var string $plannerView */
$view = ($plannerView ?? 'week') === 'month' ? 'month' : 'week';
$monthStart = $monthStart ?? new DateTimeImmutable($weekStart->format('Y-m-01'));
$monthStart = new DateTimeImmutable($monthStart->format('Y-m-01'));
$todayDate = date('Y-m-d');
$monthsGen = months_ru();
$monthsNom = months_nominative_ru();
$monthsShort = [1 => 'янв', 2 => 'фев', 3 => 'мар', 4 => 'апр', 5 => 'мая', 6 => 'июн', 7 => 'июл', 8 => 'авг', 9 => 'сен', 10 => 'окт', 11 => 'ноя', 12 => 'дек'];
$weekdays = ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'];

$byDate = [];
$lessonsData = [];
foreach ($lessons as $lesson) {
    $ts = strtotime((string) $lesson['starts_at']);
    if (!$ts) {
        continue;
    }
    $dateKey = date('Y-m-d', $ts);

    $childFull = ($plannerRole === 'parent' && !empty($lesson['student_name'])) ? (string) $lesson['student_name'] : '';
    $childShort = $childFull !== '' ? explode(' ', trim($childFull))[0] : '';
    $colorClass = subject_class((string) ($lesson['color'] ?? 'blue'));
    $editUrl = $plannerRole === 'teacher' ? '/teacher/schedule/' . (int) $lesson['id'] . '/edit' : '';

    $item = [
        'id' => (int) $lesson['id'],
        'date' => $dateKey,
        'time' => date('H:i', $ts),
        'duration' => (int) $lesson['duration_min'],
        'title' => (string) $lesson['title'],
        'subject' => (string) $lesson['subject'],
        'color' => $colorClass,
        'group' => (string) ($lesson['group_title'] ?? ''),
        'teacher' => (string) ($lesson['teacher_name'] ?? ''),
        'room' => (string) ($lesson['room'] ?? ''),
        'child' => $childFull,
        'childShort' => $childShort,
        'editUrl' => $editUrl,
    ];
    $byDate[$dateKey][] = $item;
    $lessonsData[] = $item;
}

$weekEndDate = $weekStart->modify('+6 days')->format('Y-m-d');
$weekStartDate = $weekStart->format('Y-m-d');
$weekCount = 0;
foreach ($lessonsData as $item) {
    if ($item['date'] >= $weekStartDate && $item['date'] <= $weekEndDate) {
        $weekCount++;
    }
}

$monthKey = $monthStart->format('Y-m');
$monthCount = 0;
foreach ($lessonsData as $item) {
    if (str_starts_with($item['date'], $monthKey)) {
        $monthCount++;
    }
}

$monthFirstWeekday = (int) $monthStart->format('N'); // 1 = Пн
$monthDays = (int) $monthStart->format('t');
$monthCellsCount = (int) ceil(($monthFirstWeekday - 1 + $monthDays) / 7) * 7;
$monthGridStart = $monthStart->modify('-' . ($monthFirstWeekday - 1) . ' days');

$prevWeek = $weekStart->modify('-7 days')->format('Y-m-d');
$nextWeek = $weekStart->modify('+7 days')->format('Y-m-d');
$prevMonth = $monthStart->modify('-1 month')->format('Y-m');
$nextMonth = $monthStart->modify('+1 month')->format('Y-m');
$monthWeekStartForSwitch = $monthKey === date('Y-m') ? week_start(null) : week_start($monthStart->format('Y-m-d'));
$baseUrl = $weekBaseUrl;

$weekUrl = static function (string $date) use ($baseUrl): string {
    return $baseUrl . '?week=' . $date;
};
$monthUrl = static function (string $ym = '') use ($baseUrl): string {
    return $baseUrl . '?view=month' . ($ym !== '' ? '&month=' . $ym : '');
};
$currentWeekStartDate = week_start(null)->format('Y-m-d');
$monthForSwitch = $weekStartDate === $currentWeekStartDate ? date('Y-m') : $weekStart->format('Y-m');
$viewWeekHref = $view === 'month' ? $weekUrl($monthWeekStartForSwitch->format('Y-m-d')) : $weekUrl($weekStartDate);
$viewMonthHref = $monthUrl($view === 'week' ? $monthForSwitch : $monthKey);

$iconMap = [
    'clock' => icon('clock'),
    'users' => icon('users'),
    'edit' => icon('edit'),
    'calendar' => icon('calendar'),
    'chevron-left' => icon('chevron-left'),
    'chevron-right' => icon('chevron-right'),
    'chevron-up' => icon('chevron-up'),
    'chevron-down' => icon('chevron-down'),
];

$plannerJson = [
    'view' => $view,
    'baseUrl' => $baseUrl,
    'role' => $plannerRole,
    'today' => $todayDate,
    'weekStart' => $weekStartDate,
    'monthStart' => $monthStart->format('Y-m-d'),
    'lessons' => $lessonsData,
    'monthsGen' => array_values($monthsGen),
    'monthsNom' => array_values($monthsNom),
    'monthsShort' => array_values($monthsShort),
    'weekdays' => $weekdays,
    'icons' => $iconMap,
];

$countLessonsLabel = static function (int $count, string $suffix): string {
    return $count > 0 ? $count . ' ' . plural($count, ['занятие', 'занятия', 'занятий']) . ' ' . $suffix : '';
};
?>
<div class="planner" data-planner data-planner-view="<?= e($view) ?>">
  <div class="planner__top">
    <div class="planner__views" role="tablist" aria-label="Вид расписания">
      <a class="planner__view-btn<?= $view === 'week' ? ' is-active' : '' ?>" href="<?= e($viewWeekHref) ?>" data-planner-view-btn="week" role="tab" aria-selected="<?= $view === 'week' ? 'true' : 'false' ?>">Неделя</a>
      <a class="planner__view-btn<?= $view === 'month' ? ' is-active' : '' ?>" href="<?= e($viewMonthHref) ?>" data-planner-view-btn="month" role="tab" aria-selected="<?= $view === 'month' ? 'true' : 'false' ?>">Месяц</a>
    </div>
  </div>

  <div class="planner__stage" data-planner-stage>
    <?php if ($view === 'month'): ?>
      <div class="planner__toolbar planner__toolbar--month">
        <div class="planner__month-heading">
          <div class="planner__month-title"><?= e($monthsNom[(int) $monthStart->format('n')] . ' ' . $monthStart->format('Y')) ?></div>
          <div class="planner__month-meta"><?= $monthCount > 0 ? e($countLessonsLabel($monthCount, 'в месяце')) : 'Занятий в этом месяце нет' ?></div>
        </div>
        <div class="planner__nav-group">
          <a class="planner__today-link" href="<?= e($monthUrl()) ?>" data-planner-today>Сегодня</a>
          <a class="planner__arrow" href="<?= e($monthUrl($prevMonth)) ?>" data-planner-nav="prev-month" aria-label="Предыдущий месяц" title="Предыдущий месяц"><?= icon('chevron-up') ?></a>
          <a class="planner__arrow" href="<?= e($monthUrl($nextMonth)) ?>" data-planner-nav="next-month" aria-label="Следующий месяц" title="Следующий месяц"><?= icon('chevron-down') ?></a>
        </div>
      </div>

      <div class="month-cal__scroll">
        <div class="month-cal">
        <div class="month-cal__weekdays" aria-hidden="true">
          <?php foreach ($weekdays as $weekdayName): ?>
            <span><?= e($weekdayName) ?></span>
          <?php endforeach; ?>
        </div>
        <div class="month-cal__days">
          <?php for ($i = 0; $i < $monthCellsCount; $i++): ?>
            <?php
              $cellDate = $monthGridStart->modify('+' . $i . ' days');
              $cellKey = $cellDate->format('Y-m-d');
              $cellInMonth = $cellDate->format('Y-m') === $monthKey;
              $cellIsToday = $cellKey === $todayDate;
              $cellLessons = $cellInMonth ? ($byDate[$cellKey] ?? []) : [];
              $visibleLessons = array_slice($cellLessons, 0, 3);
              $hiddenCount = count($cellLessons) - count($visibleLessons);
            ?>
            <div class="month-day<?= $cellInMonth ? '' : ' is-outside' ?><?= $cellIsToday ? ' is-today' : '' ?><?= $cellLessons ? ' has-lessons' : '' ?>" data-date="<?= e($cellKey) ?>">
              <div class="month-day__head">
                <a class="month-day__num" href="<?= e($weekUrl(week_start($cellKey)->format('Y-m-d'))) ?>" data-planner-open-week="<?= e($cellKey) ?>" aria-label="Открыть неделю с <?= e(format_date_ru($cellKey)) ?>"<?= $cellIsToday ? ' title="Сегодня — открыть неделю"' : '' ?>><?= e((string) (int) $cellDate->format('j')) ?></a>
              </div>
              <?php if ($visibleLessons): ?>
                <div class="month-day__lessons">
                  <?php foreach ($visibleLessons as $item): ?>
                    <?php
                      $tooltip = $item['time'] . ' · ' . $item['subject'] . ' · ' . $item['title'] . ' · ' . $item['group']
                          . ($item['teacher'] !== '' ? ' · ' . $item['teacher'] : '')
                          . ($item['child'] !== '' ? ' · ' . $item['child'] : '');
                    ?>
                    <?php if ($item['editUrl'] !== ''): ?>
                      <a class="month-lesson <?= e($item['color']) ?>" href="<?= e($item['editUrl']) ?>" title="<?= e($tooltip) ?>">
                        <span class="month-lesson__time"><?= e($item['time']) ?></span>
                        <span class="month-lesson__title"><?= e($item['title']) ?></span>
                      </a>
                    <?php else: ?>
                      <div class="month-lesson <?= e($item['color']) ?>" title="<?= e($tooltip) ?>">
                        <span class="month-lesson__time"><?= e($item['time']) ?></span>
                        <?php if ($item['childShort'] !== ''): ?>
                          <span class="month-lesson__child"><?= icon('users') ?> <?= e($item['childShort']) ?></span>
                        <?php endif; ?>
                        <span class="month-lesson__title"><?= e($item['title']) ?></span>
                      </div>
                    <?php endif; ?>
                  <?php endforeach; ?>
                  <?php if ($hiddenCount > 0): ?>
                    <a class="month-day__more" href="<?= e($weekUrl(week_start($cellKey)->format('Y-m-d'))) ?>" data-planner-more="<?= e($cellKey) ?>">+ ещё <?= $hiddenCount ?></a>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </div>
          <?php endfor; ?>
        </div>
        </div>
      </div>
    <?php else: ?>
      <div class="planner__toolbar planner__toolbar--week">
        <div class="planner__nav-group">
          <a class="planner__arrow" href="<?= e($weekUrl($prevWeek)) ?>" data-planner-nav="prev-week" aria-label="Предыдущая неделя" title="Предыдущая неделя"><?= icon('chevron-left') ?></a>
          <a class="planner__today-link" href="<?= e($baseUrl) ?>" data-planner-today>Сегодня</a>
          <a class="planner__arrow" href="<?= e($weekUrl($nextWeek)) ?>" data-planner-nav="next-week" aria-label="Следующая неделя" title="Следующая неделя"><?= icon('chevron-right') ?></a>
        </div>
        <div class="planner__range">
          <?= e(week_label($weekStart)) ?>
          <span>учебная неделя</span>
        </div>
        <div class="planner__summary"><?= $weekCount > 0 ? e($countLessonsLabel($weekCount, 'на этой неделе')) : 'На этой неделе занятий нет' ?></div>
      </div>

      <div class="planner__scroll">
        <div class="planner__grid">
          <?php for ($i = 0; $i < 7; $i++): ?>
            <?php
              $day = $weekStart->modify('+' . $i . ' days');
              $dateKey = $day->format('Y-m-d');
              $isToday = $dateKey === $todayDate;
              $dayLessons = $byDate[$dateKey] ?? [];
            ?>
            <div class="planner__day<?= $isToday ? ' is-today' : '' ?><?= $dayLessons ? '' : ' is-empty' ?>">
              <div class="planner__day-head">
                <span class="planner__weekday"><?= e($weekdays[(int) $day->format('N') - 1]) ?></span>
                <strong class="planner__date"><?= e($day->format('d')) ?></strong>
                <span class="planner__month"><?= e($monthsShort[(int) $day->format('n')]) ?></span>
                <?php if ($isToday): ?><span class="planner__today-badge">Сегодня</span><?php endif; ?>
              </div>

              <div class="planner__lessons">
                <?php if (!$dayLessons): ?>
                  <div class="planner__empty"><?= $isToday ? 'Свободный день' : 'Нет занятий' ?></div>
                <?php else: ?>
                  <?php foreach ($dayLessons as $item): ?>
                    <article class="planner-lesson <?= e($item['color']) ?><?= $isToday ? ' is-today' : '' ?>">
                      <div class="planner-lesson__top">
                        <span class="planner-lesson__time"><?= icon('clock') ?> <?= e($item['time']) ?></span>
                        <span class="subject-tag <?= e($item['color']) ?>"><?= e($item['subject']) ?></span>
                      </div>
                      <h3 class="planner-lesson__title"><?= e($item['title']) ?></h3>
                      <p class="planner-lesson__meta">
                        <span><?= e($item['group']) ?></span>
                        <?php if ($item['teacher'] !== ''): ?><span class="planner-lesson__teacher"><?= e($item['teacher']) ?></span><?php endif; ?>
                      </p>
                      <?php if ($item['child'] !== ''): ?>
                        <span class="planner-lesson__child"><?= icon('users') ?> <?= e($item['child']) ?></span>
                      <?php endif; ?>
                      <div class="planner-lesson__foot">
                        <span class="planner-lesson__duration"><?= (int) $item['duration'] ?> мин</span>
                        <?php if ($item['editUrl'] !== ''): ?>
                          <a class="planner-lesson__edit" href="<?= e($item['editUrl']) ?>"><?= icon('edit') ?> Изменить</a>
                        <?php endif; ?>
                      </div>
                    </article>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
          <?php endfor; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <script type="application/json" data-planner-data><?= json_encode($plannerJson, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
</div>
