<?php
/** @var array $groups */
/** @var array $lessons */
/** @var DateTimeImmutable $weekStart */
/** @var string $weekBaseUrl */
/** @var string $plannerRole */
/** @var string $plannerView */
/** @var array $errors */
/** @var array $old */
$isMonth = ($plannerView ?? 'week') === 'month';
$oldGroup = (int) ($old['group_id'] ?? 0);
$oldTitle = (string) ($old['title'] ?? '');
$oldStarts = (string) ($old['starts_at'] ?? '');
$oldDuration = (int) ($old['duration_min'] ?? 60);
$oldRoom = (string) ($old['room'] ?? '');
?>
<div class="page-head">
  <div>
    <p class="page-eyebrow">Преподаватель · Расписание</p>
    <h1 class="page-title">Расписание</h1>
    <p class="page-lead">Календарь-планер ваших занятий: вид «Неделя» или «Месяц», листание стрелками без перезагрузки страницы. Добавляйте занятия в форме под планером и меняйте их по кнопке «Изменить» на карточке или занятии в месяце.</p>
  </div>
  <a class="btn btn--ghost" href="/teacher"><?= icon('arrow') ?> Назад в обзор</a>
</div>

<section class="card card--planner">
  <div class="card__head">
    <div>
      <h2 class="card__title" data-planner-heading data-week-title="Мой планер" data-month-title="Мой месяц"><?= $isMonth ? 'Мой месяц' : 'Мой планер' ?></h2>
      <p class="card__sub" data-planner-subheading data-week-sub="Сегодняшний день и занятия сегодня подсвечены" data-month-sub="Все занятия по дням месяца; нажмите на занятие, чтобы изменить"><?= $isMonth ? 'Все занятия по дням месяца; нажмите на занятие, чтобы изменить' : 'Сегодняшний день и занятия сегодня подсвечены' ?></p>
    </div>
    <span class="badge badge--blue"><?= icon('calendar') ?> Планер</span>
  </div>
  <?php require TEMPLATES_DIR . '/app/partials/planner.php'; ?>
</section>

<section class="card form-card teacher-add-card">
  <div class="card__head">
    <div>
      <h2 class="card__title">Добавить занятие</h2>
      <p class="card__sub">Ученики и родители увидят его в расписании, а сегодняшнее занятие подсветится в кабинете</p>
    </div>
    <span class="badge badge--light"><?= icon('plus') ?> Новое занятие</span>
  </div>

  <form method="post" action="/teacher/schedule" class="teacher-add-form" novalidate>
    <?= csrf_field() ?>
    <div class="field">
      <label class="field__label" for="lesson-group">Группа</label>
      <select class="input" id="lesson-group" name="group_id" required>
        <option value="">Выберите группу</option>
        <?php foreach ($groups as $group): ?>
          <option value="<?= (int) $group['id'] ?>"<?= $oldGroup === (int) $group['id'] ? ' selected' : '' ?>><?= e($group['title']) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (!empty($errors['group_id'])): ?><span class="field__error"><?= e($errors['group_id']) ?></span><?php endif; ?>
    </div>
    <div class="field">
      <label class="field__label" for="lesson-title">Тема занятия</label>
      <input class="input" id="lesson-title" name="title" type="text" value="<?= e($oldTitle) ?>" placeholder="Например, «Параметры: задача №17»" required>
      <?php if (!empty($errors['title'])): ?><span class="field__error"><?= e($errors['title']) ?></span><?php endif; ?>
    </div>
    <div class="field">
      <label class="field__label" for="lesson-starts">Дата и время</label>
      <input class="input" id="lesson-starts" name="starts_at" type="datetime-local" value="<?= e($oldStarts) ?>" required>
      <?php if (!empty($errors['starts_at'])): ?><span class="field__error"><?= e($errors['starts_at']) ?></span><?php endif; ?>
    </div>
    <div class="teacher-add-form__pair">
      <div class="field">
        <label class="field__label" for="lesson-duration">Минут</label>
        <input class="input" id="lesson-duration" name="duration_min" type="number" min="30" max="240" step="5" value="<?= e((string) $oldDuration) ?>" required>
        <?php if (!empty($errors['duration_min'])): ?><span class="field__error"><?= e($errors['duration_min']) ?></span><?php endif; ?>
      </div>
      <div class="field">
        <label class="field__label" for="lesson-room">Аудитория</label>
        <input class="input" id="lesson-room" name="room" type="text" value="<?= e($oldRoom) ?>" placeholder="Онлайн · конференция">
        <?php if (!empty($errors['room'])): ?><span class="field__error"><?= e($errors['room']) ?></span><?php endif; ?>
      </div>
    </div>
    <div class="teacher-add-form__submit">
      <button class="btn btn--primary" type="submit">Добавить занятие <?= icon('arrow') ?></button>
    </div>
  </form>
</section>
