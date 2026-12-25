<?php
/** @var array $assignment */
/** @var array $errors */
/** @var array $old */
$meta = status_meta((string) $assignment['status']);
$answerOld = (string) ($old['answer_text'] ?? '');
?>
<div class="back-row">
  <a class="back-link" href="/student/homework"><?= icon('arrow') ?> Все домашние задания</a>
</div>

<div class="page-head page-head--compact">
  <div>
    <p class="page-eyebrow">Домашнее задание</p>
    <h1 class="page-title"><?= e($assignment['title']) ?></h1>
    <div class="meta-row">
      <span class="subject-tag <?= e(subject_class((string) $assignment['color'])) ?>"><?= e($assignment['subject']) ?></span>
      <span><?= e($assignment['group_title']) ?></span>
      <span>· <?= e($assignment['teacher_name']) ?></span>
      <?php if (!empty($assignment['due_at'])): ?><span>· сдать до <?= e(format_date_ru($assignment['due_at'], true)) ?></span><?php endif; ?>
    </div>
  </div>
  <span class="badge badge--lg <?= e($meta['class']) ?>"><?= e($meta['label']) ?></span>
</div>

<div class="detail-grid">
  <div class="detail-main">
    <section class="card">
      <h2 class="card__title card__title--sm">Описание задания</h2>
      <div class="prose-text"><?= nl2br(e($assignment['description'])) ?></div>
    </section>

    <section class="card">
      <div class="card__head">
        <div>
          <h2 class="card__title card__title--sm">Мой ответ</h2>
          <p class="card__sub"><?= $assignment['status'] === 'reviewed' ? 'Работа проверена преподавателем' : ($assignment['status'] === 'submitted' ? 'Работа отправлена на проверку' : 'Напиши решение или вывод — преподаватель увидит его в кабинете') ?></p>
        </div>
      </div>

      <?php if ($assignment['status'] === 'reviewed'): ?>
        <div class="review-result">
          <div class="review-result__grade">
            <span>Оценка</span>
            <strong><?= $assignment['grade'] !== null ? (int) $assignment['grade'] : '—' ?></strong>
            <small>из 5</small>
          </div>
          <div class="review-result__body">
            <span class="mini-label">Комментарий преподавателя</span>
            <p><?= $assignment['feedback'] !== '' ? nl2br(e($assignment['feedback'])) : 'Преподаватель не оставил комментарий.' ?></p>
            <span class="review-result__date">Проверено <?= e(format_date_ru($assignment['reviewed_at'], true)) ?></span>
          </div>
        </div>
        <?php if (!empty($assignment['answer_text'])): ?>
          <div class="answer-box">
            <span class="mini-label">Твой ответ</span>
            <div class="prose-text"><?= nl2br(e($assignment['answer_text'])) ?></div>
          </div>
        <?php endif; ?>
        <p class="form-hint">Если нужно что-то уточнить по работе, напиши преподавателю — он ответит в разделе «Сообщения».</p>

      <?php elseif ($assignment['status'] === 'submitted'): ?>
        <div class="answer-box">
          <span class="mini-label">Твой ответ · отправлен <?= e(format_date_ru($assignment['submitted_at'], true)) ?></span>
          <div class="prose-text"><?= nl2br(e($assignment['answer_text'])) ?></div>
        </div>
        <div class="alert alert--info"><?= icon('clock') ?><span>Работа на проверке. Оценка и комментарий появятся здесь после проверки.</span></div>

      <?php else: ?>
        <?php if (!empty($errors['answer_text'])): ?>
          <div class="alert alert--error" role="alert"><?= icon('spark') ?><span><?= e($errors['answer_text']) ?></span></div>
        <?php endif; ?>
        <form method="post" action="/student/homework/<?= (int) $assignment['id'] ?>" class="form-stack">
          <?= csrf_field() ?>
          <div class="field">
            <label class="field__label" for="answer_text">Твой ответ</label>
            <textarea class="input textarea" id="answer_text" name="answer_text" rows="7" placeholder="Напиши решение, ответы или вывод..." required><?= e($answerOld) ?></textarea>
            <span class="form-hint">Минимум 10 символов. После отправки работа попадёт преподавателю на проверку.</span>
          </div>
          <div class="form-actions">
            <button class="btn btn--primary" type="submit">Отдать на проверку <?= icon('arrow') ?></button>
            <a class="btn btn--ghost" href="/student/homework">Позже</a>
          </div>
        </form>
      <?php endif; ?>
    </section>
  </div>

  <aside class="detail-side">
    <section class="card">
      <h2 class="card__title card__title--sm">О задании</h2>
      <dl class="info-list">
        <div><dt>Предмет</dt><dd><?= e($assignment['subject']) ?></dd></div>
        <div><dt>Группа</dt><dd><?= e($assignment['group_title']) ?></dd></div>
        <div><dt>Преподаватель</dt><dd><?= e($assignment['teacher_name']) ?></dd></div>
        <div><dt>Срок сдачи</dt><dd><?= !empty($assignment['due_at']) ? e(format_date_ru($assignment['due_at'], true)) : 'Без срока' ?></dd></div>
        <div><dt>Статус</dt><dd><span class="badge <?= e($meta['class']) ?>"><?= e($meta['label']) ?></span></dd></div>
      </dl>
    </section>
    <section class="tip-card">
      <span class="tip-card__icon"><?= icon('spark') ?></span>
      <h3>Маленький совет</h3>
      <p>Перед сдачей перечитай ответ глазами преподавателя: понятно ли, откуда взялся каждый шаг?</p>
    </section>
  </aside>
</div>
