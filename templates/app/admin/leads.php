<?php
/** @var array $leads */
/** @var int $newCount */
/** @var int $processedCount */
?>
<div class="page-head">
  <div>
    <p class="page-eyebrow">Админ-панель · Заявки</p>
    <h1 class="page-title">Заявки на консультацию</h1>
    <p class="page-lead">Сюда попадают заявки с главной страницы: имя, телефон, кто обращается, предмет и комментарий. Отметьте заявку обработанной после звонка.</p>
  </div>
  <a class="btn btn--ghost" href="/admin"><?= icon('arrow') ?> Назад в обзор</a>
</div>

<div class="stat-grid stat-grid--three">
  <article class="stat-card stat-card--yellow">
    <span class="stat-card__icon"><?= icon('message') ?></span>
    <div><span class="stat-card__label">Новые заявки</span><strong class="stat-card__value"><?= (int) $newCount ?></strong><span class="stat-card__hint">ждут звонка оператора</span></div>
  </article>
  <article class="stat-card stat-card--green">
    <span class="stat-card__icon"><?= icon('check') ?></span>
    <div><span class="stat-card__label">Обработано</span><strong class="stat-card__value"><?= (int) $processedCount ?></strong><span class="stat-card__hint">звонок уже состоялся</span></div>
  </article>
  <article class="stat-card stat-card--blue">
    <span class="stat-card__icon"><?= icon('users') ?></span>
    <div><span class="stat-card__label">Всего заявок</span><strong class="stat-card__value"><?= count($leads) ?></strong><span class="stat-card__hint">за всё время демо-школы</span></div>
  </article>
</div>

<?php if (empty($leads)): ?>
  <section class="card">
    <div class="empty-state">
      <span class="empty-state__icon"><?= icon('message') ?></span>
      <div>
        <strong>Заявок пока нет</strong>
        <p>Когда посетитель отправит форму на главной странице, заявка появится здесь.</p>
      </div>
    </div>
  </section>
<?php else: ?>
  <div class="lead-list">
    <?php foreach ($leads as $lead): ?>
      <?php $isNew = $lead['status'] === 'new'; ?>
      <article class="lead-card<?= $isNew ? ' lead-card--new' : '' ?>">
        <div class="lead-card__head">
          <div class="lead-card__person">
            <span class="avatar <?= e(avatar_class((int) $lead['id'])) ?>"><?= e(initials((string) $lead['name'])) ?></span>
            <div>
              <strong><?= e($lead['name']) ?></strong>
              <a href="tel:+<?= e(preg_replace('/\D+/', '', (string) $lead['phone']) ?? '') ?>"><?= e($lead['phone']) ?></a>
            </div>
          </div>
          <span class="badge <?= $isNew ? 'badge--yellow' : 'badge--green' ?>"><?= $isNew ? 'Новая' : 'Обработана' ?></span>
        </div>

        <div class="lead-card__meta">
          <span><span class="mini-label">Кто обращается</span><?= e($lead['grade'] ?: 'Не указано') ?></span>
          <span><span class="mini-label">Предмет</span><?= e($lead['subject'] ?: 'Не указан') ?></span>
          <span><span class="mini-label">Когда оставлена</span><?= e(format_date_ru($lead['created_at'], true)) ?></span>
        </div>

        <?php if (trim((string) $lead['comment']) !== ''): ?>
          <p class="lead-card__comment">«<?= nl2br(e($lead['comment'])) ?>»</p>
        <?php endif; ?>

        <div class="lead-card__foot">
          <span class="lead-card__status-text">
            <?php if ($isNew): ?>
              Оператор ещё не звонил
            <?php else: ?>
              Обработана <?= e(format_date_ru($lead['processed_at'], true)) ?>
            <?php endif; ?>
          </span>
          <div class="lead-card__actions">
            <a class="btn btn--ghost btn--sm" href="tel:+<?= e(preg_replace('/\D+/', '', (string) $lead['phone']) ?? '') ?>"><?= icon('message') ?> Позвонить</a>
            <form method="post" action="/admin/leads/<?= (int) $lead['id'] ?>/status">
              <?= csrf_field() ?>
              <input type="hidden" name="status" value="<?= $isNew ? 'processed' : 'new' ?>">
              <button class="btn <?= $isNew ? 'btn--primary' : 'btn--ghost' ?> btn--sm" type="submit"><?= $isNew ? 'Отметить обработанной' : 'Вернуть в новые' ?></button>
            </form>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
