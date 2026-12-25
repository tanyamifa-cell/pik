<?php
/** @var array $stats */
/** @var array $recentUsers */
/** @var array $groups */
/** @var array $user */
$roleLabels = ['admin' => 'Администраторы', 'teacher' => 'Преподаватели', 'student' => 'Ученики', 'parent' => 'Родители'];
?>
<div class="page-head">
  <div>
    <p class="page-eyebrow">Админ-панель · Пик</p>
    <h1 class="page-title">Всё под контролем</h1>
    <p class="page-lead">Пользователи, группы и безопасность входов. Отсюда администратор создаёт новых учеников, родителей и преподавателей.</p>
  </div>
  <a class="btn btn--primary" href="/admin/users"><?= icon('plus') ?> Создать пользователя</a>
</div>

<div class="stat-grid stat-grid--three">
  <article class="stat-card stat-card--blue">
    <span class="stat-card__icon"><?= icon('users') ?></span>
    <div><span class="stat-card__label">Пользователей</span><strong class="stat-card__value"><?= (int) $stats['users_total'] ?></strong><span class="stat-card__hint">ученики, родители, преподаватели, админы</span></div>
  </article>
  <article class="stat-card stat-card--green">
    <span class="stat-card__icon"><?= icon('book') ?></span>
    <div><span class="stat-card__label">Групп</span><strong class="stat-card__value"><?= (int) $stats['groups_count'] ?></strong><span class="stat-card__hint"><?= (int) $stats['assignments_count'] ?> <?= plural((int) $stats['assignments_count'], ['задание', 'задания', 'заданий']) ?> внутри</span></div>
  </article>
  <a class="stat-card stat-card--yellow stat-card--link" href="/admin/payments" title="Открыть оплаты и счета">
    <span class="stat-card__icon"><?= icon('wallet') ?></span>
    <div><span class="stat-card__label">Ждут оплаты</span><strong class="stat-card__value"><?= e(format_money((int) $stats['payments_pending_total'])) ?></strong><span class="stat-card__hint">по всем родителям · выставить счёт</span></div>
  </a>
  <article class="stat-card stat-card--coral">
    <span class="stat-card__icon"><?= icon('calendar') ?></span>
    <div><span class="stat-card__label">Занятий впереди</span><strong class="stat-card__value"><?= (int) $stats['upcoming_lessons_count'] ?></strong><span class="stat-card__hint">по всем группам</span></div>
  </article>
  <a class="stat-card stat-card--coral stat-card--link" href="/admin/leads">
    <span class="stat-card__icon"><?= icon('message') ?></span>
    <div><span class="stat-card__label">Новые заявки</span><strong class="stat-card__value"><?= (int) $stats['leads_new_count'] ?></strong><span class="stat-card__hint">ждут звонка оператора</span></div>
  </a>
  <article class="stat-card stat-card--blue">
    <span class="stat-card__icon"><?= icon('group') ?></span>
    <div>
      <span class="stat-card__label">Состав школы</span>
      <div class="role-breakdown">
        <?php foreach ($stats['by_role'] as $role => $count): ?>
          <span><?= e($roleLabels[$role] ?? $role) ?>: <strong><?= (int) $count ?></strong></span>
        <?php endforeach; ?>
      </div>
    </div>
  </article>
</div>

<div class="dash-grid">
  <div class="dash-main">
    <section class="card">
      <div class="card__head">
        <div>
          <h2 class="card__title">Недавние пользователи</h2>
          <p class="card__sub">Статус «Ожидает первого входа» значит, что временный пароль ещё не заменён</p>
        </div>
        <a class="text-link" href="/admin/users">Все пользователи <?= icon('arrow') ?></a>
      </div>
      <div class="table-wrap">
        <table class="data-table">
          <thead><tr><th>Пользователь</th><th>Роль</th><th>Доступ</th></tr></thead>
          <tbody>
            <?php foreach ($recentUsers as $item): ?>
              <tr>
                <td>
                  <div class="table-user">
                    <span class="avatar <?= e(avatar_class((int) $item['id'])) ?>"><?= e(initials((string) $item['full_name'])) ?></span>
                    <div><strong><?= e($item['full_name']) ?></strong><span><?= e($item['email']) ?></span></div>
                  </div>
                </td>
                <td><span class="role-chip role-chip--<?= e($item['role']) ?>"><?= e(role_label((string) $item['role'])) ?></span></td>
                <td>
                  <?php if ((int) $item['must_change_password'] === 1): ?>
                    <span class="badge badge--yellow">Ожидает первого входа</span>
                  <?php else: ?>
                    <span class="badge badge--green">Активен</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>

    <section class="card">
      <div class="card__head">
        <div>
          <h2 class="card__title">Группы</h2>
          <p class="card__sub">Преподаватели и количество учеников</p>
        </div>
        <a class="text-link" href="/admin/groups">Управление группами <?= icon('arrow') ?></a>
      </div>
      <div class="table-wrap">
        <table class="data-table">
          <thead><tr><th>Группа</th><th>Преподаватель</th><th>Ученики</th></tr></thead>
          <tbody>
            <?php foreach ($groups as $group): ?>
              <tr>
                <td>
                  <div class="table-group">
                    <span class="subject-dot <?= e(subject_class((string) $group['color'])) ?>"></span>
                    <div><strong><?= e($group['title']) ?></strong><span><?= e($group['subject']) ?></span></div>
                  </div>
                </td>
                <td><?= e($group['teacher_name']) ?></td>
                <td><?= (int) $group['students_count'] ?> <?= plural((int) $group['students_count'], ['ученик', 'ученика', 'учеников']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </div>

  <aside class="dash-side">
    <section class="card">
      <h2 class="card__title card__title--sm">Как выдаются доступы</h2>
      <ol class="how-list">
        <li><strong>Администратор создаёт пользователя.</strong> Система генерирует временный пароль и показывает его один раз.</li>
        <li><strong>Пользователь входит с временным паролем.</strong> Сразу после входа система не пускает дальше, пока он не создаст новый пароль.</li>
        <li><strong>Новый пароль знает только пользователь.</strong> В базе хранится его необратимый хеш — администратор не может посмотреть пароль, только сбросить его.</li>
      </ol>
      <a class="btn btn--ghost btn--sm btn--full" href="/admin/users"><?= icon('users') ?> Перейти к пользователям</a>
    </section>

    <section class="tip-card">
      <span class="tip-card__icon"><?= icon('lock') ?></span>
      <h3>Безопасность</h3>
      <p>Пароли хешируются через <code>password_hash()</code>, временные пароли не хранятся в открытом виде. При сбросе создаётся новый временный пароль, а вход снова требует смены.</p>
    </section>
  </aside>
</div>
