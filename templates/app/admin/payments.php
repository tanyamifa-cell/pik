<?php
/** @var array $payments */
/** @var array $parents */
/** @var array $students */
/** @var array $groups */
/** @var array $errors */
/** @var array $old */
$oldParent = (int) ($old['parent_id'] ?? 0);
$oldStudent = (int) ($old['student_id'] ?? 0);
$oldGroup = (int) ($old['group_id'] ?? 0);
$oldTitle = (string) ($old['title'] ?? '');
$oldAmount = (string) ($old['amount'] ?? '');
$pendingTotal = 0;
$pendingCount = 0;
foreach ($payments as $payment) {
    if ($payment['status'] === 'pending') {
        $pendingTotal += (int) $payment['amount'];
        $pendingCount++;
    }
}
?>
<div class="page-head">
  <div>
    <p class="page-eyebrow">Админ-панель · Оплаты</p>
    <h1 class="page-title">Оплаты и счета</h1>
    <p class="page-lead">Выставляйте счета родителям: выберите родителя, ребёнка, курс и сумму. Счёт сразу появится в кабинете родителя и попадёт в общую сумму к оплате по всем детям.</p>
  </div>
  <a class="btn btn--ghost" href="/admin"><?= icon('arrow') ?> Назад в обзор</a>
</div>

<div class="stat-grid stat-grid--three">
  <article class="stat-card stat-card--yellow">
    <span class="stat-card__icon"><?= icon('wallet') ?></span>
    <div><span class="stat-card__label">Ожидает оплаты</span><strong class="stat-card__value"><?= e(format_money($pendingTotal)) ?></strong><span class="stat-card__hint"><?= $pendingCount . ' ' . plural($pendingCount, ['счёт', 'счёта', 'счетов']) ?> от родителей</span></div>
  </article>
  <article class="stat-card stat-card--green">
    <span class="stat-card__icon"><?= icon('check') ?></span>
    <div><span class="stat-card__label">Всего платежей</span><strong class="stat-card__value"><?= count($payments) ?></strong><span class="stat-card__hint">выставлено за всё время</span></div>
  </article>
  <article class="stat-card stat-card--blue">
    <span class="stat-card__icon"><?= icon('users') ?></span>
    <div><span class="stat-card__label">Родителей</span><strong class="stat-card__value"><?= count($parents) ?></strong><span class="stat-card__hint">могут оплачивать счета онлайн</span></div>
  </article>
</div>

