<?php
/** @var array $groups */
/** @var array $students */
/** @var array $messages */
/** @var int $preselectGroup */
/** @var int $preselectStudent */
/** @var array $errors */
/** @var array $old */
$initialType = (string) ($old['recipient_type'] ?? (($preselectStudent > 0 || !empty($old['student_id'])) ? 'user' : 'group'));
$selectedGroup = (int) ($old['group_id'] ?? $preselectGroup);
$selectedStudent = (int) ($old['student_id'] ?? $preselectStudent);
$bodyValue = (string) ($old['body'] ?? '');
?>
<div class="page-head">
  <div>
    <p class="page-eyebrow">Преподаватель · Сообщения</p>
    <h1 class="page-title">Сообщения</h1>
    <p class="page-lead">Напишите всей группе или лично ученику. Сообщение появится в личном кабинете ученика, а объявления для группы увидят и родители.</p>
  </div>
  <a class="btn btn--ghost" href="/teacher"><?= icon('arrow') ?> Назад в обзор</a>
</div>

<div class="dash-grid">
  <div class="dash-main">
    <section class="card">
      <div class="card__head">
        <div>
          <h2 class="card__title">Отправленные сообщения</h2>
          <p class="card__sub"><?= count($messages) . ' ' . plural(count($messages), ['сообщение', 'сообщения', 'сообщений']) ?></p>
        </div>
      </div>

      <?php if (empty($messages)): ?>
        <div class="empty-state"><span class="empty-state__icon"><?= icon('message') ?></span><div><strong>Вы пока ничего не отправляли</strong><p>Напишите первое сообщение в форме справа.</p></div></div>
      <?php else: ?>
        <div class="sent-list">
          <?php foreach ($messages as $message): ?>
            <article class="sent-message">
              <div class="sent-message__head">
                <span class="badge <?= $message['recipient_type'] === 'group' ? 'badge--blue' : 'badge--yellow' ?>">
                  <?= $message['recipient_type'] === 'group' ? 'Группе «' . e((string) $message['group_title']) . '»' : 'Лично: ' . e((string) $message['recipient_name']) ?>
                </span>
                <span class="sent-message__date"><?= e(format_date_ru($message['created_at'], true)) ?></span>
              </div>
              <p><?= nl2br(e($message['body'])) ?></p>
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
          <h2 class="card__title">Новое сообщение</h2>
          <p class="card__sub">Группе или лично ученику</p>
        </div>
      </div>

      <form method="post" action="/teacher/messages" class="form-stack" novalidate data-message-form>
        <?= csrf_field() ?>
        <div class="field">
          <label class="field__label" for="msg-type">Кому</label>
          <select class="input" id="msg-type" name="recipient_type" data-recipient-type>
            <option value="group"<?= $initialType === 'group' ? ' selected' : '' ?>>Всей группе</option>
            <option value="user"<?= $initialType === 'user' ? ' selected' : '' ?>>Лично ученику</option>
          </select>
          <?php if (!empty($errors['recipient_type'])): ?><span class="field__error"><?= e($errors['recipient_type']) ?></span><?php endif; ?>
        </div>

        <div class="field" data-recipient-field="group"<?= $initialType === 'user' ? ' hidden' : '' ?>>
          <label class="field__label" for="msg-group">Группа</label>
          <select class="input" id="msg-group" name="group_id">
            <option value="">Выберите группу</option>
            <?php foreach ($groups as $group): ?>
              <option value="<?= (int) $group['id'] ?>"<?= $selectedGroup === (int) $group['id'] ? ' selected' : '' ?>><?= e($group['title']) ?></option>
            <?php endforeach; ?>
          </select>
          <?php if (!empty($errors['group_id'])): ?><span class="field__error"><?= e($errors['group_id']) ?></span><?php endif; ?>
        </div>

        <div class="field" data-recipient-field="user"<?= $initialType === 'group' ? ' hidden' : '' ?>>
          <label class="field__label" for="msg-student">Ученик</label>
          <select class="input" id="msg-student" name="student_id">
            <option value="">Выберите ученика</option>
            <?php foreach ($students as $student): ?>
              <option value="<?= (int) $student['id'] ?>"<?= $selectedStudent === (int) $student['id'] ? ' selected' : '' ?>><?= e($student['full_name']) ?> · <?= e($student['email']) ?></option>
            <?php endforeach; ?>
          </select>
          <?php if (!empty($errors['student_id'])): ?><span class="field__error"><?= e($errors['student_id']) ?></span><?php endif; ?>
        </div>

        <div class="field">
          <label class="field__label" for="msg-body">Текст сообщения</label>
          <textarea class="input textarea" id="msg-body" name="body" rows="5" placeholder="Например: «В четверг разбираем пробник №4. Принесите тетради...»" required><?= e($bodyValue) ?></textarea>
          <?php if (!empty($errors['body'])): ?><span class="field__error"><?= e($errors['body']) ?></span><?php endif; ?>
        </div>
        <button class="btn btn--primary btn--full" type="submit">Отправить сообщение <?= icon('arrow') ?></button>
        <p class="form-hint">В демо-версии сообщение сразу появляется у получателей. В рабочем проекте можно добавить уведомления на почту или в мессенджер.</p>
      </form>
    </section>
  </aside>
</div>
