<?php
/** @var array $users */
/** @var array $groups */
/** @var array $students */
/** @var array $parents */
/** @var array $createdAccounts */
/** @var array $errors */
/** @var array $old */
/** @var array $user */
$oldFullName = (string) ($old['full_name'] ?? '');
$oldEmail = (string) ($old['email'] ?? '');
$oldRole = (string) ($old['role'] ?? 'student');
$oldGroupIds = array_map('intval', (array) ($old['group_ids'] ?? []));
$oldChildIds = array_map('intval', (array) ($old['child_ids'] ?? []));
$oldCreateParent = (string) ($old['create_parent'] ?? '0') === '1';
$oldParentName = (string) ($old['parent_name'] ?? '');
$oldParentEmail = (string) ($old['parent_email'] ?? '');
$oldExistingParent = (int) ($old['existing_parent_id'] ?? 0);
$createdAccounts = $createdAccounts ?? [];
?>
<div class="page-head">
  <div>
    <p class="page-eyebrow">Админ-панель · Пользователи</p>
    <h1 class="page-title">Пользователи</h1>
    <p class="page-lead">Создавайте учеников, родителей и преподавателей. Ученику можно сразу выбрать несколько курсов и в этом же окне создать или привязать родителя. Временные пароли показываются один раз.</p>
  </div>
  <a class="btn btn--ghost" href="/admin"><?= icon('arrow') ?> Назад в обзор</a>
</div>

<?php if (!empty($createdAccounts)): ?>
  <?php foreach ($createdAccounts as $account): ?>
    <div class="temp-card" role="status">
      <span class="temp-card__icon"><?= icon('lock') ?></span>
      <div class="temp-card__body">
        <span class="mini-label"><?= ($account['action'] ?? '') === 'reset' ? 'Пароль сброшен' : 'Пользователь создан' ?> · показано один раз</span>
        <h2><?= e($account['name']) ?> <span class="role-chip role-chip--<?= e($account['role']) ?>"><?= e(role_label((string) $account['role'])) ?></span></h2>
        <div class="temp-card__creds">
          <span>Логин: <code><?= e($account['email']) ?></code></span>
          <span>Временный пароль: <code class="temp-code"><?= e($account['temp_password']) ?></code></span>
        </div>
        <p>Передайте эти данные пользователю. В базе хранится только хеш временного пароля — посмотреть его повторно нельзя. При первом входе система попросит создать новый пароль, который не будет знать никто, включая администратора.</p>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<section class="card form-card admin-create-card">
  <div class="card__head">
    <div>
      <h2 class="card__title">Создать пользователя</h2>
      <p class="card__sub">Пароль сгенерируется автоматически и будет показан один раз</p>
    </div>
    <span class="badge badge--blue"><?= icon('lock') ?> хеширование паролей</span>
  </div>

  <form method="post" action="/admin/users" class="form-stack" novalidate data-user-form>
    <?= csrf_field() ?>
    <div class="admin-create-grid">
      <div class="field">
        <label class="field__label" for="user-name">ФИО</label>
        <input class="input" id="user-name" name="full_name" type="text" value="<?= e($oldFullName) ?>" placeholder="Например, Анна Петрова" required>
        <?php if (!empty($errors['full_name'])): ?><span class="field__error"><?= e($errors['full_name']) ?></span><?php endif; ?>
      </div>
      <div class="field">
        <label class="field__label" for="user-email">Email (он же логин)</label>
        <input class="input" id="user-email" name="email" type="email" value="<?= e($oldEmail) ?>" placeholder="name@pik.test" required>
        <?php if (!empty($errors['email'])): ?><span class="field__error"><?= e($errors['email']) ?></span><?php endif; ?>
      </div>
      <div class="field">
        <label class="field__label" for="user-role">Роль</label>
        <select class="input" id="user-role" name="role" data-role-select required>
          <option value="student"<?= $oldRole === 'student' ? ' selected' : '' ?>>Ученик</option>
          <option value="parent"<?= $oldRole === 'parent' ? ' selected' : '' ?>>Родитель</option>
          <option value="teacher"<?= $oldRole === 'teacher' ? ' selected' : '' ?>>Преподаватель</option>
          <option value="admin"<?= $oldRole === 'admin' ? ' selected' : '' ?>>Администратор</option>
        </select>
        <?php if (!empty($errors['role'])): ?><span class="field__error"><?= e($errors['role']) ?></span><?php endif; ?>
      </div>

      <div class="admin-role-block" data-role-field="student"<?= $oldRole === 'student' ? '' : ' hidden' ?>>
        <div class="field">
          <span class="field__label">Курсы и группы ученика <span class="field__required">*</span></span>
          <div class="checkbox-list checkbox-list--grid">
            <?php foreach ($groups as $group): ?>
              <label class="checkbox-item">
                <input type="checkbox" name="group_ids[]" value="<?= (int) $group['id'] ?>"<?= in_array((int) $group['id'], $oldGroupIds, true) ? ' checked' : '' ?>>
                <span class="subject-dot <?= e(subject_class((string) $group['color'])) ?>"></span>
                <span><?= e($group['title']) ?> <small>· <?= e($group['teacher_name']) ?></small></span>
              </label>
            <?php endforeach; ?>
          </div>
          <?php if (!empty($errors['group_ids'])): ?><span class="field__error"><?= e($errors['group_ids']) ?></span><?php endif; ?>
        </div>

        <div class="parent-link-box">
          <div class="parent-link-box__head">
            <div>
              <strong>Родитель ученика</strong>
              <p>Можно сразу создать нового родителя (маму, папу или опекуна) и привязать его к ребёнку — или выбрать уже существующего.</p>
            </div>
            <span class="badge badge--light">необязательно</span>
          </div>

          <label class="lead-consent">
            <input type="checkbox" name="create_parent" value="1" data-create-parent-toggle<?= $oldCreateParent ? ' checked' : '' ?>>
            <span>Создать нового родителя и привязать к этому ученику</span>
          </label>
          <?php if (!empty($errors['create_parent'])): ?><span class="field__error"><?= e($errors['create_parent']) ?></span><?php endif; ?>

          <div class="parent-link-fields" data-parent-fields<?= $oldCreateParent ? '' : ' hidden' ?>>
            <div class="form-row">
              <div class="field">
                <label class="field__label" for="parent-name">ФИО родителя</label>
                <input class="input" id="parent-name" name="parent_name" type="text" value="<?= e($oldParentName) ?>" placeholder="Например, Ирина Кузнецова">
                <?php if (!empty($errors['parent_name'])): ?><span class="field__error"><?= e($errors['parent_name']) ?></span><?php endif; ?>
              </div>
              <div class="field">
                <label class="field__label" for="parent-email">Email родителя</label>
                <input class="input" id="parent-email" name="parent_email" type="email" value="<?= e($oldParentEmail) ?>" placeholder="parent@pik.test">
                <?php if (!empty($errors['parent_email'])): ?><span class="field__error"><?= e($errors['parent_email']) ?></span><?php endif; ?>
              </div>
            </div>
            <p class="form-hint">Родитель тоже получит временный пароль и при первом входе создаст свой. Он сразу увидит успеваемость ребёнка и сможет оплачивать обучение.</p>
          </div>

          <div class="field parent-link-existing">
            <label class="field__label" for="existing-parent">Или привязать существующего родителя</label>
            <select class="input" id="existing-parent" name="existing_parent_id" data-existing-parent>
              <option value="0">Не привязывать</option>
              <?php foreach ($parents as $parent): ?>
                <option value="<?= (int) $parent['id'] ?>"<?= $oldExistingParent === (int) $parent['id'] ? ' selected' : '' ?>>
                  <?= e($parent['full_name']) ?><?= !empty($parent['children_names']) ? ' · дети: ' . e($parent['children_names']) : ' · детей пока нет' ?>
                </option>
              <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['existing_parent_id'])): ?><span class="field__error"><?= e($errors['existing_parent_id']) ?></span><?php endif; ?>
          </div>
        </div>
      </div>

      <div class="admin-role-block" data-role-field="parent"<?= $oldRole === 'parent' ? '' : ' hidden' ?>>
        <div class="field">
          <label class="field__label" for="user-children">Дети (можно выбрать несколько)</label>
          <select class="input select-multi" id="user-children" name="child_ids[]" multiple size="4">
            <?php foreach ($students as $student): ?>
              <option value="<?= (int) $student['id'] ?>"<?= in_array((int) $student['id'], $oldChildIds, true) ? ' selected' : '' ?>>
                <?= e($student['full_name']) ?> · <?= e($student['email']) ?><?= !empty($student['group_titles']) ? ' · ' . e($student['group_titles']) : '' ?>
              </option>
            <?php endforeach; ?>
          </select>
          <span class="form-hint">Удерживайте Ctrl (или Cmd), чтобы выбрать нескольких детей. У каждого ребёнка в кабинете родителя будут свои оценки, расписание и платежи, а общая сумма к оплате сложится по всем детям.</span>
          <?php if (!empty($errors['child_ids'])): ?><span class="field__error"><?= e($errors['child_ids']) ?></span><?php endif; ?>
        </div>
      </div>

      <div class="admin-create-grid__submit">
        <button class="btn btn--primary btn--full" type="submit">Создать и выдать доступ <?= icon('arrow') ?></button>
      </div>
    </div>
    <div class="form-hint form-hint--box"><?= icon('lock') ?> После создания пользователь получит временный пароль. При первом входе он должен будет придумать новый пароль — в базе сохранится только его хеш.</div>
  </form>