<div class="dash-grid">
  <div class="dash-main">
    <section class="card">
      <div class="card__head">
        <div>
          <h2 class="card__title">Все платежи</h2>
          <p class="card__sub">Сначала неоплаченные счета, затем оплаченные</p>
        </div>
        <span class="badge badge--light"><?= count($payments) . ' ' . plural(count($payments), ['запись', 'записи', 'записей']) ?></span>
      </div>

      <?php if (empty($payments)): ?>
        <div class="empty-state"><span class="empty-state__icon"><?= icon('wallet') ?></span><div><strong>Платежей пока нет</strong><p>Выставьте первый счёт в форме справа.</p></div></div>
      <?php else: ?>
        <div class="payment-list">
          <?php foreach ($payments as $payment): ?>
            <?php $meta = status_meta((string) $payment['status']); ?>
            <article class="payment-row">
              <span class="payment-row__icon <?= $payment['status'] === 'paid' ? 'is-paid' : '' ?>"><?= icon($payment['status'] === 'paid' ? 'check' : 'card') ?></span>
              <div class="payment-row__body">
                <strong><?= e($payment['title']) ?><?php if (!empty($payment['course_name']) && $payment['course_name'] !== $payment['title']): ?> <small>· <?= e($payment['course_name']) ?></small><?php endif; ?></strong>
                <span>Ребёнок: <?= e($payment['student_name']) ?> · Родитель: <?= e($payment['parent_name']) ?> · выставлен <?= e(format_date_ru($payment['created_at'])) ?></span>
              </div>
              <span class="badge <?= e($meta['class']) ?>"><?= e($meta['label']) ?></span>
              <strong class="payment-row__amount"><?= e(format_money($payment['amount'])) ?></strong>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </div>

  <aside class="dash-side">
    <section class="card form-card">
      <div class="card__head">
        <div>
          <h2 class="card__title">Выставить счёт родителю</h2>
          <p class="card__sub">Ребёнок, курс и сумма</p>
        </div>
      </div>

      <form method="post" action="/admin/payments" class="form-stack" novalidate data-payment-form>
        <?= csrf_field() ?>
        <div class="field">
          <label class="field__label" for="payment-parent">Родитель</label>
          <select class="input" id="payment-parent" name="parent_id" required data-payment-parent>
            <option value="">Выберите родителя</option>
            <?php foreach ($parents as $parent): ?>
              <option value="<?= (int) $parent['id'] ?>" data-children="<?= e((string) ($parent['children_ids'] ?? '')) ?>"<?= $oldParent === (int) $parent['id'] ? ' selected' : '' ?>>
                <?= e($parent['full_name']) ?><?= !empty($parent['children_names']) ? ' · дети: ' . e($parent['children_names']) : ' · детей пока нет' ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?php if (!empty($errors['parent_id'])): ?><span class="field__error"><?= e($errors['parent_id']) ?></span><?php endif; ?>
        </div>

        <div class="field">
          <label class="field__label" for="payment-student">Ребёнок</label>
          <select class="input" id="payment-student" name="student_id" required data-payment-child>
            <option value="">Сначала выберите родителя</option>
            <?php foreach ($students as $student): ?>
              <option value="<?= (int) $student['id'] ?>" data-parents="<?= e((string) ($student['parent_ids'] ?? '')) ?>" data-groups="<?= e((string) ($student['group_ids'] ?? '')) ?>"<?= $oldStudent === (int) $student['id'] ? ' selected' : '' ?>>
                <?= e($student['full_name']) ?><?= !empty($student['group_titles']) ? ' · ' . e($student['group_titles']) : '' ?>
              </option>
            <?php endforeach; ?>
          </select>
          <span class="form-hint">Показываются дети, привязанные к выбранному родителю.</span>
          <?php if (!empty($errors['student_id'])): ?><span class="field__error"><?= e($errors['student_id']) ?></span><?php endif; ?>
        </div>

        <div class="field">
          <label class="field__label" for="payment-course">Курс</label>
          <select class="input" id="payment-course" name="group_id" data-payment-course>
            <option value="0">Другое / без курса</option>
            <?php foreach ($groups as $group): ?>
              <option value="<?= (int) $group['id'] ?>"<?= $oldGroup === (int) $group['id'] ? ' selected' : '' ?>><?= e($group['title']) ?> · <?= e($group['subject']) ?></option>
            <?php endforeach; ?>
          </select>
          <span class="form-hint">Для выбранного ребёнка доступны только его курсы.</span>
          <?php if (!empty($errors['group_id'])): ?><span class="field__error"><?= e($errors['group_id']) ?></span><?php endif; ?>
        </div>

        <div class="field">
          <label class="field__label" for="payment-title">Название платежа <span class="field__optional">— необязательно</span></label>
          <input class="input" id="payment-title" name="title" type="text" value="<?= e($oldTitle) ?>" placeholder="Например, «Январь · Математика профиль»">
          <span class="form-hint">Если оставить пустым, название составится из курса.</span>
          <?php if (!empty($errors['title'])): ?><span class="field__error"><?= e($errors['title']) ?></span><?php endif; ?>
        </div>

        <div class="field">
          <label class="field__label" for="payment-amount">Сумма, ₽</label>
          <input class="input" id="payment-amount" name="amount" type="number" min="1" step="1" value="<?= e($oldAmount) ?>" placeholder="Например, 6900" required>
          <?php if (!empty($errors['amount'])): ?><span class="field__error"><?= e($errors['amount']) ?></span><?php endif; ?>
        </div>

        <button class="btn btn--primary btn--full" type="submit">Выставить счёт <?= icon('arrow') ?></button>
        <p class="form-hint">Счёт появится у родителя в разделе «Оплаты» и в общей сумме к оплате. Оплата в демо-версии — заглушка.</p>
      </form>
    </section>
  </aside>
</div>
