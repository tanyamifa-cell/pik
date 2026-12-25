<?php
/** @var array $groups */
/** @var array $teachers */
/** @var array $students */
/** @var array $errors */
/** @var array $old */
$oldTitle = (string) ($old['title'] ?? '');
$oldSubject = (string) ($old['subject'] ?? 'Математика');
$oldDescription = (string) ($old['description'] ?? '');
$oldColor = (string) ($old['color'] ?? 'blue');
$oldTeacher = (int) ($old['teacher_id'] ?? 0);
$oldStudents = array_map('intval', (array) ($old['student_ids'] ?? []));
?>
<div class="page-head">
  <div>
    <p class="page-eyebrow">Админ-панель · Группы</p>
    <h1 class="page-title">Группы</h1>
    <p class="page-lead">Учебные группы, преподаватели и состав учеников. Новый ученик сразу попадает в выбранную группу — и видит её расписание и задания.</p>
  </div>
  <a class="btn btn--ghost" href="/admin"><?= icon('arrow') ?> Назад в обзор</a>
</div>

<div class="dash-grid">
  <div class="dash-main">
    <?php if (empty($groups)): ?>
      <section class="card"><div class="empty-state"><span class="empty-state__icon"><?= icon('book') ?></span><div><strong>Групп пока нет</strong><p>Создайте первую группу в форме справа.</p></div></div></section>
    <?php else: ?>
      <div class="group-stack">
        <?php foreach ($groups as $group): ?>
          <section class="group-card <?= e(subject_class((string) $group['color'])) ?>">
            <div class="group-card__head">
              <div class="group-card__title-wrap">
                <span class="subject-icon <?= e(subject_class((string) $group['color'])) ?>">
                  <?= match ($group['subject']) { 'Математика' => 'π', 'Русский язык' => 'Аа', 'Информатика' => '{ }', default => 'П' } ?>
                </span>
                <div>
                  <span class="subject-tag <?= e(subject_class((string) $group['color'])) ?>"><?= e($group['subject']) ?></span>
                  <h2 class="group-card__title"><?= e($group['title']) ?></h2>
                  <p class="group-card__desc"><?= e($group['description'] ?: 'Описание пока не заполнено.') ?></p>
                </div>
              </div>
              <div class="group-card__meta">
                <span class="badge badge--light"><?= icon('users') ?> <?= e($group['teacher_name']) ?></span>
                <span class="badge badge--light"><?= (int) $group['students_count'] ?> <?= plural((int) $group['students_count'], ['ученик', 'ученика', 'учеников']) ?></span>
                <span class="badge badge--light"><?= (int) $group['assignments_count'] ?> <?= plural((int) $group['assignments_count'], ['задание', 'задания', 'заданий']) ?></span>
              </div>
            </div>
            <div class="group-card__students">
              <div class="group-card__students-head">
                <h3>Состав группы</h3>
                <a class="text-link" href="/admin/users">Добавить ученика <?= icon('arrow') ?></a>
              </div>
              <?php if (empty($group['students'])): ?>
                <p class="muted-text">В группе пока нет учеников.</p>
              <?php else: ?>
                <div class="student-chip-grid">
                  <?php foreach ($group['students'] as $student): ?>
                    <div class="student-chip">
                      <span class="avatar <?= e(avatar_class((int) $student['id'])) ?>"><?= e(initials((string) $student['full_name'])) ?></span>
                      <div class="student-chip__body">
                        <strong><?= e($student['full_name']) ?></strong>
                        <span><?= e($student['email']) ?></span>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
          </section>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <aside class="dash-side">
    <section class="card form-card">
      <div class="card__head">
        <div>
          <h2 class="card__title">Новая группа</h2>
          <p class="card__sub">Предмет, преподаватель и ученики</p>
        </div>
      </div>

      <form method="post" action="/admin/groups" class="form-stack" novalidate>
        <?= csrf_field() ?>
        <div class="field">
          <label class="field__label" for="group-title">Название</label>
          <input class="input" id="group-title" name="title" type="text" value="<?= e($oldTitle) ?>" placeholder="Например, «11 класс · Математика профиль»" required>
          <?php if (!empty($errors['title'])): ?><span class="field__error"><?= e($errors['title']) ?></span><?php endif; ?>
        </div>
        <div class="form-row">
          <div class="field">
            <label class="field__label" for="group-subject">Предмет</label>
            <select class="input" id="group-subject" name="subject" required>
              <?php foreach (subject_options() as $subject): ?>
                <option value="<?= e($subject) ?>"<?= $oldSubject === $subject ? ' selected' : '' ?>><?= e($subject) ?></option>
              <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['subject'])): ?><span class="field__error"><?= e($errors['subject']) ?></span><?php endif; ?>
          </div>
          <div class="field">
            <label class="field__label" for="group-color">Цвет</label>
            <select class="input" id="group-color" name="color" required>
              <?php foreach (color_options() as $value => $label): ?>
                <option value="<?= e($value) ?>"<?= $oldColor === $value ? ' selected' : '' ?>><?= e($label) ?></option>
              <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['color'])): ?><span class="field__error"><?= e($errors['color']) ?></span><?php endif; ?>
          </div>
        </div>
        <div class="field">
          <label class="field__label" for="group-teacher">Преподаватель</label>
          <select class="input" id="group-teacher" name="teacher_id" required>
            <option value="">Выберите преподавателя</option>
            <?php foreach ($teachers as $teacher): ?>
              <option value="<?= (int) $teacher['id'] ?>"<?= $oldTeacher === (int) $teacher['id'] ? ' selected' : '' ?>><?= e($teacher['full_name']) ?></option>
            <?php endforeach; ?>
          </select>
          <?php if (!empty($errors['teacher_id'])): ?><span class="field__error"><?= e($errors['teacher_id']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="group-description">Описание</label>
          <textarea class="input textarea" id="group-description" name="description" rows="3" placeholder="Что изучает группа, чем отличается курс..."><?= e($oldDescription) ?></textarea>
          <?php if (!empty($errors['description'])): ?><span class="field__error"><?= e($errors['description']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <span class="field__label">Ученики в группе</span>
          <div class="checkbox-list">
            <?php foreach ($students as $student): ?>
              <label class="checkbox-item">
                <input type="checkbox" name="student_ids[]" value="<?= (int) $student['id'] ?>"<?= in_array((int) $student['id'], $oldStudents, true) ? ' checked' : '' ?>>
                <span class="avatar avatar--sm <?= e(avatar_class((int) $student['id'])) ?>"><?= e(initials((string) $student['full_name'])) ?></span>
                <span><?= e($student['full_name']) ?></span>
              </label>
            <?php endforeach; ?>
          </div>
          <span class="form-hint">Учеников можно добавить и позже — при создании нового пользователя.</span>
        </div>
        <button class="btn btn--primary btn--full" type="submit">Создать группу <?= icon('arrow') ?></button>
      </form>
    </section>
  </aside>
</div>
