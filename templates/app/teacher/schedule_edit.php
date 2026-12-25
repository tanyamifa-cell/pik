<?php
/** @var array $lesson */
/** @var array $groups */
/** @var array $errors */
/** @var array $old */
$val = static function (string $key, mixed $default = '') use ($old): mixed {
    return array_key_exists($key, $old) ? $old[$key] : $default;
};
$selectedGroup = (int) $val('group_id', (int) $lesson['group_id']);
$titleValue = (string) $val('title', (string) $lesson['title']);
$startsValue = (string) $val('starts_at', date('Y-m-d\TH:i', strtotime((string) $lesson['starts_at'])));
$durationValue = (int) $val('duration_min', (int) $lesson['duration_min']);
$roomValue = (string) $val('room', (string) $lesson['room']);
?>
<div class="back-row">
  <a class="back-link" href="/teacher/schedule"><?= icon('arrow') ?> К расписанию</a>
</div>

<div class="page-head page-head--compact">
  <div>
    <p class="page-eyebrow">Преподаватель · Расписание</p>
    <h1 class="page-title">Изменить занятие</h1>
    <p class="page-lead">После сохранения изменения сразу появятся у учеников и родителей.</p>
  </div>
</div>

<div class="narrow-card">
  <section class="card form-card">
    <form method="post" action="/teacher/schedule/<?= (int) $lesson['id'] ?>" class="form-stack" novalidate>
      <?= csrf_field() ?>
      <div class="field">
        <label class="field__label" for="edit-group">Группа</label>
        <select class="input" id="edit-group" name="group_id" required>
          <?php foreach ($groups as $group): ?>
            <option value="<?= (int) $group['id'] ?>"<?= $selectedGroup === (int) $group['id'] ? ' selected' : '' ?>><?= e($group['title']) ?></option>
          <?php endforeach; ?>
        </select>
        <?php if (!empty($errors['group_id'])): ?><span class="field__error"><?= e($errors['group_id']) ?></span><?php endif; ?>
      </div>
      <div class="field">
        <label class="field__label" for="edit-title">Тема занятия</label>
        <input class="input" id="edit-title" name="title" type="text" value="<?= e($titleValue) ?>" required>
        <?php if (!empty($errors['title'])): ?><span class="field__error"><?= e($errors['title']) ?></span><?php endif; ?>
      </div>
      <div class="field">
        <label class="field__label" for="edit-starts">Дата и время</label>
        <input class="input" id="edit-starts" name="starts_at" type="datetime-local" value="<?= e($startsValue) ?>" required>
        <?php if (!empty($errors['starts_at'])): ?><span class="field__error"><?= e($errors['starts_at']) ?></span><?php endif; ?>
      </div>
      <div class="form-row">
        <div class="field">
          <label class="field__label" for="edit-duration">Минут</label>
          <input class="input" id="edit-duration" name="duration_min" type="number" min="30" max="240" step="5" value="<?= e((string) $durationValue) ?>" required>
          <?php if (!empty($errors['duration_min'])): ?><span class="field__error"><?= e($errors['duration_min']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="edit-room">Аудитория</label>
          <input class="input" id="edit-room" name="room" type="text" value="<?= e($roomValue) ?>" placeholder="Онлайн · конференция">
          <?php if (!empty($errors['room'])): ?><span class="field__error"><?= e($errors['room']) ?></span><?php endif; ?>
        </div>
      </div>
      <div class="form-actions">
        <button class="btn btn--primary" type="submit">Сохранить изменения <?= icon('arrow') ?></button>
        <a class="btn btn--ghost" href="/teacher/schedule">Отмена</a>
      </div>
    </form>
  </section>

  <section class="danger-zone">
    <div>
      <strong>Удалить занятие</strong>
      <p>Ученики больше не увидят его в расписании. Действие нельзя отменить.</p>
    </div>
    <form method="post" action="/teacher/schedule/<?= (int) $lesson['id'] ?>/delete" onsubmit="return confirm('Удалить занятие из расписания?');">
      <?= csrf_field() ?>
      <button class="btn btn--danger btn--sm" type="submit"><?= icon('trash') ?> Удалить</button>
    </form>
  </section>
</div>
