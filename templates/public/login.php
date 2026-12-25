<?php
$error = flash_get('error');
$success = flash_get('success');
$errors = flash_get('errors', []);
$old = flash_get('old', []);
$oldEmail = (string) ($old['email'] ?? '');
$demoAccounts = $demoAccounts ?? demo_accounts();
?>
<section class="login-page">
  <div class="container login-grid">
    <div class="login-aside" data-reveal="left">
      <p class="eyebrow">Личный кабинет «Пик»</p>
      <h1 class="login-aside__title">Один вход — <span class="marker marker--soft">четыре роли</span></h1>
      <p class="login-aside__lead">Ученик видит расписание и домашки, родитель — успеваемость и оплату, преподаватель — группы и задания, администратор — пользователей и безопасность.</p>
      <ul class="login-features">
        <li><?= icon('homework') ?><span><strong>Ученик:</strong> расписание, домашки, оценки, сообщения</span></li>
        <li><?= icon('wallet') ?><span><strong>Родитель:</strong> прогресс ребёнка, оплата по QR или реквизитам</span></li>
        <li><?= icon('users') ?><span><strong>Преподаватель:</strong> группы, задания, расписание, сообщения</span></li>
        <li><?= icon('shield') ?><span><strong>Администратор:</strong> создание пользователей и временные пароли</span></li>
      </ul>
      <div class="login-quote">
        <span class="login-quote__mark">“</span>
        <p>Первый вход — по временному паролю. Новый пароль знает только сам пользователь: в базе хранится его необратимый хеш.</p>
      </div>
    </div>

    <div class="login-card" data-reveal="right" style="--delay: 100ms">
      <div class="login-card__head">
        <span class="login-card__icon"><?= icon('lock') ?></span>
        <div>
          <h2>Вход в личный кабинет</h2>
          <p>Введите email и пароль, чтобы продолжить.</p>
        </div>
      </div>

      <?php if ($error): ?>
        <div class="alert alert--error" role="alert"><?= icon('spark') ?><span><?= e((string) $error) ?></span></div>
      <?php endif; ?>
      <?php if ($success): ?>
        <div class="alert alert--success" role="status"><?= icon('check') ?><span><?= e((string) $success) ?></span></div>
      <?php endif; ?>

      <form method="post" action="/login" class="form-stack" novalidate>
        <?= csrf_field() ?>
        <div class="field">
          <label class="field__label" for="login-email">Email</label>
          <input class="input" id="login-email" name="email" type="email" value="<?= e($oldEmail) ?>" placeholder="name@pik.test" autocomplete="username" required>
          <?php if (!empty($errors['email'])): ?><span class="field__error"><?= e($errors['email']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="login-password">Пароль</label>
          <input class="input" id="login-password" name="password" type="password" placeholder="Введите пароль" autocomplete="current-password" required>
        </div>
        <button class="btn btn--primary btn--full btn--lg" type="submit">Войти в кабинет <?= icon('arrow') ?></button>
        <p class="form-hint">Это демо-версия. Не используйте здесь настоящие пароли.</p>
      </form>

      <div class="demo-access">
        <div class="demo-access__head">
          <h3>Демо-доступ</h3>
          <span class="badge badge--light">для портфолио</span>
        </div>
        <p class="demo-access__hint">Нажмите на карточку, чтобы подставить email и временный пароль в форму. После входа система попросит создать новый пароль.</p>

        <div class="demo-access__list">
          <?php foreach ($demoAccounts as $account): ?>
            <button class="demo-account" type="button" data-demo-email="<?= e($account['email']) ?>" data-demo-password="<?= e($account['password']) ?>">
              <span class="avatar <?= e(avatar_class(crc32($account['email']))) ?>"><?= e(initials($account['name'])) ?></span>
              <span class="demo-account__body">
                <span class="demo-account__top"><strong><?= e($account['role_label']) ?></strong><span><?= e($account['name']) ?></span></span>
                <span class="demo-account__creds"><code><?= e($account['email']) ?></code><code><?= e($account['password']) ?></code></span>
                <span class="demo-account__note"><?= e($account['note']) ?></span>
              </span>
              <span class="demo-account__use">Подставить →</span>
            </button>
          <?php endforeach; ?>
        </div>

        <p class="form-hint">Если пароль уже меняли, войдите как администратор и сбросьте пароль в разделе «Пользователи». Администратор не видит старые пароли — только создаёт новые временные.</p>
      </div>
    </div>
  </div>
</section>
