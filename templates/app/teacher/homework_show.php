<?php
/** @var array $assignment */
/** @var array $students */
$submittedCount = 0;
$reviewedCount = 0;
foreach ($students as $student) {
    if (($student['submission_status'] ?? null) === 'submitted') {
        $submittedCount++;
    } elseif (($student['submission_status'] ?? null) === 'reviewed') {
        $reviewedCount++;
    }
}
?>
<div class="back-row">
  <a class="back-link" href="/teacher/homework"><?= icon('arrow') ?> Все домашние задания</a>
</div>

<div class="page-head page-head--compact">
  <div>
    <p class="page-eyebrow">Преподаватель · Проверка работ</p>
    <h1 class="page-title"><?= e($assignment['title']) ?></h1>
    <div class="meta-row">
      <span class="subject-tag <?= e(subject_class((string) $assignment['color'])) ?>"><?= e($assignment['subject']) ?></span>
      <span><?= e($assignment['group_title']) ?></span>
      <?php if (!empty($assignment['due_at'])): ?><span>· сдать до <?= e(format_date_ru($assignment['due_at'], true)) ?></span><?php endif; ?>
    </div>
  </div>
  <div class="head-badges">
    <span class="badge badge--blue">На проверке: <?= $submittedCount ?></span>
    <span class="badge badge--green">Проверено: <?= $reviewedCount ?></span>
  </div>
</div>

<section class="card">
  <h2 class="card__title card__title--sm">Описание задания</h2>
  <div class="prose-text"><?= nl2br(e($assignment['description'])) ?></div>
</section>

<div class="work-list">
  <?php foreach ($students as $student): ?>
    <?php
      $status = $student['submission_status'] ?? null;
      $isSubmitted = $status === 'submitted';
      $isReviewed = $status === 'reviewed';
      $meta = $isReviewed ? status_meta('reviewed') : ($isSubmitted ? status_meta('submitted') : ['label' => 'Не сдано', 'class' => 'badge--gray']);
    ?>
    <article class="work-card" id="student-<?= (int) $student['id'] ?>">
      <div class="work-card__head">
        <div class="work-card__student">
          <span class="avatar <?= e(avatar_class((int) $student['id'])) ?>"><?= e(initials((string) $student['full_name'])) ?></span>
          <div>
            <strong><?= e($student['full_name']) ?></strong>
            <span><?= e($student['email']) ?></span>
          </div>
        </div>
        <div class="work-card__status">
          <?php if ($isReviewed && $student['grade'] !== null): ?><span class="grade-pill"><?= (int) $student['grade'] ?></span><?php endif; ?>
          <span class="badge <?= e($meta['class']) ?>"><?= e($meta['label']) ?></span>
        </div>
      </div>

      <?php if (!$status): ?>
        <div class="work-card__empty">
          <?= icon('clock') ?>
          <span>Ученик ещё не сдал работу. Когда сдаст, она появится здесь и в списке «На проверке».</span>
        </div>
      <?php else: ?>
        <div class="work-card__answer">
          <span class="mini-label">Ответ ученика · <?= e(format_date_ru($student['submitted_at'], true)) ?></span>
          <div class="prose-text"><?= nl2br(e((string) $student['answer_text'])) ?></div>
        </div>

        <?php if ($isReviewed && $student['reviewed_at']): ?>
          <p class="work-card__reviewed"><?= icon('check') ?> Проверено <?= e(format_date_ru($student['reviewed_at'], true)) ?><?= $student['feedback'] !== '' ? ' · комментарий оставлен' : '' ?></p>
        <?php endif; ?>

        <form method="post" action="/teacher/homework/<?= (int) $assignment['id'] ?>/grade" class="grade-form">
          <?= csrf_field() ?>
          <input type="hidden" name="student_id" value="<?= (int) $student['id'] ?>">
          <div class="field grade-form__grade">
            <label class="field__label" for="grade-<?= (int) $student['id'] ?>">Оценка</label>
            <select class="input" id="grade-<?= (int) $student['id'] ?>" name="grade" required>
              <option value="">Выберите</option>
              <?php for ($g = 5; $g >= 2; $g--): ?>
                <option value="<?= $g ?>"<?= ($student['grade'] !== null && (int) $student['grade'] === $g) ? ' selected' : '' ?>><?= $g ?></option>
              <?php endfor; ?>
            </select>
          </div>
          <div class="field grade-form__feedback">
            <label class="field__label" for="feedback-<?= (int) $student['id'] ?>">Комментарий для ученика</label>
            <textarea class="input textarea" id="feedback-<?= (int) $student['id'] ?>" name="feedback" rows="2" placeholder="Что получилось, что поправить..."><?= e((string) ($student['feedback'] ?? '')) ?></textarea>
          </div>
          <button class="btn <?= $isReviewed ? 'btn--ghost' : 'btn--primary' ?> btn--sm grade-form__submit" type="submit"><?= $isReviewed ? 'Обновить оценку' : 'Сохранить оценку' ?></button>
        </form>
      <?php endif; ?>
    </article>
  <?php endforeach; ?>
</div>
