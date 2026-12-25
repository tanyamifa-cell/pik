<?php
/** @var array $user */
/** @var array $children */
/** @var array $childrenData */
/** @var array $summary */
/** @var array $allPayments */
/** @var array $messages */
$firstName = explode(' ', trim((string) $user['full_name']))[0] ?? '';
$overallGradeSum = 0.0;
$overallGradeCount = 0;
$nextLesson = null;
foreach ($childrenData as $item) {
    $avg = $item['stats']['avg_grade'];
    $reviewed = (int) $item['stats']['reviewed_assignments'];
    if ($avg !== null && $reviewed > 0) {
        $overallGradeSum += (float) $avg * $reviewed;
        $overallGradeCount += $reviewed;
    }
    foreach ($item['lessons'] as $lesson) {
        if ($nextLesson === null || $lesson['starts_at'] < $nextLesson['starts_at']) {
            $nextLesson = $lesson;
            $nextLesson['child_name'] = $item['child']['full_name'];
        }
    }
}
$overallGrade = $overallGradeCount > 0 ? round($overallGradeSum / $overallGradeCount, 2) : null;
?>
<div class="page-head">
  <div>
    <p class="page-eyebrow">Личный кабинет родителя</p>
    <h1 class="page-title">Здравствуйте, <?= e($firstName) ?>!</h1>
    <p class="page-lead">Здесь собрана информация по всем вашим детям: у каждого ребёнка свои оценки, расписание и платежи, а общая сумма к оплате складывается в одном месте.</p>
  </div>
  <a class="btn btn--primary" href="/parent/payments"><?= icon('wallet') ?> К оплатам</a>
</div>

<?php if (empty($children)): ?>
  <section class="card">
    <div class="empty-state">
      <span class="empty-state__icon"><?= icon('users') ?></span>
      <div>
        <strong>Дети пока не привязаны</strong>
        <p>Попросите администратора школы привязать ученика к вашему профилю — и здесь появится успеваемость.</p>
      </div>
    </div>
  </section>
