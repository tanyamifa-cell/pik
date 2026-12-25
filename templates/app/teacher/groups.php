<?php
/** @var array $groups */
?>
<div class="page-head">
  <div>
    <p class="page-eyebrow">Преподаватель · Группы</p>
    <h1 class="page-title">Мои группы</h1>
    <p class="page-lead">Списки учеников, быстрый переход к заданиям и сообщениям. Здесь видно, с кем вы работаете.</p>
  </div>
  <a class="btn btn--ghost" href="/teacher"><?= icon('arrow') ?> Назад в обзор</a>
</div>

<?php if (empty($groups)): ?>
  <section class="card"><div class="empty-state"><span class="empty-state__icon"><?= icon('users') ?></span><div><strong>Групп пока нет</strong><p>Администратор ещё не назначил вас на группы.</p></div></div></section>
<?php else: ?>
  <div class="group-stack">
    <?php foreach ($groups as $group): ?>
      <section class="group-card <?= e(subject_class((string) $group['color'])) ?>" id="group-<?= (int) $group['id'] ?>">
        <div class="group-card__head">
          <div class="group-card__title-wrap">
            <span class="subject-icon <?= e(subject_class((string) $group['color'])) ?>">
              <?= match ($group['subject']) { 'Математика' => 'π', 'Русский язык' => 'Аа', 'Информатика' => '{ }', default => 'П' } ?>
            </span>
            <div>
              <span class="subject-tag <?= e(subject_class((string) $group['color'])) ?>"><?= e($group['subject']) ?></span>
              <h2 class="group-card__title"><?= e($group['title']) ?></h2>
              <p class="group-card__desc"><?= e($group['description']) ?></p>
            </div>
          </div>
          <div class="group-card__actions">
            <a class="btn btn--ghost btn--sm" href="/teacher/homework?group_id=<?= (int) $group['id'] ?>"><?= icon('homework') ?> Дать задание</a>
            <a class="btn btn--primary btn--sm" href="/teacher/messages?group_id=<?= (int) $group['id'] ?>"><?= icon('message') ?> Написать группе</a>
          </div>
        </div>

        <div class="group-card__students">
          <div class="group-card__students-head">
            <h3>Ученики</h3>
            <span class="badge badge--light"><?= count($group['students']) ?> <?= plural(count($group['students']), ['человек', 'человека', 'человек']) ?></span>
          </div>
          <?php if (empty($group['students'])): ?>
            <div class="empty-state empty-state--compact"><span class="empty-state__icon"><?= icon('group') ?></span><div><strong>В группе пока нет учеников</strong><p>Администратор может добавить их при создании ученика.</p></div></div>
          <?php else: ?>
            <div class="student-chip-grid">
              <?php foreach ($group['students'] as $student): ?>
                <div class="student-chip">
                  <span class="avatar <?= e(avatar_class((int) $student['id'])) ?>"><?= e(initials((string) $student['full_name'])) ?></span>
                  <div class="student-chip__body">
                    <strong><?= e($student['full_name']) ?></strong>
                    <span><?= e($student['email']) ?></span>
                  </div>
                  <a class="student-chip__link" href="/teacher/messages?student_id=<?= (int) $student['id'] ?>" aria-label="Написать лично <?= e($student['full_name']) ?>" title="Написать лично"><?= icon('message') ?></a>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </section>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
