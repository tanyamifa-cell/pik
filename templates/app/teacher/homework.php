<?php
/** @var array $assignments */
/** @var array $groups */
/** @var array $errors */
/** @var array $old */
$oldGroup = (int) ($old['group_id'] ?? ($_GET['group_id'] ?? 0));
$oldTitle = (string) ($old['title'] ?? '');
$oldDescription = (string) ($old['description'] ?? '');
$oldDue = (string) ($old['due_at'] ?? '');
?>
<div class="page-head">
  <div>
    <p class="page-eyebrow">Преподаватель · Домашние задания</p>
    <h1 class="page-title">Домашние задания</h1>
    <p class="page-lead">Создавайте задания для своих групп и проверяйте сданные работы. Ученики увидят задание в личном кабинете сразу после публикации.</p>
  </div>
  <a class="btn btn--ghost" href="/teacher"><?= icon('arrow') ?> Назад в обзор</a>
</div>

<div class="dash-grid">
  <div class="dash-main">
    <section class="card">
      <div class="card__head">
        <div>
          <h2 class="card__title">Опубликованные задания</h2>
          <p class="card__sub"><?= count($assignments) . ' ' . plural(count($assignments), ['задание', 'задания', 'заданий']) ?> в ваших группах</p>
        </div>
      </div>

      <?php if (empty($assignments)): ?>
        <div class="empty-state"><span class="empty-state__icon"><?= icon('homework') ?></span><div><strong>Заданий пока нет</strong><p>Создайте первое задание в форме справа — оно сразу появится у учеников.</p></div></div>
      <?php else: ?>
        <div class="assignment-list">
          <?php foreach ($assignments as $assignment): ?>
            <?php $submitted = (int) $assignment['submitted_count']; $reviewed = (int) $assignment['reviewed_count']; $total = (int) $assignment['total_students']; $isOverdue = !empty($assignment['due_at']) && strtotime($assignment['due_at']) < time(); ?>
            <article class="assignment-card <?= e(subject_class((string) $assignment['color'])) ?>">
              <div class="assignment-card__main">
                <div class="assignment-card__tags">
                  <span class="subject-tag <?= e(subject_class((string) $assignment['color'])) ?>"><?= e($assignment['subject']) ?></span>
                  <span class="assignment-card__group"><?= e($assignment['group_title']) ?></span>
                </div>
                <h3 class="assignment-card__title"><?= e($assignment['title']) ?></h3>
                <p class="assignment-card__meta">
                  <?= icon('calendar') ?>
                  <?= !empty($assignment['due_at']) ? 'Сдать до ' . e(format_date_ru($assignment['due_at'], true)) : 'Без срока сдачи' ?>
                  <?php if ($isOverdue): ?><span class="badge badge--red">срок прошёл</span><?php endif; ?>
                </p>
              </div>
              <div class="assignment-card__stats">
                <div><strong><?= $submitted ?></strong><span>на проверке</span></div>
                <div><strong><?= $reviewed ?></strong><span>проверено</span></div>
                <div><strong><?= $total ?></strong><span>учеников</span></div>
              </div>
              <a class="btn <?= $submitted > 0 ? 'btn--primary' : 'btn--ghost' ?> btn--sm" href="/teacher/homework/<?= (int) $assignment['id'] ?>"><?= $submitted > 0 ? 'Проверить' : 'Открыть' ?> <?= icon('arrow') ?></a>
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
          <h2 class="card__title">Новое задание</h2>
          <p class="card__sub">Появится у учеников выбранной группы</p>
        </div>
      </div>

      <form method="post" action="/teacher/homework" class="form-stack" novalidate>
        <?= csrf_field() ?>
        <div class="field">
          <label class="field__label" for="hw-group">Группа</label>
          <select class="input" id="hw-group" name="group_id" required>
            <option value="">Выберите группу</option>
            <?php foreach ($groups as $group): ?>
              <option value="<?= (int) $group['id'] ?>"<?= $oldGroup === (int) $group['id'] ? ' selected' : '' ?>><?= e($group['title']) ?></option>
            <?php endforeach; ?>
          </select>
          <?php if (!empty($errors['group_id'])): ?><span class="field__error"><?= e($errors['group_id']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="hw-title">Название</label>
          <input class="input" id="hw-title" name="title" type="text" value="<?= e($oldTitle) ?>" placeholder="Например, «Пробник №5»" required>
          <?php if (!empty($errors['title'])): ?><span class="field__error"><?= e($errors['title']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="hw-description">Описание</label>
          <textarea class="input textarea" id="hw-description" name="description" rows="5" placeholder="Что нужно сделать, на что обратить внимание..." required><?= e($oldDescription) ?></textarea>
          <?php if (!empty($errors['description'])): ?><span class="field__error"><?= e($errors['description']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="hw-due">Срок сдачи <span class="field__optional">— необязательно</span></label>
          <input class="input" id="hw-due" name="due_at" type="datetime-local" value="<?= e($oldDue) ?>">
          <?php if (!empty($errors['due_at'])): ?><span class="field__error"><?= e($errors['due_at']) ?></span><?php endif; ?>
        </div>
        <button class="btn btn--primary btn--full" type="submit">Опубликовать задание <?= icon('arrow') ?></button>
      </form>
    </section>
  </aside>
</div>
