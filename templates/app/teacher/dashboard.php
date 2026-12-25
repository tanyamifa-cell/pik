<?php
/** @var array $user */
/** @var array $stats */
/** @var array $groups */
/** @var array $ungraded */
/** @var array $lessons */
$firstName = explode(' ', trim((string) $user['full_name']))[0] ?? '';
?>
<div class="page-head">
  <div>
    <p class="page-eyebrow">Личный кабинет преподавателя</p>
    <h1 class="page-title">Здравствуйте, <?= e($firstName) ?>!</h1>
    <p class="page-lead">Ваши группы, расписание и работы учеников — в одном месте. Начните с того, что требует внимания.</p>
  </div>
  <a class="btn btn--primary" href="/teacher/homework"><?= icon('plus') ?> Дать задание</a>
</div>

<div class="stat-grid">
  <article class="stat-card stat-card--blue">
    <span class="stat-card__icon"><?= icon('users') ?></span>
    <div><span class="stat-card__label">Мои группы</span><strong class="stat-card__value"><?= (int) $stats['groups_count'] ?></strong><span class="stat-card__hint">в этом учебном году</span></div>
  </article>
  <article class="stat-card stat-card--green">
    <span class="stat-card__icon"><?= icon('group') ?></span>
    <div><span class="stat-card__label">Учеников</span><strong class="stat-card__value"><?= (int) $stats['students_count'] ?></strong><span class="stat-card__hint">в ваших группах</span></div>
  </article>
  <article class="stat-card stat-card--yellow">
    <span class="stat-card__icon"><?= icon('homework') ?></span>
    <div><span class="stat-card__label">На проверке</span><strong class="stat-card__value"><?= (int) $stats['ungraded_count'] ?></strong><span class="stat-card__hint">работ ждут оценки</span></div>
  </article>
  <article class="stat-card stat-card--coral">
    <span class="stat-card__icon"><?= icon('calendar') ?></span>
    <div><span class="stat-card__label">Занятий впереди</span><strong class="stat-card__value"><?= (int) $stats['upcoming_lessons_count'] ?></strong><span class="stat-card__hint">по расписанию</span></div>
  </article>
</div>

<div class="dash-grid">
  <div class="dash-main">
    <section class="card">
      <div class="card__head">
        <div>
          <h2 class="card__title">Ближайшие занятия</h2>
          <p class="card__sub">Расписание ваших групп</p>
        </div>
        <a class="text-link" href="/teacher/schedule">Всё расписание <?= icon('arrow') ?></a>
      </div>
      <?php $highlightToday = true; require TEMPLATES_DIR . '/app/partials/schedule_list.php'; ?>
    </section>

    <section class="card">
      <div class="card__head">
        <div>
          <h2 class="card__title">Мои группы</h2>
          <p class="card__sub">Быстрый переход к ученикам и заданиям</p>
        </div>
        <a class="text-link" href="/teacher/groups">Все группы <?= icon('arrow') ?></a>
      </div>
      <?php if (empty($groups)): ?>
        <div class="empty-state"><span class="empty-state__icon"><?= icon('users') ?></span><div><strong>Групп пока нет</strong><p>Администратор ещё не назначил вас на группы.</p></div></div>
      <?php else: ?>
        <div class="mini-group-grid">
          <?php foreach ($groups as $group): ?>
            <article class="mini-group <?= e(subject_class((string) $group['color'])) ?>">
              <span class="subject-tag <?= e(subject_class((string) $group['color'])) ?>"><?= e($group['subject']) ?></span>
              <h3><?= e($group['title']) ?></h3>
              <p><?= (int) $group['students_count'] ?> <?= plural((int) $group['students_count'], ['ученик', 'ученика', 'учеников']) ?> · <?= (int) $group['assignments_count'] ?> <?= plural((int) $group['assignments_count'], ['задание', 'задания', 'заданий']) ?></p>
              <div class="mini-group__actions">
                <a class="text-link" href="/teacher/groups#group-<?= (int) $group['id'] ?>">Ученики <?= icon('arrow') ?></a>
                <a class="text-link" href="/teacher/messages?group_id=<?= (int) $group['id'] ?>">Написать <?= icon('arrow') ?></a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </div>

  <aside class="dash-side">
    <section class="card">
      <div class="card__head">
        <div>
          <h2 class="card__title">Работы на проверке</h2>
          <p class="card__sub">Сначала — кто сдал раньше</p>
        </div>
        <span class="badge badge--yellow"><?= (int) $stats['ungraded_count'] ?></span>
      </div>
      <?php if (empty($ungraded)): ?>
        <div class="empty-state empty-state--compact"><span class="empty-state__icon empty-state__icon--green"><?= icon('check') ?></span><div><strong>Всё проверено</strong><p>Новые сданные работы появятся здесь.</p></div></div>
      <?php else: ?>
        <div class="ungraded-list">
          <?php foreach ($ungraded as $work): ?>
            <a class="ungraded-item" href="/teacher/homework/<?= (int) $work['assignment_id'] ?>#student-<?= (int) $work['student_id'] ?>">
              <span class="avatar <?= e(avatar_class((int) $work['student_id'])) ?>"><?= e(initials((string) $work['student_name'])) ?></span>
              <span class="ungraded-item__body">
                <strong><?= e($work['student_name']) ?></strong>
                <span><?= e($work['assignment_title']) ?> · <?= e($work['group_title']) ?></span>
                <small>сдано <?= e(format_date_ru($work['submitted_at'], true)) ?></small>
              </span>
              <span class="ungraded-item__arrow"><?= icon('arrow') ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <section class="tip-card">
      <span class="tip-card__icon"><?= icon('message') ?></span>
      <h3>Написать группе</h3>
      <p>Напомните ученикам о дедлайне или перенесите занятие — сообщение появится у всех в личном кабинете.</p>
      <a class="btn btn--ghost btn--sm btn--full" href="/teacher/messages">Перейти к сообщениям <?= icon('arrow') ?></a>
    </section>
  </aside>
</div>