</section>

<section class="card">
  <div class="card__head">
    <div>
      <h2 class="card__title">Все пользователи</h2>
      <p class="card__sub"><?= count($users) . ' ' . plural(count($users), ['запись', 'записи', 'записей']) ?> · пароли в базе хранятся только в виде хеша</p>
    </div>
  </div>
  <div class="table-wrap">
    <table class="data-table data-table--users">
      <thead>
        <tr><th>Пользователь</th><th>Роль</th><th>Статус входа</th><th>Группы / дети / родители</th><th></th></tr>
      </thead>
      <tbody>
        <?php foreach ($users as $item): ?>
          <?php
            $links = [];
            if (!empty($item['student_groups'])) {
                $links[] = $item['student_groups'];
            }
            if (!empty($item['parent_children'])) {
                $links[] = 'Дети: ' . $item['parent_children'];
            }
          ?>
          <tr>
            <td>
              <div class="table-user">
                <span class="avatar <?= e(avatar_class((int) $item['id'])) ?>"><?= e(initials((string) $item['full_name'])) ?></span>
                <div><strong><?= e($item['full_name']) ?></strong><span><?= e($item['email']) ?> · с <?= e(format_date($item['created_at'])) ?></span></div>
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
            <td>
              <span class="table-note"><?= $links ? e(implode(' · ', $links)) : '—' ?></span>
            </td>
            <td>
              <?php if ((int) $item['id'] !== (int) $user['id']): ?>
                <form method="post" action="/admin/users/<?= (int) $item['id'] ?>/reset-password" onsubmit="return confirm('Сбросить пароль этому пользователю? Будет создан новый временный пароль.');">
                  <?= csrf_field() ?>
                  <button class="btn btn--ghost btn--xs" type="submit">Сбросить пароль</button>
                </form>
              <?php else: ?>
                <span class="muted-text">это вы</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
