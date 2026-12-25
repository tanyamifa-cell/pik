<?php
/** @var array $payment */
$isPaid = $payment['status'] === 'paid';
$paymentPurpose = 'Оплата обучения: ' . $payment['title'] . ', ученик: ' . $payment['student_name'];
$hashSeed = 'pik-demo-payment-' . $payment['id'] . '-' . $payment['title'] . '-' . $payment['amount'];
?>
<div class="back-row">
  <a class="back-link" href="/parent/payments"><?= icon('arrow') ?> Все оплаты</a>
</div>

<div class="page-head page-head--compact">
  <div>
    <p class="page-eyebrow">Родитель · Оплата</p>
    <h1 class="page-title"><?= e($payment['title']) ?></h1>
    <div class="meta-row">
      <span>Ученик: <strong><?= e($payment['student_name']) ?></strong></span>
      <span>· выставлен <?= e(format_date_ru($payment['created_at'])) ?></span>
    </div>
  </div>
  <div class="payment-amount-head">
    <span>К оплате</span>
    <strong><?= e(format_money($payment['amount'])) ?></strong>
    <span class="badge <?= e(status_meta((string) $payment['status'])['class']) ?>"><?= e(status_meta((string) $payment['status'])['label']) ?></span>
  </div>
</div>

<?php if ($isPaid): ?>
  <section class="card paid-card">
    <div class="paid-card__icon"><?= icon('check') ?></div>
    <div>
      <h2 class="card__title">Платёж проведён</h2>
      <p class="card__sub">Оплачено <?= e(format_date_ru($payment['paid_at'], true)) ?>. Способ: <?= $payment['method'] === 'qr' ? 'QR-код' : 'банковские реквизиты' ?>.</p>
      <p class="paid-card__note">Это демо-платёж: реальные деньги не списывались, чек не формировался. В рабочем проекте здесь была бы ссылка на чек или закрывающий документ.</p>
    </div>
  </section>
<?php else: ?>
  <div class="pay-grid">
    <section class="card pay-card">
      <div class="pay-card__head">
        <span class="pay-card__icon"><?= icon('qr') ?></span>
        <div>
          <h2 class="card__title card__title--sm">Оплата по QR-коду</h2>
          <p class="card__sub">Отсканируйте камерой телефона или в банковском приложении</p>
        </div>
      </div>
      <div class="qr-wrap">
        <div class="qr-box"><?= fake_qr_svg($hashSeed) ?></div>
        <div class="qr-caption">
          <strong><?= e(format_money($payment['amount'])) ?></strong>
          <span><?= e($payment['title']) ?></span>
          <span>Получатель: ООО «Пик»</span>
        </div>
      </div>
      <div class="demo-ribbon"><?= icon('spark') ?> Демо-QR: не ведёт на оплату</div>
      <form method="post" action="/parent/payments/<?= (int) $payment['id'] ?>/pay">
        <?= csrf_field() ?>
        <input type="hidden" name="method" value="qr">
        <button class="btn btn--primary btn--full" type="submit">Оплатить по QR — заглушка <?= icon('arrow') ?></button>
      </form>
    </section>

    <section class="card pay-card">
      <div class="pay-card__head">
        <span class="pay-card__icon"><?= icon('card') ?></span>
        <div>
          <h2 class="card__title card__title--sm">Оплата по реквизитам</h2>
          <p class="card__sub">Для перевода из банка или бухгалтерии</p>
        </div>
      </div>
      <dl class="requisites">
        <div><dt>Получатель</dt><dd>ООО «Пик»</dd></div>
        <div><dt>ИНН / КПП</dt><dd>8600000000 / 860001001</dd></div>
        <div><dt>Банк</dt><dd>ПАО «Демо-Банк», г. Сургут</dd></div>
        <div><dt>БИК</dt><dd>044000000</dd></div>
        <div><dt>Расчётный счёт</dt><dd>40702810000000000000</dd></div>
        <div><dt>Корр. счёт</dt><dd>30101810000000000000</dd></div>
        <div><dt>Назначение платежа</dt><dd><?= e($paymentPurpose) ?></dd></div>
      </dl>
      <div class="demo-ribbon"><?= icon('spark') ?> Реквизиты вымышленные</div>
      <form method="post" action="/parent/payments/<?= (int) $payment['id'] ?>/pay">
        <?= csrf_field() ?>
        <input type="hidden" name="method" value="requisites">
        <button class="btn btn--primary btn--full" type="submit">Я оплатил(а) по реквизитам — заглушка <?= icon('arrow') ?></button>
      </form>
    </section>
  </div>

  <div class="alert alert--info pay-note"><?= icon('spark') ?><span>Это демонстрационная оплата: реквизиты и QR-код вымышленные, деньги не списываются. Нажмите кнопку — статус платежа изменится на «Оплачено».</span></div>
<?php endif; ?>
