<?php
/** @var array $payments */
/** @var array $summary */
/** @var array $breakdown */
?>
<div class="page-head">
  <div>
    <p class="page-eyebrow">Родитель · Оплаты</p>
    <h1 class="page-title">Оплата обучения</h1>
    <p class="page-lead">Общая сумма к оплате по всем детям. Разверните блок «Из чего складывается сумма», чтобы увидеть платежи по каждому ребёнку и курсу. Оплата в демо-версии — заглушка.</p>
  </div>
  <a class="btn btn--ghost" href="/parent"><?= icon('arrow') ?> Назад в обзор</a>
</div>

<div class="stat-grid stat-grid--three">
  <article class="stat-card stat-card--yellow">
    <span class="stat-card__icon"><?= icon('wallet') ?></span>
    <div><span class="stat-card__label">К оплате всего</span><strong class="stat-card__value"><?= e(format_money($summary['pending_total'])) ?></strong><span class="stat-card__hint"><?= (int) $summary['pending_count'] . ' ' . plural((int) $summary['pending_count'], ['платёж', 'платежа', 'платежей']) ?> по всем детям</span></div>
  </article>
  <article class="stat-card stat-card--green">
    <span class="stat-card__icon"><?= icon('check') ?></span>
    <div><span class="stat-card__label">Оплачено</span><strong class="stat-card__value"><?= e(format_money($summary['paid_total'])) ?></strong><span class="stat-card__hint">за всё время обучения</span></div>
  </article>
  <article class="stat-card stat-card--blue">
    <span class="stat-card__icon"><?= icon('qr') ?></span>
    <div><span class="stat-card__label">Способ оплаты</span><strong class="stat-card__value stat-card__value--sm">QR или реквизиты</strong><span class="stat-card__hint">демо-режим, без реальных денег</span></div>
  </article>
</div>

<?php if (!empty($breakdown)): ?>
  <details class="pay-breakdown pay-breakdown--wide">
    <summary>
      <span>Из чего складывается сумма к оплате</span>
      <strong><?= e(format_money($summary['pending_total'])) ?> <?= icon('chevron-right') ?></strong>
    </summary>
    <div class="pay-breakdown__body">
      <?php foreach ($breakdown as $group): ?>
        <div class="pay-breakdown__group">
          <div class="pay-breakdown__child">
            <span class="avatar avatar--sm avatar--blue"><?= e(initials((string) $group['student_name'])) ?></span>
            <strong><?= e($group['student_name']) ?></strong>
            <span><?= e(format_money($group['total'])) ?></span>
          </div>
          <?php foreach ($group['items'] as $payment): ?>
            <a class="pay-breakdown__item" href="/parent/payments/<?= (int) $payment['id'] ?>">
              <span><?= e($payment['title']) ?><?php if (!empty($payment['course_name']) && $payment['course_name'] !== $payment['title']): ?><small> · <?= e($payment['course_name']) ?></small><?php endif; ?></span>
              <strong><?= e(format_money($payment['amount'])) ?></strong>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
      <div class="pay-breakdown__total">
        <span>Итого к оплате по всем детям</span>
        <strong><?= e(format_money($summary['pending_total'])) ?></strong>
      </div>
    </div>
  </details>
<?php endif; ?>

<section class="card">
  <div class="card__head">
    <div>
      <h2 class="card__title">Все платежи</h2>
      <p class="card__sub">Сначала — те, что ждут оплаты. У каждого платежа указан ребёнок</p>
    </div>
    <span class="badge badge--light"><?= count($payments) . ' ' . plural(count($payments), ['запись', 'записи', 'записей']) ?></span>
  </div>

  <?php if (empty($payments)): ?>
    <div class="empty-state"><span class="empty-state__icon"><?= icon('wallet') ?></span><div><strong>Платежей пока нет</strong><p>Когда школа выставит счёт, он появится здесь.</p></div></div>
  <?php else: ?>
    <div class="payment-list">
      <?php foreach ($payments as $payment): ?>
        <?php $meta = status_meta((string) $payment['status']); ?>
        <article class="payment-row">
          <span class="payment-row__icon <?= $payment['status'] === 'paid' ? 'is-paid' : '' ?>"><?= icon($payment['status'] === 'paid' ? 'check' : 'card') ?></span>
          <div class="payment-row__body">
            <strong><?= e($payment['title']) ?><?php if (!empty($payment['course_name']) && $payment['course_name'] !== $payment['title']): ?> <small>· <?= e($payment['course_name']) ?></small><?php endif; ?></strong>
            <span>Ребёнок: <?= e($payment['student_name']) ?> · выставлен <?= e(format_date_ru($payment['created_at'])) ?></span>
          </div>
          <span class="badge <?= e($meta['class']) ?>"><?= e($meta['label']) ?></span>
          <strong class="payment-row__amount"><?= e(format_money($payment['amount'])) ?></strong>
          <a class="btn btn--sm <?= $payment['status'] === 'pending' ? 'btn--primary' : 'btn--ghost' ?>" href="/parent/payments/<?= (int) $payment['id'] ?>"><?= $payment['status'] === 'pending' ? 'Оплатить' : 'Подробнее' ?></a>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<p class="form-hint">Демо-режим: платежи не отправляются в банк и не списывают деньги. После нажатия «Оплатить» статус просто меняется на «Оплачено».</p>