<?php else: ?>
  <div class="stat-grid">
    <article class="stat-card stat-card--blue">
      <span class="stat-card__icon"><?= icon('users') ?></span>
      <div><span class="stat-card__label">Детей в кабинете</span><strong class="stat-card__value"><?= count($children) ?></strong><span class="stat-card__hint"><?= count($children) > 1 ? 'у каждого — свой раздел' : 'персональный раздел' ?></span></div>
    </article>
    <article class="stat-card stat-card--green">
      <span class="stat-card__icon"><?= icon('chart') ?></span>
      <div><span class="stat-card__label">Средний балл по всем детям</span><strong class="stat-card__value"><?= $overallGrade !== null ? e(number_format((float) $overallGrade, 1, ',', '')) : '—' ?></strong><span class="stat-card__hint">по проверенным работам</span></div>
    </article>
    <a class="stat-card stat-card--yellow stat-card--link" href="/parent/payments">
      <span class="stat-card__icon"><?= icon('wallet') ?></span>
      <div><span class="stat-card__label">К оплате всего</span><strong class="stat-card__value"><?= e(format_money($summary['pending_total'])) ?></strong><span class="stat-card__hint"><?= (int) $summary['pending_count'] . ' ' . plural((int) $summary['pending_count'], ['счёт', 'счёта', 'счетов']) ?> · нажмите для деталей</span></div>
    </a>
    <a class="stat-card stat-card--coral stat-card--link" href="/parent/schedule">
      <span class="stat-card__icon"><?= icon('calendar') ?></span>
      <div><span class="stat-card__label">Ближайшее занятие</span><strong class="stat-card__value stat-card__value--sm"><?= $nextLesson ? e(format_date_ru($nextLesson['starts_at'], true)) : '—' ?></strong><span class="stat-card__hint"><?= $nextLesson ? e($nextLesson['subject']) . ' · ' . e($nextLesson['child_name']) : 'Пока нет занятий' ?></span></div>
    </a>
  </div>

  <div class="dash-grid">
    <div class="dash-main">
      <?php foreach ($childrenData as $index => $item): ?>
        <?php $child = $item['child']; $stats = $item['stats']; ?>
        <section class="card child-panel" id="child-<?= (int) $child['id'] ?>">
          <div class="child-panel__head">
            <div class="child-panel__person">
              <span class="avatar avatar--lg <?= e(avatar_class((int) $child['id'])) ?>"><?= e(initials((string) $child['full_name'])) ?></span>
              <div>
                <p class="page-eyebrow">Ребёнок <?= $index + 1 ?></p>
                <h2 class="card__title"><?= e($child['full_name']) ?></h2>
                <p class="card__sub"><?= e($child['email']) ?></p>
              </div>
            </div>
            <div class="child-panel__stats">
              <div><span>Средний балл</span><strong><?= $stats['avg_grade'] !== null ? e(number_format((float) $stats['avg_grade'], 1, ',', '')) : '—' ?></strong></div>
              <div><span>Выполнено заданий</span><strong><?= (int) $stats['done_assignments'] ?> <small>из <?= (int) $stats['total_assignments'] ?></small></strong></div>
              <div><span>К оплате</span><strong><?= e(format_money($item['pending_total'])) ?></strong></div>
            </div>
          </div>

          <div class="child-panel__grid">
            <div class="child-panel__progress">
              <div class="child-panel__section-head">
                <h3>Успеваемость по предметам</h3>
                <span class="badge badge--light"><?= (int) $stats['progress_percent'] ?>% заданий сдано</span>
              </div>
              <?php if (empty($item['progress'])): ?>
                <div class="empty-state empty-state--compact"><span class="empty-state__icon"><?= icon('book') ?></span><div><strong>Пока нет данных</strong><p>Ученик ещё не добавлен в группы.</p></div></div>
              <?php else: ?>
                <div class="progress-list">
                  <?php foreach ($item['progress'] as $progressItem): ?>
                    <div class="progress-item">
                      <div class="progress-item__head">
                        <div><strong><?= e($progressItem['subject']) ?></strong><span><?= e($progressItem['group_title']) ?> · <?= e($progressItem['teacher_name']) ?></span></div>
                        <span class="progress-item__value"><?= (int) $progressItem['progress_percent'] ?>%</span>
                      </div>
                      <div class="progress progress--<?= e($progressItem['color']) ?>"><span style="width: <?= (int) $progressItem['progress_percent'] ?>%"></span></div>
                      <div class="progress-item__meta">
                        <span>Сдано: <?= (int) $progressItem['done_count'] ?> из <?= (int) $progressItem['total_assignments'] ?></span>
                        <span><?= $progressItem['avg_grade'] !== null ? 'Средний балл: ' . e(number_format((float) $progressItem['avg_grade'], 1, ',', '')) : 'Оценок пока нет' ?></span>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>

            <div class="child-panel__lessons">
              <div class="child-panel__section-head">
                <h3>Ближайшие занятия</h3>
                <a class="text-link" href="/parent/schedule">В планере <?= icon('arrow') ?></a>
              </div>
              <?php
                $lessons = $item['lessons'];
                $highlightToday = false;
                require TEMPLATES_DIR . '/app/partials/schedule_list.php';
              ?>
            </div>
          </div>
        </section>
      <?php endforeach; ?>
    </div>

    <aside class="dash-side">
      <section class="card">
        <div class="card__head">
          <div>
            <h2 class="card__title">Оплата обучения</h2>
            <p class="card__sub">Общая сумма по всем детям: <strong><?= e(format_money($summary['pending_total'])) ?></strong></p>
          </div>
          <a class="text-link" href="/parent/payments">Все оплаты <?= icon('arrow') ?></a>
        </div>

        <?php if ($summary['pending_total'] <= 0): ?>
          <div class="empty-state empty-state--compact"><span class="empty-state__icon empty-state__icon--green"><?= icon('check') ?></span><div><strong>Задолженности нет</strong><p>Все выставленные счета оплачены.</p></div></div>
        <?php else: ?>
          <details class="pay-breakdown">
            <summary>
              <span>Из чего складывается сумма</span>
              <strong><?= e(format_money($summary['pending_total'])) ?> <?= icon('chevron-right') ?></strong>
            </summary>
            <div class="pay-breakdown__body">
              <?php foreach ($childrenData as $item): ?>
                <?php if (empty($item['pending_payments'])) { continue; } ?>
                <div class="pay-breakdown__group">
                  <div class="pay-breakdown__child">
                    <span class="avatar avatar--sm <?= e(avatar_class((int) $item['child']['id'])) ?>"><?= e(initials((string) $item['child']['full_name'])) ?></span>
                    <strong><?= e($item['child']['full_name']) ?></strong>
                    <span><?= e(format_money($item['pending_total'])) ?></span>
                  </div>
                  <?php foreach ($item['pending_payments'] as $payment): ?>
                    <a class="pay-breakdown__item" href="/parent/payments/<?= (int) $payment['id'] ?>">
                      <span><?= e($payment['title']) ?><?php if (!empty($payment['course_name']) && $payment['course_name'] !== $payment['title']): ?><small> · <?= e($payment['course_name']) ?></small><?php endif; ?></span>
                      <strong><?= e(format_money($payment['amount'])) ?></strong>
                    </a>
                  <?php endforeach; ?>
                </div>
              <?php endforeach; ?>
              <div class="pay-breakdown__total">
                <span>Итого к оплате</span>
                <strong><?= e(format_money($summary['pending_total'])) ?></strong>
              </div>
            </div>
          </details>
          <p class="form-hint">Нажмите на строку «Из чего складывается сумма», чтобы увидеть платежи по каждому ребёнку и курсу. Оплата в демо-версии — заглушка.</p>
        <?php endif; ?>
      </section>

      <section class="card">
        <div class="card__head">
          <div>
            <h2 class="card__title">Сообщения</h2>
            <p class="card__sub">По всем детям</p>
          </div>
          <a class="text-link" href="/messages">Все <?= icon('arrow') ?></a>
        </div>
        <?php if (empty($messages)): ?>
          <div class="empty-state empty-state--compact"><span class="empty-state__icon"><?= icon('message') ?></span><div><strong>Пока тихо</strong><p>Здесь появятся объявления и сообщения преподавателей.</p></div></div>
        <?php else: ?>
          <div class="message-preview-list">
            <?php foreach ($messages as $message): ?>
              <article class="message-preview">
                <div class="message-preview__head">
                  <strong><?= e($message['sender_name']) ?></strong>
                  <span><?= e(format_date_ru($message['created_at'])) ?></span>
                </div>
                <p><?= e(mb_strimwidth($message['body'], 0, 130, '…')) ?></p>
                <?php if (!empty($message['student_name'])): ?><span class="badge badge--light">Ребёнок: <?= e($message['student_name']) ?></span><?php endif; ?>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    </aside>
  </div>
<?php endif; ?>
